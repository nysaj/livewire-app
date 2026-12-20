<div class="max-w-4xl 2xl:max-w-[1600px] mx-auto p-6 mt-12 space-y-6">
    <flux:heading size="xl" class="mb-5">自分の記事一覧</flux:heading>

    <div class="flex justify-between items-center mb-6 gap-4">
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

    @if (session('status'))
        <div class="p-4 bg-green-100 text-green-700 rounded mb-4">
            {{ session('status') }}    
        </div>        
    @endif

    @foreach ($posts as $post )
        <article class="p-4 shadow-lg">
            <flux:text class="mt-4 mb-2">{{ $post->created_at->format('y/m/d') }}</flux:text>
            <flux:heading size="lg" level="2">{{ $post->title }}</flux:heading>
            <div class="flex items-center gap-2 shrink-0 mt-2">
                <flux:button 
                    href="{{ route('posts.edit', $post) }}"
                    wire:navigate
                    icon="pencil-square"
                    size="sm"    
                >編集</flux:button>

                <flux:button
                    wire:click="delete({{ $post->id }})"
                    wire:confirm="本当に削除しますか？"
                    variant="danger"
                    icon="trash"
                    size="sm"
                >削除</flux:button>
            </div>    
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