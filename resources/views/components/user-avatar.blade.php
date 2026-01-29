@props(['name' => '', 'size' => 'md'])

@php
$sizes = [
    'sm' => 'h-6 w-6 text-xs',
    'md' => 'h-8 w-8 text-sm',
    'lg' => 'h-10 w-10 text-base',
    'xl' => 'h-12 w-12 text-lg'
];

$sizeClass = $sizes[$size] ?? $sizes['md'];

// Get initials from name
$words = explode(' ', trim($name));
$initials = '';
if (count($words) >= 2) {
    $initials = strtoupper(substr($words[0], 0, 1) . substr($words[count($words) - 1], 0, 1));
} elseif (count($words) === 1 && !empty($words[0])) {
    $initials = strtoupper(substr($words[0], 0, 2));
} else {
    $initials = 'U';
}

// Generate consistent color based on name
$colors = [
    'bg-indigo-600',
    'bg-purple-600',
    'bg-pink-600',
    'bg-blue-600',
    'bg-green-600',
    'bg-yellow-600',
    'bg-red-600',
    'bg-teal-600',
];

$colorIndex = ord($initials[0]) % count($colors);
$bgColor = $colors[$colorIndex];
@endphp

<span class="inline-flex items-center justify-center rounded-full {{ $bgColor }} {{ $sizeClass }} font-semibold text-white">
    {{ $initials }}
</span>
