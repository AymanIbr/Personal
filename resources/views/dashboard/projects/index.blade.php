<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Projects
            </h2>

            <a class="bg-amber-500 hover:bg-amber-600 text-white py-1 px-2 rounded duration-300"
                href="{{ route('projects.create') }}">
                Add New Project
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="relative overflow-x-auto shadow-xs rounded-base border border-gray-200">
                        <table class="w-full text-sm text-left text-gray-700">
                            <thead class="uppercase text-sm text-gray font-bold bg-gray-100 border-b">
                                <tr>
                                    <th class="px-6 py-3">ID</th>
                                    <th class="px-6 py-3">Image</th>
                                    <th class="px-6 py-3">Title</th>
                                    <th class="px-6 py-3">Link</th>
                                    <th class="px-6 py-3">Created At</th>
                                    <th class="px-6 py-3">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($projects as $project)
                                    <tr class="border-b hover:bg-gray-50 transition">

                                        <td class="px-6 py-4">
                                            {{ $project->id }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <a target="_blank" href="{{ asset($project->image) }}">
                                                <img src="{{ asset($project->image) }}"
                                                    class="w-14 h-14 object-cover border p-0.5 border-gray-300 rounded">
                                            </a>
                                        </td>

                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            {{ $project->title }}
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($project->link)
                                                <a href="{{ $project->link }}" target="_blank"
                                                    class="text-blue-600 hover:underline">
                                                    Visit
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $project->created_at->format('Y-m-d') }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">

                                                <a href="{{ route('projects.edit', $project->id) }}"
                                                    class="inline-flex items-center px-2 py-1 text-sm bg-teal-500
                                                          text-white rounded hover:bg-teal-600 transition">
                                                    <i class="fa fa-edit mr-1"></i> Edit
                                                </a>

                                                <form action="{{ route('projects.destroy', $project->id) }}"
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
                                        <td colspan="6" class="px-6 py-6 text-center text-gray-500">
                                            No projects found.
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
