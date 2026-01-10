<div>
    <div class="max-w-7xl mx-auto mt-10 px-4 sm:px-6 lg:px-8">
    
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800 border-b pb-2">1. Registrar Nodo de Datos</h2>
            
            <div class="mb-3">
                <label class="block font-bold text-gray-700 text-sm">Alias del Servidor</label>
                <input wire:model="node_name" type="text" class="border border-gray-300 w-full p-2 rounded focus:ring-blue-500 focus:border-blue-500" placeholder="Ej: AWS RDS Principal">
            </div>

            <div class="mb-3">
                <label class="block font-bold text-gray-700 text-sm">Host / IP</label>
                <input wire:model="node_host" type="text" class="border border-gray-300 w-full p-2 rounded" placeholder="127.0.0.1">
            </div>

            <div class="grid grid-cols-3 gap-2 mb-3">
                <div class="col-span-2">
                    <label class="block font-bold text-gray-700 text-sm">Usuario DB</label>
                    <input wire:model="node_user" type="text" class="border border-gray-300 w-full p-2 rounded">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 text-sm">Puerto</label>
                    <input wire:model="node_port" type="number" class="border border-gray-300 w-full p-2 rounded" placeholder="3306">
                </div>
            </div>

            <div class="mb-4">
                <label class="block font-bold text-gray-700 text-sm">Contraseña DB</label>
                <input wire:model="node_pass" type="password" class="border border-gray-300 w-full p-2 rounded">
            </div>

            <button wire:click="saveNode" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700 w-full font-bold transition">
                Guardar Nodo
            </button>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4 text-blue-600 border-b pb-2">2. Registrar Nuevo Cliente</h2>

            <div class="mb-3">
                <label class="block font-bold text-gray-700 text-sm">ID del Cliente (Slug)</label>
                <input wire:model="t_id" type="text" class="border border-gray-300 w-full p-2 rounded" placeholder="Ej: nike">
                @error('t_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="block font-bold text-gray-700 text-sm">Subdominio</label>
                <div class="flex">
                    <input wire:model="t_domain" type="text" class="border border-gray-300 w-full p-2 rounded-l" placeholder="nike">
                    <span class="inline-flex items-center px-3 rounded-r border border-l-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                        .lvh.me
                    </span>
                </div>
                @error('t_domain') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="block font-bold text-gray-700 text-sm">Seleccionar Nodo (Servidor)</label>
                <select wire:model="t_node_id" class="border border-gray-300 w-full p-2 rounded bg-white">
                    <option value="">Servidor Local (Por defecto)</option>
                    @foreach($nodes as $node)
                        <option value="{{ $node->id }}">{{ $node->name }} ({{ $node->host }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4 p-3 bg-gray-50 rounded border border-gray-200">
                <div class="flex items-center mb-2">
                    <input id="existing_db" type="checkbox" wire:model.live="t_existing" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                    <label for="existing_db" class="ml-2 text-sm font-medium text-gray-900">¿Usar base de datos existente?</label>
                </div>

                @if($t_existing)
                    <div class="mt-2 animate-pulse">
                        <label class="block font-bold text-yellow-700 text-sm">Nombre EXACTO de la Base de Datos</label>
                        <input wire:model="t_db" type="text" class="border border-yellow-400 w-full p-2 rounded focus:ring-yellow-500 focus:border-yellow-500" placeholder="Ej: db_legado_nike">
                        @error('t_db') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                @else
                    <p class="text-xs text-gray-500 mt-1">
                        * Se creará una base de datos nueva automáticamente llamada: 
                        <span class="font-mono bg-gray-200 px-1">tenant_{{ $t_id ?? '...' }}</span>
                    </p>
                @endif
            </div>

            <button wire:click="saveTenant" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full font-bold transition shadow-lg">
                Crear y Desplegar
            </button>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg mt-8 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Clientes Activos</h3>
        </div>
        <ul class="divide-y divide-gray-200">
            @foreach ($tenants as $item)
                <li class="px-6 py-4 hover:bg-gray-50 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-medium text-blue-600 truncate">
                            {{ $item->id }}
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ $item->domains->first()->domain ?? 'Sin dominio' }} 
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $item->db_node ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800' }}">
                                {{ $item->db_node->name ?? 'Local' }}
                            </span>
                            @if($item->is_existing_db)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    DB Externa
                                </span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <a href="http://{{ $item->domains->first()->domain }}:8000/login/" target="_blank" class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none">
                            Abrir Sitio &rarr;
                        </a>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>
</div>
