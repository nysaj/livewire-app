<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;

#[Title('記事作成ページ')]
class CreatePost extends Component
{
    #[Validate('required', message: 'タイトルは必須です。')]
    #[Validate('min:3', message: 'タイトルは3文字以上で入力してください。')]
    public string $title = '';

    #[Validate('required', message: '本文は必須です。')]
    public string $body = '';

    public function save()
    {
        // 1. アトリビュートに書いたルールで入力値を検証
        $this->validate();

        // 2. ログイン中のユーザーIDを紐づけてDBに保存
        Post::created([
            'title' => $this->title,
            'body' => $this->body,
            'user_id' => Auth::id(),
        ]);

        // 3. 入力値を空にリセット
        $this->reset('title', 'body');

        // 4. 1回限り表示されるフラッシュメッセージを保存
        session()->flash('status', '記事を投稿しました。');

        // *第8章で /posts ルートを作ったらコメントを外す
        // return $this->redirectRoute('posts.index', navigate: true);

    }

    public function render()
    {
        return view('livewire.create-post');
    }
}
