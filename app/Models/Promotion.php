<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;
    protected $fillable = ['artisan_id', 'title', 'description', 'media_url', 'start_date', 'end_date'];

    public function artisan() {
        return $this->belongsTo(User::class, 'artisan_id');
    }
}
