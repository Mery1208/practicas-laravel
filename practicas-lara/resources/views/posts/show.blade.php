<x-layouts.app title="Detalle del Post">
    <div class="max-w-3xl">
        <flux:button href="{{ route('posts.index') }}" icon="chevron-left" variant="ghost" class="mb-6">Volver al listado</flux:button>

        <article>
            @if($post->image)
                <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-64 object-cover rounded-xl mb-6 border border-zinc-700 shadow-lg">
            @endif

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-3xl font-bold text-white">{{ $post->title }}</h2>
                <div class="flex gap-2">
                    <flux:button size="sm" href="{{ route('posts.edit', $post->id) }}" icon="pencil-square">Editar</flux:button>
                </div>
            </div>

            <div class="flex items-center gap-2 text-sm text-zinc-400 mb-8 border-b border-zinc-700 pb-4">
                <flux:icon.user class="w-4 h-4" />
                <span>{{ $post->user->name ?? 'Usuario desconocido' }}</span>
                <span class="mx-2">•</span>
                <flux:icon.calendar class="w-4 h-4" />
                <span>{{ $post->created_at->format('d M, Y') }}</span>
            </div>

            <div class="prose prose-invert max-w-none text-zinc-300 leading-relaxed text-lg">
                {!! nl2br(e($post->content)) !!}
            </div>
        </article>
    </div>
</x-layouts.app>
