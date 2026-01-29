@props(['score'])

@php
$color = match(true) {
    $score >= 80 => 'green',
    $score >= 60 => 'yellow',
    $score >= 40 => 'orange',
    default => 'red',
};

$status = match(true) {
    $score >= 80 => 'Healthy',
    $score >= 60 => 'Warning',
    $score >= 40 => 'High Risk',
    default => 'Critical',
};

$bgColor = match($color) {
    'green' => 'bg-green-100 text-green-800',
    'yellow' => 'bg-yellow-100 text-yellow-800',
    'orange' => 'bg-orange-100 text-orange-800',
    'red' => 'bg-red-100 text-red-800',
    default => 'bg-gray-100 text-gray-800',
};
@endphp

<div class="flex items-center gap-2">
    <span class="inline-flex items-center rounded-full {{ $bgColor }} px-3 py-1 text-xs font-medium">
        {{ $status }}
    </span>
    <span class="text-2xl font-semibold text-gray-900">{{ $score }}</span>
</div>
