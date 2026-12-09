<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThriftReview extends Model
{
    protected $fillable = [
        'thrift_id',
        'user_id',
        'rating',
        'comment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(ThriftProduct::class, 'thrift_id');
    }
}