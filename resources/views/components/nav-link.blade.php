@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#00B7B5] text-sm font-semibold leading-5 text-[#005461] dark:text-[#00B7B5] focus:outline-none focus:border-[#018790] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-[#005461] dark:hover:text-[#00B7B5] hover:border-[#00B7B5]/50 focus:outline-none focus:text-[#005461] dark:focus:text-[#00B7B5] focus:border-[#00B7B5]/50 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
