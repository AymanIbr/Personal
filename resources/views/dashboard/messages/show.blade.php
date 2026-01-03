<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Message Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="mb-4">
                    <h3 class="font-bold text-gray-700">Name:</h3>
                    <p class="text-gray-900">{{ $message->name }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="font-bold text-gray-700">Email:</h3>
                    <p class="text-gray-900">{{ $message->email }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="font-bold text-gray-700">Phone:</h3>
                    <p class="text-gray-900">{{ $message->phone }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="font-bold text-gray-700">Message:</h3>
                    <p class="text-gray-900 whitespace-pre-line">{{ $message->message }}</p>
                </div>

                <a href="{{ route('messages') }}"
                    class="inline-block mt-4 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    Back to Messages
                </a>

            </div>
        </div>
    </div>
</x-app-layout>
