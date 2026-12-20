<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
    <flux:heading size="xl" class="mb-5">ダッシュボード</flux:heading>

    <div class="grid auto-rows-min gap-4 md:grid-cols-3">
        <div class="flex flex-col justify-center items-center rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <flux:heading size="lg">全記事数</flux:heading>
            <p class="text-[80px] font-bold mt-4">{{ $allPosts }}</p>
        </div>
        <div class="flex flex-col justify-center items-center rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <flux:heading size="lg">自分の記事数</flux:heading>
            <p class="text-[80px] font-bold mt-4">{{ $totalPosts }}</p>
        </div>
        <div class="flex flex-col justify-center items-center rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <flux:heading size="lg">登録ユーザー数</flux:heading>
            <p class="text-[80px] font-bold mt-4">{{ $totalUsers }}</p>
        </div>

        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 flex flex-col gap-3 md:col-span-2">
            <flux:heading size="lg" class="mb-2">クイックアクション</flux:heading>
            <div class="flex flex-wrap gap-3">
                <flux:button href="{{ route('posts.create') }}" icon="plus" variant="primary" wire:navigate>
                    新しい記事を書く
                </flux:button>
                <flux:button href="{{ route('posts.index') }}" icon="book-open" wire:navigate>
                    全記事一覧を見る
                </flux:button>
                <flux:button href="{{ route('my-posts') }}" icon="document-text" wire:navigate>
                    自分の記事を管理
                </flux:button>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
        <flux:heading size="lg" class="mb-4">最近の投稿（最新5件）</flux:heading>
        
        @forelse ($latestPosts as $post)
            <div class="py-3 border-b border-neutral-200 dark:border-neutral-700 latest:border-b-0 flex items-center justify-between gap-4">
                <a href="{{ route('posts.show', $post) }}" class="hover:underline font-medium" wire:navigate>
                    {{ $post->title }}
                </a>
                <flux:text class="shrink-0">
                    {{ $post->created_at->format('y/m/d') }}
                </flux:text>
            </div>
        @empty
            <flux:text>まだ投稿がありません。「新しい記事を書く」から最初の1件を投稿してみましょう。</flux:text>
        @endforelse
    </div>
</div>