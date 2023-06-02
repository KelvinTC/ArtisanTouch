<?php

namespace App\Models;

use App\Core\DefaultModel;

class Image extends DefaultModel
{
    public function user()
    {
        return $this->hasOne(User::class , 'id' , 'user_id');
    }
}
