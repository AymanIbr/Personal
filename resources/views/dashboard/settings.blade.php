<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Site Settings') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('settings') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Site Name --}}
                        <div>
                            <x-input-label for="site_name" value="Site Name" />
                            <x-text-input id="site_name" name="site_name" type="text"
                                class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300 shadow-sm
                                       focus:border-amber-500 focus:ring-amber-500 focus:ring-1"
                                value="{{ old('site_name', $settings['site_name'] ?? '') }}"
                                placeholder="Enter Website Name" />
                            <x-input-error :messages="$errors->get('site_name')" class="mt-2" />
                        </div>
                        {{-- Site Logo --}}
                        <div>
                            <x-input-label for="site_logo" value="Site Logo" />

                            <x-text-input name="site_logo" type="file" class="mt-1" />

                            @if (!empty($settings['site_logo']))
                                <div class="mt-3">
                                    <p class="text-sm text-gray-600 mb-1">Current Logo:</p>
                                    <img src="{{ asset($settings['site_logo']) }}" alt="Current Site Logo"
                                        class="w-32 h-32 object-cover rounded border border-gray-300 shadow-sm">
                                </div>
                            @endif

                            <x-input-error :messages="$errors->get('site_logo')" class="mt-2" />
                        </div>


                        {{-- Social Links --}}
                        <div>
                            <x-input-label for="github" value="Github" />
                            <x-text-input id="github" name="github" type="text"
                                class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300 shadow-sm
                                       focus:border-amber-500 focus:ring-amber-500 focus:ring-1"
                                value="{{ old('github', $settings['github'] ?? '') }}"
                                placeholder="Enter Git Hub URL" />
                            <x-input-error :messages="$errors->get('github')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="twitter" value="Twitter" />
                            <x-text-input id="twitter" name="twitter" type="text"
                                class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300 shadow-sm
                                       focus:border-amber-500 focus:ring-amber-500 focus:ring-1"
                                value="{{ old('twitter', $settings['twitter'] ?? '') }}"
                                placeholder="Enter Twitter URL" />
                            <x-input-error :messages="$errors->get('twitter')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="linkedin" value="LinkedIn" />
                            <x-text-input id="linkedin" name="linkedin" type="text"
                                class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300 shadow-sm
                                       focus:border-amber-500 focus:ring-amber-500 focus:ring-1"
                                value="{{ old('linkedin', $settings['linkedin'] ?? '') }}"
                                placeholder="Enter LinkedIn URL" />
                            <x-input-error :messages="$errors->get('linkedin')" class="mt-2" />
                        </div>

                        {{-- Copyright --}}
                        <div>
                            <x-input-label for="copyright" value="Copyright" />
                            <textarea id="copyright" name="copyright" rows="4"
                                class="block mt-1 w-full text-sm py-1.5 px-3 rounded-md border-gray-300 shadow-sm
                                       focus:border-amber-500 focus:ring-amber-500 focus:ring-1 resize-none"
                                placeholder="Enter Copyright Text">{{ old('copyright', $settings['copyright'] ?? '') }}</textarea>
                            <x-input-error :messages="$errors->get('copyright')" class="mt-2" />
                        </div>

                        {{-- Actions --}}
                        <div class="flex justify-end border-t pt-4">
                            <button type="submit"
                                class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600
                                       focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 transition">
                                Save Settings
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
