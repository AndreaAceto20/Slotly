<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            New professional
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('admin_professionals.store') }}" class="max-w-xl space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="name" value="Name*" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                required />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="email" value="Email*" />
                            <textarea id="email" name="email" rows="4" required
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('description') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="password" value="Password*" />
                                <x-text-input id="password" name="password" type="password" min="5" step="5"
                                    class="mt-1 block w-full" required />
                                <x-input-error class="mt-2" :messages="$errors->get('password')" />
                            </div>
                            <div>
                                <x-input-label for="password_confirmation" value=" Confirm Password*" />
                                <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                                class="mt-1 block w-full" required autocomplete="new-password" />
                            </div>

                            <div>
                                <x-input-label for="business_name" value="Business name*" />
                                <x-text-input id="business_name" name="business_name" type="text" min="0" step="0.01"
                                    class="mt-1 block w-full" required />
                                <x-input-error class="mt-2" :messages="$errors->get('business_name')" />
                            </div>

                            <div>
                                <x-input-label for="bio" value="Bio" />
                                <x-text-input id="bio" name="bio" type="text" min="0" step="0.01"
                                    class="mt-1 block w-full"  />
                                <x-input-error class="mt-2" :messages="$errors->get('bio')" />
                            </div>
                        </div>
                            <x-input-label for="phone" value="Phone" />
                                <x-text-input id="phone" name="phone" type="text" min="0" step="0.01"
                                    class="mt-1 block w-full"  />
                                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                        <div>
                            
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>Create professional</x-primary-button>
                            <a href="{{ route('admin_professionals.index') }}"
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