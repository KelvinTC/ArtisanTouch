<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioItem extends Model
{
    use HasFactory;

    protected $fillable = ['artisan_id', 'title', 'description', 'media_url', 'type', 'price', 'views'];

    public function artisan() {
        return $this->belongsTo(User::class, 'artisan_id');
    }
}
