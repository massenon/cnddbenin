{{-- Maillage interne : liens contextuels vers des contenus liés (voir App\Support\InternalLinks). --}}
@if(isset($links) && $links->isNotEmpty())
<nav class="related-links mt-5 pt-4 border-top" aria-labelledby="related-links-title">
  <h2 class="h4 mb-3" id="related-links-title">Pour aller plus loin</h2>
  <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
    @foreach($links as $link)
      <li><span class="text-muted small me-2">{{ $link['kind'] }}</span><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
    @endforeach
  </ul>
</nav>
@endif
