@props(['status'])

@php
    $classes = match ($status) {
        \App\Models\Order::STATUS_PENDING => 'bg-amber-100 text-amber-800 border-amber-200',
        \App\Models\Order::STATUS_PROCESSING => 'bg-[#F5F3FF] text-[#6D28D9] border-purple-200',
        \App\Models\Order::STATUS_SHIPPED => 'bg-blue-100 text-blue-800 border-blue-200',
        \App\Models\Order::STATUS_COMPLETED => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        \App\Models\Order::STATUS_CANCELLED => 'bg-red-100 text-red-800 border-red-200',
        default => 'bg-gray-100 text-gray-700 border-gray-200',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 text-xs font-semibold rounded-full border '.$classes]) }}>
    {{ $status }}
</span>
