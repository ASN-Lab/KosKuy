<?php

namespace App\Http\Controllers\Api\V1\System;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class AppUpdateController extends Controller
{
    public function version(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'version' => '1.0.1',
                'build' => 2,
                'min_version' => '1.0.0',
                'min_build' => 1,
                'apk_url' => env('APP_URL') . '/downloads/KosKuy-v1.0.1.apk',
                'notes' => 'Perbaikan tampilan foto & status kamar.',
                'force' => false,
            ],
        ]);
    }
}
