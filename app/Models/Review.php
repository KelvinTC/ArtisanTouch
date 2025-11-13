<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['reviewer_id', 'artisan_id', 'order_id', 'rating', 'comment'];

    public function artisan() {
        return $this->belongsTo(User::class, 'artisan_id');
    }

    public function reviewer() {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function order() {
        return $this->belongsTo(Order::class);
    }
}
