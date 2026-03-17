<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Messages') }}
            </h2>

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
                                    <th class="px-6 py-3">Name</th>
                                    <th class="px-6 py-3 text-center">Email</th>
                                    <th class="px-6 py-3 text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($messages as $message)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">

                                        <td class="px-6 py-4">
                                            {{ $message->id }}
                                        </td>

                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                            {{ $message->name }}
                                        </td>

                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                            {{ $message->email }}
                                        </td>

                                        <td class="px-6 py-4 flex justify-center gap-2">

                                            <a href="{{ route('messages.show', $message) }}"
                                                class="bg-teal-500 text-white px-3 py-1 rounded hover:bg-teal-600 transition">
                                                Show
                                            </a>



                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="3" class="text-center py-6 text-gray-500">
                                            No messages found.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-6">
                        {{ $messages->links() }}
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
