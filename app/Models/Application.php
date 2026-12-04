<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function reviews()
    {
        return $this->hasOne(Review::class);
    }

    protected $fillable = ['user_id', 'course_id', 'payments', 'status', 'date'];
    protected $casts = ['date' => 'date'];
}
