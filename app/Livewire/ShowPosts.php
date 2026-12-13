<?php

namespace App\Livewire;


use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Post;
use Livewire\Attributes\Layout;

#[Title('記事一覧ページ')]
#[Layout('components.layouts.guest')]
class ShowPosts extends Component
{
    public function render()
    {
        $posts = Post::with('user')->latest()->get();

        return view('livewire.show-posts', [
            
            'posts' => $posts
        ]);
    }
}