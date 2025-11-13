<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 
        'artisan_id', 
        'title', 
        'description', 
        'project_type',
        'budget_range',
        'timeline',
        'deadline_date',
        'priority',
        'city',
        'state', 
        'country',
        'local_preferred',
        'experienced_only',
        'portfolio_required',
        'reviews_required',
        'specific_artisan_id',
        'communication_method',
        'reference_images',
        'status', 
        'due_date'
    ];

    public function client() {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function artisan() {
        return $this->belongsTo(User::class, 'artisan_id');
    }

    public function messages() {
        return $this->hasMany(Message::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }

    protected $casts = [
        'local_preferred' => 'boolean',
        'experienced_only' => 'boolean', 
        'portfolio_required' => 'boolean',
        'reviews_required' => 'boolean',
        'deadline_date' => 'date',
        'reference_images' => 'array'
    ];
}
