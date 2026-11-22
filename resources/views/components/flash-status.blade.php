@php
    $messages = [
        'service-created'      => ['text' => 'Service created.',      'color' => 'green'],
        'service-updated'      => ['text' => 'Service updated.',      'color' => 'yellow'],
        'service-deleted'      => ['text' => 'Service deleted.',      'color' => 'red'],
        'professional-updated' => ['text' => 'Professional updated.', 'color' => 'yellow'],
    ];

    $styles = [
        'green'  => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
        'yellow' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300',
        'red'    => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300',
    ];

    $status = session('status');
    $message = $messages[$status] ?? null;
@endphp

@if ($message)
    <div
        x-data="{ show: true }"
        x-show="show"
        x-transition
        x-init="setTimeout(() => show = false, 4000)"
        class="mb-4 rounded-md px-4 py-3 text-sm text-center {{ $styles[$message['color']] }}">
        {{ $message['text'] }}
    </div>
@endif