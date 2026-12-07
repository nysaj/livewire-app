<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;

    // 一括保存(Post::create)を許可するカラム
    protected $fillable = [
        'title',
        'body',
        'user_id',
    ];

    // この記事は一人のユーザーに属する（多対1）
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
