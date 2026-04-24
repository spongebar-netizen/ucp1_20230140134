<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Todo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-6">
                        <a href="{{ route('todo.create') }}">
                            <x-primary-button>CREATE</x-primary-button>
                        </a>
                    </div>

                    <table class="w-full text-left table-auto min-w-max">
                        <thead>
                            <tr>
                                <th class="p-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                                    <p class="block font-sans text-sm antialiased font-normal leading-none text-gray-500 dark:text-gray-400 opacity-70">
                                        TITLE
                                    </p>
                                </th>
                                <th class="p-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                                    <p class="block font-sans text-sm antialiased font-normal leading-none text-gray-500 dark:text-gray-400 opacity-70">
                                        CATEGORY
                                    </p>
                                </th>
                                <th class="p-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                                    <p class="block font-sans text-sm antialiased font-normal leading-none text-gray-500 dark:text-gray-400 opacity-70">
                                        STATUS
                                    </p>
                                </th>
                                <th class="p-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                                    <p class="block font-sans text-sm antialiased font-normal leading-none text-gray-500 dark:text-gray-400 opacity-70">
                                        ACTION
                                    </p>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($todos as $todo)
                                <tr>
                                    <td class="p-4 border-b border-gray-50 dark:border-gray-700">
                                        <a href="{{ route('todo.edit', $todo) }}" class="block font-sans text-sm antialiased font-normal leading-normal text-indigo-600 dark:text-indigo-400 hover:underline">
                                            {{ $todo->title }}
                                        </a>
                                    </td>
                                    <td class="p-4 border-b border-gray-50 dark:border-gray-700">
                                        <p class="block font-sans text-sm antialiased font-normal leading-normal text-gray-900 dark:text-gray-100">
                                            {{ $todo->category ? $todo->category->title : 'Empty' }}
                                        </p>
                                    </td>
                                    <td class="p-4 border-b border-gray-50 dark:border-gray-700">
                                        @if($todo->is_complete)
                                            <span class="inline-block px-2 py-1 font-sans text-xs font-semibold leading-none text-green-800 bg-green-200 rounded-md dark:bg-green-800 dark:text-green-200">Completed</span>
                                        @else
                                            <span class="inline-block px-2 py-1 font-sans text-xs font-semibold leading-none text-blue-800 bg-blue-200 rounded-md dark:bg-blue-800 dark:text-blue-200">Ongoing</span>
                                        @endif
                                    </td>
                                    <td class="p-4 border-b border-gray-50 dark:border-gray-700">
                                        @if(!$todo->is_complete)
                                            <form action="{{ route('todo.update', $todo) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="is_complete" value="1">
                                                <button type="submit" class="font-sans text-sm antialiased font-medium text-green-600 dark:text-green-500 hover:underline mr-2">
                                                    Complete
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('todo.destroy', $todo) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-sans text-sm antialiased font-medium text-red-600 dark:text-red-500 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
