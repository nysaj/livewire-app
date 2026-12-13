<?php

namespace App\Livewire;


use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\WithPagination;

#[Title('記事一覧ページ')]
#[Layout('components.layouts.guest')]
class ShowPosts extends Component
{
    use WithPagination;

    #[Url]
    public $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $posts = Post::with('user')->where('title', 'like', '%' . $this->search . '%')->latest()->paginate(10);

        return view('livewire.show-posts', [
            
            'posts' => $posts
        ]);
    }
}