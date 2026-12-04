<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            New service
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('admin_services.store') }}" class="max-w-xl space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="user_id" value="Professional" />
                            <select id="user_id" name="user_id" required
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="">Select a professional</option>
                                @foreach ($professionals as $professional)
                                    <option value="{{ $professional->id }}" @selected(old('user_id') == $professional->id)>
                                        {{ $professional->business_name ?? $professional->name }} ({{ $professional->name }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('user_id')" />
                        </div>

                        <div>
                            <x-input-label for="name" value="Name*" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                :value="old('name')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="description" value="Description*" />
                            <textarea id="description" name="description" rows="4" required
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('description') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="duration_minutes" value="Duration (min)*" />
                                <x-text-input id="duration_minutes" name="duration_minutes" type="number" min="5" step="5"
                                    class="mt-1 block w-full" :value="old('duration_minutes', 30)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('duration_minutes')" />
                            </div>

                            <div>
                                <x-input-label for="price" value="Price (€)*" />
                                <x-text-input id="price" name="price" type="number" min="0" step="0.01"
                                    class="mt-1 block w-full" :value="old('price')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('price')" />
                            </div>

                            <div>
                                <x-input-label for="deposit" value="Deposit Needed(€)*" />
                                <x-text-input id="deposit" name="deposit" type="number" min="0" step="0.01"
                                    class="mt-1 block w-full" :value="old('deposit', 0)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('deposit')" />
                            </div>
                        </div>

                        <div>
                            <input type="hidden" name="Bookable*" value="0">
                            <label for="is_active" class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <input id="is_active" name="is_active" type="checkbox" value="1"
                                    @checked(old('is_active', true))
                                    class="rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                Active (bookable by clients)
                            </label>
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>Create service</x-primary-button>
                            <a href="{{ route('admin_services.index') }}"
                               class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>