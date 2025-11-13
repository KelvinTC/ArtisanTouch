<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArtisanProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'bio', 
        'specialties', 
        'hourly_rate', 
        'experience_years', 
        'portfolio_views', 
        'average_rating', 
        'completed_projects', 
        'is_featured', 
        'availability',
        'skills', 
        'portfolio_description', 
        'views'
    ];

    protected $casts = [
        'specialties' => 'array',
        'hourly_rate' => 'decimal:2',
        'average_rating' => 'decimal:1',
        'is_featured' => 'boolean',
        'availability' => 'array'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function portfolioItems() {
        return $this->hasMany(PortfolioItem::class);
    }

    public function reviews() {
        return $this->hasMany(Review::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }
}
