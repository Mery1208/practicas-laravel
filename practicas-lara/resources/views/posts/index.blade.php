<x-layouts.app title="Listado de Posts">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-white">Todos los Posts</h2>
        <flux:button href="{{ route('posts.create') }}" icon="plus" variant="primary">Nuevo Post</flux:button>
    </div>

    @if($posts->isEmpty())
        <flux:callout variant="info" class="mb-4">
            No hay posts creados todavía. ¡Crea el primero!
        </flux:callout>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($posts as $post)
                <flux:card class="bg-zinc-800/50 border-zinc-700 flex flex-col h-full">
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-lg font-bold text-indigo-400">{{ $post->title }}</h3>
                            <span class="text-xs text-zinc-500">{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-zinc-300 text-sm line-clamp-3 mb-4">{{ $post->content }}</p>
                    </div>

                    <div class="flex gap-2 mt-4 pt-4 border-t border-zinc-700">
                        <flux:button size="sm" href="{{ route('posts.show', $post->id) }}" variant="ghost">Ver</flux:button>
                        <flux:button size="sm" href="{{ route('posts.edit', $post->id) }}" variant="ghost">Editar</flux:button>
                        <flux:button size="sm" href="{{ route('posts.delete', $post->id) }}" variant="danger">Borrar</flux:button>
                    </div>
                </flux:card>
            @endforeach
        </div>
    @endif
</x-layouts.app>
