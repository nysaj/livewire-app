<div class="space-y-4">
    <div class="flex items-center justify-between">
        <flux:heading size="x1" class="mb-5">記事一覧</flux:heading>

        @auth
            <flux:button href="{{ route('posts.create') }}" variant="primary" wire:navigate>
                新規作成
            </flux:button>
        @endauth
    </div>

    <div class="grid gap-4">
        @foreach ($posts as $post)
            <div class=" p-5 space-y-2">
                <div class="flex items-center justify-between text-sm">
                    {{ $post->created_at->format('y/m/d') }}
                </div>

                <h2 class="text-lg font-bold">
                    <a href="#" class="hover:underline">
                        {{ $post->title }}
                    </a>
                </h2>

                <p class="text-sm">
                    {{ Str::limit($post->body, 100) }}
                </p>

                <div class="text-sm">
                    投稿者： {{ $post->user->name }}
                </div>
            </div>
        @endforeach
    </div>

</div>