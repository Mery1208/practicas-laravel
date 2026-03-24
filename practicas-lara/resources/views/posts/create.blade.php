<x-layouts.app title="Crear Nuevo Post">
    <div class="max-w-2xl">
        <flux:button href="{{ route('posts.index') }}" icon="chevron-left" variant="ghost" class="mb-6">Volver al listado</flux:button>

        <form action="{{ route('posts.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <flux:input label="Título del Post" name="title" placeholder="Escribe un título atractivo..." required />
            
            <flux:textarea label="Contenido" name="content" placeholder="¿De qué trata este post?" rows="6" required />
            
            <flux:input label="URL de la imagen (opcional)" name="image" placeholder="https://ejemplo.com/foto.jpg" />

            <input type="hidden" name="user_id" value="{{ auth()->id() }}">

            <div class="flex gap-4 pt-4">
                <flux:button type="submit" variant="primary" class="w-full">Publicar Post</flux:button>
            </div>
        </form>
    </div>
</x-layouts.app>
