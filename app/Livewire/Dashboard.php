<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('ダッシュボード')]
class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        $totalPosts = $user->posts()->count();
        $latestPosts = $user->posts()->latest()->take(5)->get();        

        return view('livewire.dashboard', [
            'totalPosts' => $totalPosts,
            'latestPosts' => $latestPosts,
        ]);
    }
}
