<section>

    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

       
    </header>

        
    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
        {{ __("Check your account's profile information and email address.") }}
    </p>

    {{-- Content --}}
    <div class="block font-medium text-sm text-gray-700 dark:text-gray-300 pt-2">Name:</div>
    <div class="mt-1">
        <span class="inline-block px-3 py-2 rounded-md shadow-sm border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
        {{ $user->name }}
        </span>
    </div>

    <div class="block font-medium text-sm text-gray-700 dark:text-gray-300 pt-2">Role:</div>
    <div class="mt-1">
        <span class="inline-block px-3 py-2 rounded-md shadow-sm border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
        {{ $user->role->label() }}
        </span>
    </div>
    

    <div class="block font-medium text-sm text-gray-700 dark:text-gray-300 pt-2">Email:</div>
    <div class="mt-1 pb-7">
        <span class="inline-block px-3 py-2 rounded-md shadow-sm border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
        {{ $user->email }}
        </span>
    </div>
    {{-- <x-primary-button
    x-data=""
    x-on:click.prevent="$dispatch('open-modal', 'edit-profile')"
>
    Edit profile
</x-primary-button> --}}
<x-primary-button
    x-data=""
    x-on:click.prevent="$dispatch('open-modal', 'edit-profile')"
>
    Edit profile
</x-primary-button>


    
</section>
