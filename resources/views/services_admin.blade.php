<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __("You're in the services page") }}
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <table class="w-full text-center border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-300 dark:border-gray-600">
                                <th class="pb-2 w-1/3 border-r-2 border-gray-300 dark:border-gray-600 table-content">Name of services</th>
                                <th class="pb-2 w-1/3 border-r-2 border-gray-300 dark:border-gray-600 table-content">Business</th>
                                <th class="pb-2 w-1/3 table-content">Professional</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($services as $service)
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <td class="py-2 border-r-2 border-gray-300 dark:border-gray-600 table-content">
                                        {{ $service->name }}
                                    </td>
                                    <td class="py-2 border-r-2 border-gray-300 dark:border-gray-600 table-content">
                                        {{ $service->professional->business_name ?? '-' }}
                                    </td>
                                    <td class="py-2 table-content">
                                        {{ $service->professional->name }}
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
