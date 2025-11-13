<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'artisan_id', 'project_id', 'status', 'due_date', 'price'];

    public function client() {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function artisan() {
        return $this->belongsTo(User::class, 'artisan_id');
    }

    public function project() {
        return $this->belongsTo(Project::class);
    }

    public function reviews() {
        return $this->hasMany(Review::class);
    }
}
