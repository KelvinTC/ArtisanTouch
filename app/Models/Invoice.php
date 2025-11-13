<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $fillable = ['order_id', 'artisan_id', 'client_id', 'amount', 'status'];

    public function order() {
        return $this->belongsTo(Order::class);
    }

    public function artisan() {
        return $this->belongsTo(User::class, 'artisan_id');
    }

    public function client() {
        return $this->belongsTo(User::class, 'client_id');
    }
}
