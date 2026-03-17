{{-- <x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Languages') }}
            </h2>

            <a href="{{ route('languages.create') }}"
                class="bg-amber-500 text-white px-4 py-2 rounded hover:bg-amber-600 transition">
                Add New Language
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="relative overflow-x-auto border rounded-lg">

                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">

                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-300">
                                <tr>
                                    <th class="px-6 py-3">ID</th>
                                    <th class="px-6 py-3">Title</th>
                                    <th class="px-6 py-3 text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($languages as $language)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">

                                        <td class="px-6 py-4">
                                            {{ $language->id }}
                                        </td>

                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                            {{ $language->title }}
                                        </td>

                                        <td class="px-6 py-4 flex justify-center gap-2">

                                            <a href="{{ route('languages.edit', $language) }}"
                                                class="bg-teal-500 text-white px-3 py-1 rounded hover:bg-teal-600 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('languages.destroy', $language) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this language?')">
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                                                    Delete
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="3" class="text-center py-6 text-gray-500">
                                            No languages found.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-6">
                        {{ $languages->links() }}
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout> --}}



<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Languages') }}
            </h2>

            <a href="{{ route('languages.create') }}"
                class="bg-amber-500 text-white px-4 py-2 rounded hover:bg-amber-600 transition">
                Add New Language
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- Success Message --}}
                    @if (session('success'))
                        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="relative overflow-x-auto border rounded-lg">

                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">

                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-300">
                                <tr>
                                    <th class="px-6 py-3">ID</th>
                                    <th class="px-6 py-3">Title</th>
                                    <th class="px-6 py-3 text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($languages as $language)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">

                                        <td class="px-6 py-4">
                                            {{ $language->id }}
                                        </td>

                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                            {{ $language->title }}
                                        </td>

                                        <td class="px-6 py-4 flex justify-center gap-2">

                                            <a href="{{ route('languages.edit', $language) }}"
                                                class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('languages.destroy', $language) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this language?')">
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                                                    Delete
                                                </button>
                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="3" class="text-center py-6 text-gray-500">
                                            No languages found.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- Pagination --}}
                    <div class="mt-6">
                        {{ $languages->links() }}
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
