<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $service->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <table class="w-full text-center border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-300 dark:border-gray-600">
                                <th class="pb-2 w-1/3 border-r-2 border-gray-300 dark:border-gray-600">Field</th>
                                <th class="pb-2">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="py-2 border-r-2 border-gray-300 dark:border-gray-600">Service</td>
                                <td class="py-2">{{ $service->name }}</td>
                            </tr>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="py-2 border-r-2 border-gray-300 dark:border-gray-600">Description</td>
                                <td class="py-2">{{ $service->description }}</td>
                            </tr>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="py-2 border-r-2 border-gray-300 dark:border-gray-600">Duration</td>
                                <td class="py-2">{{ $service->duration_minutes }} min</td>
                            </tr>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="py-2 border-r-2 border-gray-300 dark:border-gray-600">Price</td>
                                <td class="py-2">€ {{ number_format($service->price_cents / 100, 2) }}</td>
                            </tr>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="py-2 border-r-2 border-gray-300 dark:border-gray-600">Deposit</td>
                                <td class="py-2">€ {{ number_format($service->deposit_cents / 100, 2) }}</td>
                            </tr>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="py-2 border-r-2 border-gray-300 dark:border-gray-600">Business</td>
                                <td class="py-2">{{ $service->professional->business_name ?? '-' }}</td>
                            </tr>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="py-2 border-r-2 border-gray-300 dark:border-gray-600">Professional</td>
                                <td class="py-2">{{ $service->professional->name }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 border-r-2 border-gray-300 dark:border-gray-600">Status</td>
                                <td class="py-2">{{ $service->is_active ? 'Active' : 'Inactive' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="mt-6">
                        <a href="{{ route('admin_services.index') }}"
                           class="inline-block underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                            &larr; Back to services
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>