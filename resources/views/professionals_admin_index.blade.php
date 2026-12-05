<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __("You're in the professional page") }}
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-4 flex justify-center">
                        <a href="{{ route('admin_professionals.create') }}"
                        class="inline-flex items-center px-4 py-2 rounded-lg bg-[#38BDF8] hover:bg-[#7DD3FC] text-gray-900 text-sm font-semibold shadow-sm transition duration-150 ease-in-out">
                            + New professional
                        </a>
                    </div>
                    <table class="w-full text-center border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-300 dark:border-gray-600">
                                <th class="pb-2 w-1/5 border-r-2 border-gray-300 dark:border-gray-600">Name of professional</th>
                                <th class="pb-2 w-1/5 border-r-2 border-gray-300 dark:border-gray-600">Mail</th>
                                <th class="pb-2 w-1/5 border-r-2 border-gray-300 dark:border-gray-600">Bio</th>
                                <th class="pb-2 w-1/5">Business Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($professionals as $professional)
                                <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <td class="border-r-2 border-gray-300 dark:border-gray-600">
                                        <a href="/admin/professionals/{{ $professional->slug }}" class="block py-2">{{ $professional->name }}</a>
                                    </td>
                                    <td class="border-r-2 border-gray-300 dark:border-gray-600">
                                        <a href="/admin/professionals/{{ $professional->slug }}" class="block py-2">{{ $professional->email ?? '-' }}</a>
                                    </td>
                                    <td class="border-r-2 border-gray-300 dark:border-gray-600">
                                        <a href="/admin/professionals/{{ $professional->slug }}" class="block py-2">{{ $professional->bio }}</a>
                                    </td>
                                    <td class="">
                                        <a href="/admin/professionals/{{ $professional->slug }}" class="block py-2">{{ $professional->business_name }}</a>

                                    </td> 
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
