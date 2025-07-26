<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discussion extends Model
{
    protected $fillable = ['class_id', 'user_id', 'title', 'content'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

public function class()
{
    return $this->belongsTo(ClassModel::class, 'class_id');
}


    public function replies()
    {
        return $this->hasMany(DiscussionReply::class);
    }
}