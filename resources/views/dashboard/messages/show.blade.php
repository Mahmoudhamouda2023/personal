<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Messages Details') }}
            </h2>

        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <p><b>Name:</b> {{ $message->name }}</p>
                    <p><b>Email:</b> {{ $message->email }}</p>
                    <p><b>Phone:</b> {{ $message->phone }}</p>
                    <p><b>Message:</b> {{ $message->message }}</p>



                </div>

            </div>

        </div>
    </div>
</x-app-layout>
