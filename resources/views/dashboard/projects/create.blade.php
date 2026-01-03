<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Add New Project
            </h2>
            <a href="{{ route('projects.index') }}" class="bg-amber-500 hover:bg-amber-600 text-white py-1 px-2 rounded">
                <i class="fa fa-arrow-left mr-1"></i> All Projects
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-sm">
            <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Title --}}
                <div>
                    <x-input-label for="title" value="Title" />
                    <x-text-input id="title" name="title" type="text" class="block mt-1 w-full"
                        :value="old('title')" />
                    <x-input-error :messages="$errors->get('title')" />
                </div>

                {{-- Image --}}
                <div>
                    <x-input-label for="image" value="Project Image" />
                    <input type="file" name="image" class="block mt-1 w-full text-sm border-gray-300 rounded-md">
                    <x-input-error :messages="$errors->get('image')" />
                </div>

                {{-- Link --}}
                <div>
                    <x-input-label for="link" value="Project Link" />
                    <x-text-input id="link" name="link" type="url" class="block mt-1 w-full"
                        :value="old('link')" />
                </div>

                {{-- Description --}}
                <div>
                    <x-input-label for="description" value="Description" />
                    <textarea name="description" rows="4" class="block mt-1 w-full border-gray-300 rounded-md resize-none">{{ old('description') }}</textarea>
                </div>

                {{-- Submit --}}
                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                        Save Project
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
