@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="mt-gutter-xl flex flex-wrap items-center justify-center gap-gutter-sm">
        {{-- Précédent --}}
        @if ($paginator->onFirstPage())
            <span aria-hidden="true" class="flex h-10 w-10 items-center justify-center rounded-full border border-gold/20 text-primary/30">
                <span class="material-symbols-outlined">chevron_left</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Page précédente"
               class="flex h-10 w-10 items-center justify-center rounded-full border border-gold/40 text-primary transition-colors hover:bg-gold-soft">
                <span class="material-symbols-outlined" aria-hidden="true">chevron_left</span>
            </a>
        @endif

        {{-- Numéros --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-1 text-on-surface-muted">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="flex h-10 w-10 items-center justify-center rounded-full border border-gold bg-primary font-label text-label-lg text-on-primary">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" aria-label="Aller à la page {{ $page }}"
                           class="flex h-10 w-10 items-center justify-center rounded-full border border-gold/30 bg-surface-card font-label text-label-lg text-primary transition-colors hover:border-gold">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Suivant --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Page suivante"
               class="flex h-10 w-10 items-center justify-center rounded-full border border-gold/40 text-primary transition-colors hover:bg-gold-soft">
                <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
            </a>
        @else
            <span aria-hidden="true" class="flex h-10 w-10 items-center justify-center rounded-full border border-gold/20 text-primary/30">
                <span class="material-symbols-outlined">chevron_right</span>
            </span>
        @endif
    </nav>
@endif
