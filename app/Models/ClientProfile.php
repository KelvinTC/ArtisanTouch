<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'company_name',
        'preferred_budget_range',
        'project_types_interested',
        'communication_preference'
    ];

    protected $casts = [
        'project_types_interested' => 'array'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function projects() {
        return $this->hasMany(Project::class);
    }
}
