<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Education') }}
            </h2>

            <a class="bg-amber-500 hover:bg-amber-600 text-white py-1 px-2 rounded duration-300"
                href="{{ route('educations.index') }}">
                <i class="fa fa-arrow-left mr-1"></i> All Educations
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow-sm">
                        <form action="{{ route('educations.update', $education->id) }}" method="POST"
                            class="space-y-6">

                            @csrf
                            @method('PUT')

                            {{-- College & Degree --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="collage" value="College / University" />
                                    <x-text-input id="collage" name="collage" type="text"
                                        class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300 shadow-sm
                                                         focus:border-amber-500 focus:ring-amber-500 focus:ring-1"
                                        :value="old('collage', $education->collage)" />
                                    <x-input-error :messages="$errors->get('collage')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="degree" value="Degree" />
                                    <x-text-input id="degree" name="degree" type="text"
                                        class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300 shadow-sm
                                                         focus:border-amber-500 focus:ring-amber-500 focus:ring-1"
                                        :value="old('degree', $education->degree)" />
                                    <x-input-error :messages="$errors->get('degree')" class="mt-2" />
                                </div>
                            </div>

                            {{-- Dates --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="start_date" value="Start Date" />
                                    <x-text-input id="start_date" name="start_date" type="date"
                                        class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300 shadow-sm
                                                         focus:border-amber-500 focus:ring-amber-500 focus:ring-1"
                                        :value="old('start_date', $education->start_date)" />
                                </div>

                                <div>
                                    <x-input-label for="end_date" value="End Date" />
                                    <x-text-input id="end_date" name="end_date" type="date"
                                        class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300 shadow-sm
                                                         focus:border-amber-500 focus:ring-amber-500 focus:ring-1"
                                        :value="old('end_date', $education->end_date)" />
                                </div>
                            </div>

                            {{-- Location --}}
                            <div>
                                <x-input-label for="location" value="Location" />
                                <x-text-input id="location" name="location" type="text"
                                    class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300 shadow-sm
                                                     focus:border-amber-500 focus:ring-amber-500 focus:ring-1"
                                    :value="old('location', $education->location)" />
                                <x-input-error :messages="$errors->get('location')" class="mt-2" />
                            </div>

                            {{-- Description --}}
                            <div>
                                <x-input-label for="description" value="Description" />
                                <textarea id="description" name="description" rows="4"
                                    class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300 shadow-sm
                                                 focus:border-amber-500 focus:ring-amber-500 focus:ring-1 resize-none">{{ old('description', $education->description) }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>

                            {{-- Actions --}}
                            <div class="flex justify-end border-t pt-4">
                                <button type="submit"
                                    class="px-4 py-2 bg-blue-500 text-white rounded-md
                                               hover:bg-blue-600 focus:outline-none focus:ring-2
                                               focus:ring-blue-400 focus:ring-offset-2 transition">
                                    Update Education
                                </button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
