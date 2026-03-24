<x-layouts.app title="Dashboard">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Columna Izquierda: Formulario de Creación --}}
        <div class="lg:col-span-1 bg-zinc-800/50 p-6 rounded-xl border border-zinc-700 shadow-xl h-fit">
            <h2 class="text-lg font-bold text-white mb-4">Nuevo Usuario</h2>
            
            <form action="{{ route('dashboard.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                <flux:input label="Nombre" name="name" size="sm" placeholder="Nombre..." required />
                <flux:input label="Email" type="email" name="email" size="sm" placeholder="email@ejemplo.com" required />
                <flux:input label="Password" type="password" name="password" size="sm" placeholder="••••••••" required />
                <flux:button type="submit" variant="primary" size="sm" class="w-full mt-2">Crear Usuario</flux:button>
            </form>
        </div>

        {{-- Columna Derecha: Listado de Usuarios --}}
        <div class="lg:col-span-2 bg-zinc-800/50 p-6 rounded-xl border border-zinc-700 shadow-xl">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-white">Usuarios Existentes</h2>
                <flux:badge variant="neutral" size="sm">{{ count($users) }} Usuarios</flux:badge>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($users as $user)
                    <div class="flex items-center justify-between p-3 bg-zinc-900/50 rounded-lg border border-zinc-700">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-xs font-bold text-white">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-white">{{ $user->name }}</p>
                                <p class="text-[10px] text-zinc-500">{{ $user->email }}</p>
                            </div>
                        </div>
                        
                        <div class="flex gap-1">
                            <flux:button size="xs" variant="ghost" icon="eye" href="{{ route('dashboard.show', $user->id) }}" />
                            <flux:button size="xs" variant="ghost" icon="pencil-square" href="{{ route('dashboard.update', $user->id) }}" />
                            <flux:button size="xs" variant="danger" icon="trash" href="{{ route('dashboard.delete', $user->id) }}" />
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.app>
