<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
        <h1 class="text-2xl font-bold mb-4 text-center">Lista de Tareas</h1>
        {{-- Mensajes de éxito o error --}}
        @if (session('success'))
        <div class="mb-4 p-3 text-green-800 bg-green-100 border border-green-300 rounded">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="mb-4 p-3 text-red-800 bg-red-100 border border-red-300 rounded">
            {{ session('error') }}
        </div>
        @endif

        {{-- Errores de validación --}}
        @if ($errors->any())
        <div class="mb-4 p-3 text-red-800 bg-red-100 border border-red-300 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        {{-- Formulario para agregar tarea --}}
        <form action="{{ route('tasks.store') }}" method="POST" class="flex mb-4">
            @csrf
            <input type="text" name="title" placeholder="Escribe una nueva tarea..."
                class="flex-1 border rounded-l px-3 py-2 focus:outline-none">
            <button class="bg-blue-500 text-white px-4 rounded-r hover:bg-blue-600">Agregar</button>
        </form>

        {{-- Lista de tareas --}}
        <ul>
            @forelse($tasks as $task)
            <li class="flex items-center justify-between mb-2">
                <form action="{{ route('tasks.update', $task) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button class="flex items-center space-x-2">
                        <input type="checkbox" {{ $task->completed ? 'checked' : '' }}
                        class="cursor-pointer" onchange="this.form.submit()">
                        <span class="{{ $task->completed ? 'line-through text-gray-400' : '' }}">
                            {{ $task->title }}
                        </span>
                    </button>
                </form>
                <form action="{{ route('tasks.delete', $task) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500 hover:text-red-700">Eliminar</button>
                </form>
            </li>
            @empty
            <p class="text-gray-500 text-center">No hay tareas registradas.</p>
            @endforelse
        </ul>
    </div>

</body>

</html>