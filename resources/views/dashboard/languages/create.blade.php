<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Add New Language') }}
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
                        <form action="{{ route('languages.store') }}" method="POST" class="space-y-6">
                            @csrf

                            {{-- Language Title --}}
                            <div>
                                <x-input-label for="title" value="Language Title" />
                                <x-text-input id="title" name="title" type="text"
                                    class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300
                                           focus:border-amber-500 focus:ring-amber-500 focus:ring-1"
                                    :value="old('title')" placeholder="e.g. Laravel, Vue.js, MySQL" />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            {{-- Submit --}}
                            <div class="flex justify-end border-t pt-4">
                                <button type="submit"
                                    class="px-4 py-2 bg-green-500 text-white rounded-md
                                               hover:bg-green-600 focus:ring-2
                                               focus:ring-green-400 transition">
                                    Save Language
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
