<div>
    <div class="p-6 bg-white shadow rounded-lg max-w-md mx-auto mt-10">
        <h2 class="text-xl font-bold mb-4">Registrar Nuevo Cliente (Tenant)</h2>

        @if (session()->has('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form wire:submit="save">
            <div class="mb-3">
                <label class="block font-bold">Nombre ID (ej: nike)</label>
                <input wire:model="name" type="text" class="border w-full p-2 rounded">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="block font-bold">Dominio (ej: nike.localhost)</label>
                <input wire:model="domain" type="text" class="border w-full p-2 rounded">
                @error('domain') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="block font-bold">Límite de Usuarios</label>
                <input wire:model="limit" type="number" class="border w-full p-2 rounded">
                @error('limit') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="block font-bold">Contraseña Admin Tenant</label>
                <input wire:model="password" type="password" class="border w-full p-2 rounded">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full">
                Crear y Desplegar
            </button>
        </form>

        <div>
            @foreach ($tenants as $item)
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6">
                        {{ $item->id }}
                        <p>
                            <a href="http://{{$item->domains->first()->domain  }}:8000/">{{ $item->id }}</a>
                        </p>
                    </h3>
                </div>
            @endforeach
        </div>
    </div>
</div>
