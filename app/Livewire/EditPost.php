<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Title('記事編集ページ')]
class EditPost extends Component
{
    public Post $post;

    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('required|string')]
    public string $body = '';

    public function mount(Post $post): void
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $this->post = $post;
        $this->title = $post->title;
        $this->body = $post->body;
    }

    public function update(): void
    {
        if ($this->post->user_id !== Auth::id()) {
            abort(403);
        }

        $this->validate();

        $this->post->update([
            'title' => $this->title,
            'body' => $this->body,
        ]);

        session()->flash('status', '記事を更新しました。');

        $this->redirectRoute('my-posts', navigate: true);
    }


    public function render()
    {
        return view('livewire.edit-post');
    }
}
