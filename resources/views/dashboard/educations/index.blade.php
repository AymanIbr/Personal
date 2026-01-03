<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Educations') }}
            </h2>
            <a class="bg-amber-500 hover:bg-amber-600 text-white py-1 px-2 rounded duration-300"
                href="{{ route('educations.create') }}">
                Add new Education
            </a>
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
                                    <th class="px-6 py-3">Collage</th>
                                    <th class="px-6 py-3">Degree</th>
                                    <th class="px-6 py-3">Location</th>
                                    <th class="px-6 py-3">Start Date</th>
                                    <th class="px-6 py-3">End Date</th>
                                    <th class="px-6 py-3">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($educations as $education)
                                    <tr class="border-b hover:bg-gray-50 transition">
                                        <td class="px-6 py-4">
                                            {{ $education->id }}
                                        </td>

                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            {{ $education->collage }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $education->degree }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $education->location }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $education->start_date }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $education->end_date ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('educations.edit', $education->id) }}"
                                                    class="inline-flex items-center px-2 py-1 text-sm bg-teal-500
                                                           text-white rounded hover:bg-teal-600 transition">
                                                    <i class="fa fa-edit mr-1"></i> Edit
                                                </a>

                                                <form action="{{ route('educations.destroy', $education->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button onclick="return confirm('Are you sure?')"
                                                        class="inline-flex items-center px-2 py-1 text-sm bg-red-500
                                                               text-white rounded hover:bg-red-600 transition">
                                                        <i class="fa fa-trash mr-1"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-6 text-center text-gray-500">
                                            No educations found.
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
