<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Language') }}
            </h2>

            <a class="bg-amber-500 hover:bg-amber-600 text-white py-1 px-2 rounded duration-300"
                href="{{ route('languages.index') }}">
                <i class="fa fa-arrow-left mr-1"></i> All Languages
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="max-w-xl mx-auto p-6 bg-white rounded-lg shadow-sm">
                        <form action="{{ route('languages.update', $language->id) }}" method="POST" class="space-y-6">

                            @csrf
                            @method('PUT')

                            {{-- Title --}}
                            <div>
                                <x-input-label for="title" value="Language Title" />
                                <x-text-input id="title" name="title" type="text"
                                    class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300 shadow-sm
                                           focus:border-amber-500 focus:ring-amber-500 focus:ring-1"
                                    :value="old('title', $language->title)" />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            {{-- Actions --}}
                            <div class="flex justify-end border-t pt-4">
                                <button type="submit"
                                    class="px-4 py-2 bg-blue-500 text-white rounded-md
                                               hover:bg-blue-600 focus:outline-none focus:ring-2
                                               focus:ring-blue-400 focus:ring-offset-2 transition">
                                    Update Language
                                </button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
