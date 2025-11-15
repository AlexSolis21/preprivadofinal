@props(['items' => null])

@php
    $navItems = $items ?? $items = $attributes->get('items') ?? null;
    // If component class passed items, $items will be available; otherwise use $items from component
    if (empty($navItems) && isset($items) && is_array($items)) {
        $navItems = $items;
    }
    // If still empty, fallback will be provided by class-based component
    if (empty($navItems) && isset($component) && isset($component->items)) {
        $navItems = $component->items;
    }

    $isActive = function ($route) {
        // Allow patterns like 'clientes.*' or exact names
        return request()->routeIs($route) ? 'background:rgba(0,0,0,0.08);' : '';
    };
@endphp

<aside style="width:220px;background:#942a20;color:#fff;border-radius:8px;padding:1rem;min-height:70vh;">
    <div style="font-weight:700;font-size:1.25rem;margin-bottom:1rem">LA SUERTE</div>
    <nav style="display:flex;flex-direction:column;gap:0.75rem">
        @foreach($navItems as $item)
            <a href="{{ route($item['route']) }}" style="display:flex;align-items:center;gap:0.6rem;color:#fff;padding:0.5rem;border-radius:6px;text-decoration:none;{{ $isActive($item['route']) }}">{{ $item['icon'] ?? '' }} {{ $item['label'] }}</a>
        @endforeach
    </nav>
</aside>
