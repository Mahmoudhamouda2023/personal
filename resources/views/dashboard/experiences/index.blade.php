<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Experiences') }}
            </h2>
            <a class="bg-amber-500 text-white px-2 py-1 rounded hover:bg-amber-600 duration-300"
                href="{{ route('experiences.create') }}">
                Add new Experiences
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">


                    <div
                        class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                        <table class="w-full text-sm text-left rtl:text-right text-body">
                            <thead class="bg-neutral-secondary-soft border-b border-default">
                                <tr>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        ID
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Title
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Company
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Location
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Start_date
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        End_Date
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($experiences as $exp)
                                    <tr
                                        class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                                        <td class="px-6 py-4">
                                            {{ $exp->id }}
                                        </td>
                                        <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                            {{ $exp->title }}
                                        </th>

                                        <td class="px-6 py-4">
                                            {{ $exp->company }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $exp->location }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $exp->start_date }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $exp->end_date }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <a class="bg-teal-500 text-white px-2 py-1 rounded hover:bg-teal-600 duration-300"
                                                href="{{ route('experiences.edit', $exp->id) }}">
                                                Edit
                                            </a>

                                            <form class="inline" action="{{ route('experiences.destroy', $exp->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    class="bg-red-500 text-white px-2 py-.5 rounded hover:bg-red-600 duration-300">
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
    </div>
</x-app-layout>
