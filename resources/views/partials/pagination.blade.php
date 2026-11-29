{{-- Pagination au style de la maquette. Utilisée par : {{ $films->links('partials.pagination') }} --}}
@if ($paginator->hasPages())
  <nav aria-label="Pagination">
    <ol class="flex flex-wrap justify-center gap-2">
      @foreach ($elements as $element)
        @if (is_string($element))
          <li><span class="flex size-11 items-center justify-center text-second">…</span></li>
        @else
          @foreach ($element as $page => $url)
            <li>
              <a href="{{ $url }}" @if ($page == $paginator->currentPage()) aria-current="page" @endif
                 class="appui flex size-11 items-center justify-center rounded-full bg-white font-semibold tabular-nums shadow-[0_1px_3px_rgb(0_0_0/0.08)] hover:text-rouge aria-[current=page]:bg-rouge aria-[current=page]:text-white">{{ $page }}</a>
            </li>
          @endforeach
        @endif
      @endforeach
    </ol>
  </nav>
@endif
