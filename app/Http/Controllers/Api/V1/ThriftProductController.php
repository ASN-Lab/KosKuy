<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ThriftProductResource;
use App\Models\ThriftImage;
use App\Models\ThriftProduct;
use App\Models\ThriftReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ThriftProductController extends Controller
{
    public function store(Request $request)
    {
        if ($request->user()->role !== 'seller' && $request->user()->role !== 'owner') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'condition_status' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'is_sold' => 'boolean',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $product = ThriftProduct::create([
            'seller_id' => $request->user()->id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'condition_status' => $request->condition_status,
            'is_sold' => $request->get('is_sold', false),
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('thrift', 'public');
                ThriftImage::create([
                    'thrift_id' => $product->id,
                    'image_path' => $path,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk thrift berhasil dibuat',
            'data' => new ThriftProductResource($product->load(['images', 'category', 'seller'])),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $product = ThriftProduct::find($id);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan'], 404);
        }

        if ((int) $request->user()->id !== (int) $product->seller_id && $request->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'condition_status' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'is_sold' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $product->update($request->only([
            'title', 'description', 'price', 'condition_status', 'category_id', 'is_sold'
        ]));

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('thrift', 'public');
                ThriftImage::create([
                    'thrift_id' => $product->id,
                    'image_path' => $path,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk thrift berhasil diupdate',
            'data' => new ThriftProductResource($product->load(['images', 'category', 'seller'])),
        ]);
    }

    public function purchase(Request $request, $id)
    {
        $userId = (int) $request->user()->id;

        $result = DB::transaction(function () use ($id, $userId) {
            $product = ThriftProduct::with('seller')->lockForUpdate()->find($id);

            if (!$product) {
                return [
                    'status' => 404,
                    'body' => [
                        'success' => false,
                        'message' => 'Produk thrift tidak ditemukan.',
                    ],
                ];
            }

            if ((int) $product->seller_id === $userId) {
                return [
                    'status' => 422,
                    'body' => [
                        'success' => false,
                        'message' => 'Anda tidak dapat membeli barang milik sendiri.',
                    ],
                ];
            }

            if ($product->is_sold && (int) $product->buyer_id === $userId) {
                return [
                    'status' => 200,
                    'product' => $product,
                    'already_owned' => true,
                    'body' => [
                        'success' => true,
                        'message' => 'Melanjutkan pembayaran pesanan Anda.',
                    ],
                ];
            }

            if ($product->is_sold) {
                return [
                    'status' => 422,
                    'body' => [
                        'success' => false,
                        'message' => 'Maaf, barang ini sudah terjual.',
                    ],
                ];
            }

            $product->update([
                'is_sold' => true,
                'buyer_id' => $userId,
            ]);

            return [
                'status' => 200,
                'product' => $product,
                'already_owned' => false,
                'body' => [
                    'success' => true,
                    'message' => 'Pembelian berhasil',
                ],
            ];
        });

        if (($result['status'] ?? 200) === 200 && !($result['already_owned'] ?? false)) {
            $product = $result['product'] ?? null;
            try {
                if ($product && $product->seller && method_exists($product->seller, 'notify')) {
                    $product->seller->notify(
                        'purchase',
                        'Produk Terjual',
                        "Produk {$product->title} Anda telah dibeli."
                    );
                }
            } catch (\Throwable $e) {
                // Abaikan error notifikasi agar transaksi pembelian tetap berhasil
            }
        }

        return response()->json($result['body'], $result['status']);
    }

    public function myPurchases(Request $request)
    {
        $purchases = ThriftProduct::where('buyer_id', $request->user()->id)
            ->with(['images', 'category', 'seller'])
            ->latest()
            ->get();

        return response()->json(['success' => true, 'data' => $purchases]);
    }

    public function cancelPurchase(Request $request, $id)
    {
        $userId = (int) $request->user()->id;

        $result = DB::transaction(function () use ($id, $userId) {
            $product = ThriftProduct::with('seller')->lockForUpdate()->find($id);

            if (!$product) {
                return [
                    'status' => 404,
                    'body' => [
                        'success' => false,
                        'message' => 'Produk thrift tidak ditemukan.',
                    ],
                ];
            }

            if ((int) $product->buyer_id !== $userId) {
                return [
                    'status' => 403,
                    'body' => [
                        'success' => false,
                        'message' => 'Anda tidak berhak membatalkan pesanan ini.',
                    ],
                ];
            }

            $product->update([
                'is_sold' => false,
                'buyer_id' => null,
            ]);

            return [
                'status' => 200,
                'product' => $product,
                'body' => [
                    'success' => true,
                    'message' => 'Pesanan thrift berhasil dibatalkan.',
                ],
            ];
        });

        if (($result['status'] ?? 200) === 200) {
            $product = $result['product'] ?? null;
            try {
                if ($product && $product->seller && method_exists($product->seller, 'notify')) {
                    $product->seller->notify(
                        'purchase_cancelled',
                        'Pesanan Dibatalkan',
                        "Pesanan untuk produk {$product->title} telah dibatalkan oleh pembeli."
                    );
                }
            } catch (\Throwable $e) {
                // Abaikan error notifikasi agar pembatalan tetap berhasil
            }
        }

        return response()->json($result['body'], $result['status']);
    }

    public function reviews($id)
    {
        $product = ThriftProduct::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk thrift tidak ditemukan.',
            ], 404);
        }

        $reviews = ThriftReview::where('thrift_id', $id)
            ->with('user:id,name')
            ->latest()
            ->get();

        $average = $reviews->count() > 0
            ? round($reviews->avg('rating'), 1)
            : 0.0;

        return response()->json([
            'success' => true,
            'data' => [
                'average_rating' => $average,
                'total_reviews' => $reviews->count(),
                'reviews' => $reviews,
            ],
        ]);
    }

    public function storeReview(Request $request, $id)
    {
        $product = ThriftProduct::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk thrift tidak ditemukan.',
            ], 404);
        }

        if ((int) $product->seller_id === (int) $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat memberi ulasan pada barang milik sendiri.',
            ], 422);
        }

        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $review = ThriftReview::updateOrCreate(
            [
                'thrift_id' => $product->id,
                'user_id' => $request->user()->id,
            ],
            [
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Ulasan berhasil dikirim.',
            'data' => $review->load('user:id,name'),
        ], 201);
    }

    public function destroy(Request $request, $id)
    {
        $product = ThriftProduct::find($id);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan'], 404);
        }

        if ((int) $request->user()->id !== (int) $product->seller_id && $request->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk thrift berhasil dihapus',
        ]);
    }
}