<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    protected $fillable = ['application_id', 'text'];
}
