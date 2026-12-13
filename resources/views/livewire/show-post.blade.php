<div class="w-full max-w-3xl mx-auto p-6 space-y-6">
    <div>
        <flux:button href="{{ route('posts.index') }}" wire:navigate icon="arrow-left" variant="subtle">
            一覧に戻る
        </flux:button>
    </div>

    <div>
        <flux:heading size="lg" level="1">{{ $post->title }}</flux:heading>

        <div class="mt-3 flex flex-wrap items-center gap-4 text-sm text-zinc-400">
            <div class="flex items-center gap-1.5">
                <flux:icon.calendar class="w-4 h-4" />
                <span>{{ $post->created_at->format('y/m/d') }}</span>
            </div>

            <div class="flex items-center gap-1.5">
                <flux:icon.user class="w-4 h-4" />
                <span>投稿者：{{ $post->user->name }}</span>
            </div>
        </div>
    </div>

    <div class="text-lg leading-relaxed text-gray-800 dark:text-gray-200 mt-5">
        {!! nl2br(e($post->body)) !!}
    </div>
</div>