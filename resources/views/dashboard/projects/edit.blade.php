{{-- <x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Projects') }}
            </h2>
            <a class="bg-amber-500 text-white px-2 py-1 rounded hover:bg-amber-600 duration-300"
                href="{{ route('projects.index') }}">
                All Projects
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">


                    <form action="{{ route('projects.update', $project->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div>
                            <x-input-label for="title" :value="__('Title')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title"
                                :value="old('title', $project->title)" required autofocus autocomplete="title" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="image" :value="__('Image')" />
                            <x-text-input id="image" class="block mt-1 w-full" type="file" name="image"
                                :value="old('image', $project->image)" required autofocus autocomplete="image" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="link" :value="__('Link')" />
                            <x-text-input id="link" class="block mt-1 w-full" type="text" name="link"
                                :value="old('link', $project->link)" required autofocus autocomplete="link" />
                            <x-input-error :messages="$errors->get('link')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Description')" />
                            <x-textarea id="description" class="block mt-1 w-full" type="text" name="description"
                                required autofocus autocomplete="description"
                                rows="5">{{ old('description', $project->description) }}</x-textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                        <button
                            class="mt-5 bg-green-600 text-white rounded-md px-4 py-1 text-lg
                        hover:bg-green-300">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Project') }}
            </h2>

            <a href="{{ route('projects.index') }}"
                class="bg-amber-500 text-white px-4 py-2 rounded hover:bg-amber-600 transition">
                All Projects
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <form action="{{ route('projects.update', $project->id) }}" method="POST"
                        enctype="multipart/form-data" class="space-y-6">

                        @csrf
                        @method('PUT')

                        {{-- Title --}}
                        <div>
                            <x-input-label for="title" :value="__('Title')" />

                            <x-text-input id="title" name="title" type="text" class="block mt-1 w-full"
                                :value="old('title', $project->title)" required />

                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        {{-- Current Image --}}
                        <div>
                            <x-input-label :value="__('Current Image')" />

                            <img src="{{ asset($project->image) }}" class="w-32 h-32 object-cover rounded border mt-2"
                                alt="project image">
                        </div>

                        {{-- Change Image --}}
                        <div>
                            <x-input-label for="image" :value="__('Change Image')" />

                            <input type="file" name="image" id="image"
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">

                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        {{-- Link --}}
                        <div>
                            <x-input-label for="link" :value="__('Project Link')" />

                            <x-text-input id="link" name="link" type="text" class="block mt-1 w-full"
                                :value="old('link', $project->link)" />

                            <x-input-error :messages="$errors->get('link')" class="mt-2" />
                        </div>

                        {{-- Description --}}
                        <div>
                            <x-input-label for="description" :value="__('Description')" />

                            <textarea id="description" name="description" rows="5"
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $project->description) }}</textarea>

                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        {{-- Buttons --}}
                        <div class="flex items-center gap-3">

                            <button class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700 transition">
                                Update Project
                            </button>

                            <a href="{{ route('projects.index') }}"
                                class="bg-gray-500 text-white px-5 py-2 rounded hover:bg-gray-600 transition">
                                Cancel
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
