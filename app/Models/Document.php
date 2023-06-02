<?php

namespace App\Models;


use App\Core\DefaultModel;

class Document extends DefaultModel
{
    protected $with = ['user'];

    public function user()
    {
        return $this->hasOne(User::class , 'id' , 'user_id');
    }
}