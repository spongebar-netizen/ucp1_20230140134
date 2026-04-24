<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Todo Category') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-6">
                        <a href="{{ route('category.create') }}">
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
                                        TODO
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
                            @foreach ($categories as $category)
                                <tr>
                                    <td class="p-4 border-b border-gray-50 dark:border-gray-700">
                                        <p class="block font-sans text-sm antialiased font-normal leading-normal text-gray-900 dark:text-gray-100">
                                            {{ $category->title }}
                                        </p>
                                    </td>
                                    <td class="p-4 border-b border-gray-50 dark:border-gray-700">
                                        <p class="block font-sans text-sm antialiased font-normal leading-normal text-gray-900 dark:text-gray-100">
                                            {{ $category->todos_count }}
                                        </p>
                                    </td>
                                    <td class="p-4 border-b border-gray-50 dark:border-gray-700">
                                        <form action="{{ route('category.destroy', $category) }}" method="POST" class="inline">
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
