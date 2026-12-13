<div class="space-y-4">
    <div class="flex items-center justify-between">
        <flux:heading size="xl" class="mb-5">記事一覧</flux:heading>

        @auth
            <flux:button href="{{ route('posts.create') }}" variant="primary" wire:navigate>
                新規作成
            </flux:button>
        @endauth
    </div>

    <div class="grid gap-4">
        @foreach ($posts as $post)
            <a href="{{ route('posts.show', $post) }}"" wire:navigate class="block">
                <div class=" p-5 space-y-2">
                    <div class="flex items-center justify-between text-sm">
                        {{ $post->created_at->format('y/m/d') }}
                    </div>

                    <h2 class="text-lg font-bold">
                        {{ $post->title }}
                    </h2>

                    <p class="text-sm">
                        {{ Str::limit($post->body, 100) }}
                    </p>

                    <div class="text-sm">
                        投稿者： {{ $post->user->name }}
                    </div>
                </div>
            </a>
        @endforeach
    </div>

</div>