<!-- Success Messages -->
@if (session('success'))
    <x-alert type="success" class="mb-4">
        {{ session('success') }}
    </x-alert>
@endif

<!-- Error Messages -->
@if (session('error'))
    <x-alert type="error" class="mb-4">
        {{ session('error') }}
    </x-alert>
@endif

<!-- Warning Messages -->
@if (session('warning'))
    <x-alert type="warning" class="mb-4">
        {{ session('warning') }}
    </x-alert>
@endif

<!-- Validation Errors -->
@if ($errors->any())
    <x-alert type="error" class="mb-4">
        <p class="font-semibold mb-2">Please fix the following errors:</p>
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif
