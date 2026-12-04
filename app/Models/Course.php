<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['title'];

    public function application()
    {
        return $this->hasMany(Application::class);
    }
}
