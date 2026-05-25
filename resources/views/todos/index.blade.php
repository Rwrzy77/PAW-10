<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Tugas Saya
            </h2>
            <a href="{{ route('todos.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                + Tambah Tugas
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800 border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <p class="text-sm text-gray-500">Total</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <p class="text-sm text-gray-500">Belum Selesai</p>
                    <p class="text-2xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <p class="text-sm text-gray-500">Selesai</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['done'] }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                <form method="GET" action="{{ route('todos.index') }}" class="flex flex-wrap gap-2">
                    <span class="text-sm text-gray-600 self-center mr-2">Filter:</span>
                    <a href="{{ route('todos.index', ['filter' => 'all']) }}"
                        class="px-3 py-1 rounded-full text-sm {{ $filter === 'all' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Semua
                    </a>
                    <a href="{{ route('todos.index', ['filter' => 'pending']) }}"
                        class="px-3 py-1 rounded-full text-sm {{ $filter === 'pending' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Belum Selesai
                    </a>
                    <a href="{{ route('todos.index', ['filter' => 'done']) }}"
                        class="px-3 py-1 rounded-full text-sm {{ $filter === 'done' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Selesai
                    </a>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if ($todos->isEmpty())
                    <div class="p-6 text-center text-gray-500">
                        Belum ada tugas.
                        <a href="{{ route('todos.create') }}" class="text-indigo-600 hover:underline">Tambah tugas pertama</a>
                    </div>
                @else
                    <ul class="divide-y divide-gray-200">
                        @foreach ($todos as $todo)
                            <li class="p-4 sm:p-6 {{ $todo->is_done ? 'bg-gray-50' : '' }}">
                                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                    <div class="flex gap-3 flex-1 min-w-0">
                                        <form method="POST" action="{{ route('todos.toggle', $todo) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded border {{ $todo->is_done ? 'border-green-500 bg-green-500 text-white' : 'border-gray-300 hover:border-indigo-500' }}"
                                                title="{{ $todo->is_done ? 'Tandai belum selesai' : 'Tandai selesai' }}">
                                                @if ($todo->is_done)
                                                    <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                    </svg>
                                                @endif
                                            </button>
                                        </form>
                                        <div class="min-w-0">
                                            <p class="font-medium text-gray-900 {{ $todo->is_done ? 'line-through text-gray-500' : '' }}">
                                                {{ $todo->task }}
                                            </p>
                                            @if ($todo->description)
                                                <p class="mt-1 text-sm text-gray-600 {{ $todo->is_done ? 'line-through' : '' }}">
                                                    {{ $todo->description }}
                                                </p>
                                            @endif
                                            <div class="mt-2 flex flex-wrap gap-2 items-center">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $todo->priorityColor() }}">
                                                    {{ $todo->priorityLabel() }}
                                                </span>
                                                @if ($todo->due_date)
                                                    <span class="text-xs text-gray-500">
                                                        Deadline: {{ $todo->due_date->format('d M Y') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex gap-2 sm:shrink-0">
                                        <a href="{{ route('todos.edit', $todo) }}"
                                            class="inline-flex items-center px-3 py-1.5 bg-white border border-gray-300 rounded-md text-xs font-semibold text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('todos.destroy', $todo) }}"
                                            onsubmit="return confirm('Hapus tugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 bg-red-600 border border-transparent rounded-md text-xs font-semibold text-white uppercase tracking-widest hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="p-4 border-t border-gray-200">
                        {{ $todos->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
