<x-layouts.app title="Editar Post">
    <div class="max-w-2xl">
        <flux:button href="{{ route('posts.index') }}" icon="chevron-left" variant="ghost" class="mb-6">Volver al listado</flux:button>

        <form action="{{ route('posts.update', $post->id) }}" method="POST" class="space-y-6">
            @csrf
            {{-- Usamos POST con @method('POST') o simplemente POST como definimos en el PostController para simplificar --}}
            
            <flux:input label="Título del Post" name="title" value="{{ $post->title }}" required />
            
            <flux:textarea label="Contenido" name="content" rows="6" required>{{ $post->content }}</flux:textarea>
            
            <flux:input label="URL de la imagen" name="image" value="{{ $post->image }}" />

            <div class="flex gap-4 pt-4">
                <flux:button type="submit" variant="primary" class="w-full">Guardar Cambios</flux:button>
            </div>
        </form>
    </div>
</x-layouts.app>
