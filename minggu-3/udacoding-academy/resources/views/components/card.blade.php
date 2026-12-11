@props(['badge' => null, 'badgeClass' => 'badge'])

<article {{ $attributes->merge(['class' => 'card']) }}>
  @if ($badge)
    <span class="{{ $badgeClass }}">{{ $badge }}</span>
  @endif

  {{ $slot }}
</article>
