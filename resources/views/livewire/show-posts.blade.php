<div class="space-y-4">
    <flux:heading size="xl" class="mb-5">記事ページ</flux:heading>

    <div class="flex items-center justify-between mt-6 mb-6 gap-4">
        <flux:input
            wire:model.live="search"
            icon="magnifying-glass"
            class="w-64"
            placeholder="タイトルで検索"
        />

        @auth
            <flux:button href="{{ route('posts.create') }}" wire:navigate variant="primary">
                新規作成
            </flux:button>
        @endauth
    </div>

    <div>
        全{{ $posts->total() }}件
    </div>

    @foreach ($posts as $post)
        <article class="p-4 rounded-lg dark:bg-stone-900">
            <a href="{{ route('posts.show', $post) }}" wire:navigate class="block">
                <flux:text class="mt-4">{{ $post->created_at->format('y/m/d') }}</flux:text>
                <flux:heading size="lg" level="2" class="mt-2">{{ $post->title }}</flux:heading>
                <flux:text class="mt-2">{{ Str::limit($post->body, 100) }}</flux:text>
                <flux:text class="mt-4">投稿者： {{ $post->user->name }}</flux:text>
            </a>
        </article>
    @endforeach

    <div class="mt-6">
        {{ $posts->links() }}
    </div>

    <div id="back-to-top" class="fixed bottom-4 right-4">
        <flux:button
            type="button"
            variant="primary"
        >
            ↑ Topへ戻る
        </flux:button>
    </div>

</div>