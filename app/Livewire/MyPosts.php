<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('自分の記事投稿一覧')]
class MyPosts extends Component
{
    use WithPagination;

    public function delete($id): void
    {
        $post = Post::find($id);

        if ($post->user_id !== Auth::id()){
            abort(403);
        }

        $post->delete();

        session()->flash('status', '記事を削除しました。');
    }

    public function render()
    {
        $posts = Post::where('user_id', Auth::id())
        ->latest()
        ->paginate(10);

        return view('livewire.my-posts', [
            'posts' => $posts,
        ]);
    }
}
