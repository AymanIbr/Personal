<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Messages') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="relative overflow-x-auto shadow-xs rounded-lg border border-gray-200">
                        <table class="w-full text-sm text-left text-gray-700">
                            <thead class="uppercase text-xs font-semibold bg-gray-100 border-b">
                                <tr>
                                    <th class="px-6 py-3">ID</th>
                                    <th class="px-6 py-3">Name</th>
                                    <th class="px-6 py-3">Email</th>
                                    <th class="px-6 py-3">Phone</th>
                                    <th class="px-6 py-3">Message</th>
                                    <th class="px-6 py-3">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($messages as $message)
                                    <tr class="border-b hover:bg-gray-50 transition">
                                        <td class="px-6 py-4">{{ $message->id }}</td>
                                        <td class="px-6 py-4">{{ $message->name }}</td>
                                        <td class="px-6 py-4">{{ $message->email }}</td>
                                        <td class="px-6 py-4">{{ $message->phone }}</td>
                                        <td class="px-6 py-4">{{ Str::limit($message->message, 50) }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('show.message', $message->id) }}"
                                                    class="inline-flex items-center px-2 py-1 text-sm bg-teal-500
                                                           text-white rounded hover:bg-teal-600 transition">
                                                    View
                                                </a>

                                                <form action="{{ route('delete.message',$message->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button onclick="return confirm('Are you sure?')"
                                                        class="inline-flex items-center px-2 py-1 text-sm bg-red-500
                                                               text-white rounded hover:bg-red-600 transition">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-6 text-center text-gray-500">
                                            No messages found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
