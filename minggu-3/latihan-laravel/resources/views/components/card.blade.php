@props(['title' => null, 'badge' => null])

<section {{ $attributes->merge(['class' => 'card']) }}>
  @if ($title || $badge)
    <div class="card-head">
      @if ($title)
        <h3>{{ $title }}</h3>
      @endif
      @if ($badge)
        <span class="badge">{{ $badge }}</span>
      @endif
    </div>
  @endif

  {{ $slot }}
</section>
