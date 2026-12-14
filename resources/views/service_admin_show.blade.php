<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $service->name }}
        </h2>
    </x-slot>
    <x-flash-status />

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

                <div class="mt-6 flex items-center justify-between">
                    <a href="{{ route('admin_services.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-sky-400 text-gray-900 text-sm font-semibold shadow-sm hover:bg-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-300 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition duration-150 ease-in-out">
                        &larr; Back to services
                    </a>

                    <x-danger-button
                        x-data=""
                        x-on:click.prevent="$dispatch('open-modal', 'confirm-service-deletion')">
                        {{ __('Delete service') }}
                    </x-danger-button>
                </div>
                </div>
            </div>
        </div>
    </div>
    <x-modal name="confirm-service-deletion" focusable>
        <form method="POST" action="{{ route('admin_services.destroy', $service) }}" class="p-6">
            @csrf
            @method('DELETE')

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Delete this service?') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                "<span class="text-gray-900 dark:text-gray-100 font-bold">{{ $service->name }}</span>"
                will no longer be available for new bookings. Existing bookings are kept.
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button type="button" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button>
                    {{ __('Delete') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>