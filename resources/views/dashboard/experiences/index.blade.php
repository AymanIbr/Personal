<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Experiences') }}
            </h2>
            <a class="bg-amber-500 hover:bg-amber-600 text-white py-1 px-2 rounded duration-300"
                href="{{ route('experiences.create') }}">Add new Experiences</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div
                        class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                        <table class="w-full text-sm text-left rtl:text-right text-body">
                            <thead
                                class="uppercase text-black font-bold text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                                <tr>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        ID
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Title
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Company
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Location
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Start Date
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        End Date
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($experiences as $exp)
                                    <tr class="border-b hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $exp->id }}
                                        </td>

                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            {{ $exp->title }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $exp->company }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $exp->location }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $exp->start_date }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $exp->end_date ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('experiences.edit', $exp->id) }}"
                                                    class="inline-flex items-center px-2 py-1 text-sm bg-teal-500
                      text-white rounded hover:bg-teal-600 transition">
                                                    <i class="fa fa-edit mr-1"></i> Edit
                                                </a>

                                                <form action="{{ route('experiences.destroy', $exp->id) }}"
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
                                            No experiences found.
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
