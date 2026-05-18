@props([
    'user' => null,
    'size' => 'md',
])

@php
    $sizes = [
        'xs' => 'w-6 h-6 text-[10px]',
        'sm' => 'w-8 h-8 text-xs',
        'md' => 'w-9 h-9 text-sm',
        'lg' => 'w-11 h-11 text-base',
        'xl' => 'w-14 h-14 text-lg',
        '2xl' => 'w-20 h-20 text-2xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $initial = $user ? strtoupper(mb_substr($user->name, 0, 1)) : '?';
    $hasAvatar = $user && $user->avatar;
@endphp

@if ($hasAvatar)
    <img src="{{ asset('storage/' . $user->avatar) }}"
         alt="{{ $user->name }}"
         {{ $attributes->merge(['class' => "inline-block $sizeClass rounded-full object-cover ring-1 ring-slate-200"]) }} />
@else
    <span {{ $attributes->merge(['class' => "inline-flex items-center justify-center $sizeClass rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-semibold shrink-0"]) }}>
        {{ $initial }}
    </span>
@endif
