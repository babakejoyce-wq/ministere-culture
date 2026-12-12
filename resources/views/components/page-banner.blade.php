@props(['titre', 'surtitre' => null, 'description' => null])

{{-- Bannière d'en-tête des pages internes (sous l'en-tête fixe) --}}
<section class="relative overflow-hidden bg-gradient-to-b from-primary-deep via-primary to-primary-deep px-gutter-lg pb-16 pt-36 text-on-primary lg:px-gutter-xl">
    <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-50" viewBox="0 0 1440 400" fill="none" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <g stroke="#C9A227" stroke-opacity="0.28" stroke-width="1">
            <line x1="120" y1="90" x2="290" y2="50"/>
            <line x1="290" y1="50" x2="410" y2="140"/>
            <line x1="1040" y1="70" x2="1210" y2="120"/>
            <line x1="1210" y1="120" x2="1320" y2="250"/>
        </g>
        <circle cx="120" cy="90" r="2.5" fill="#ECC246" class="star-twinkle"/>
        <circle cx="290" cy="50" r="3.5" fill="#C9A227" class="star-twinkle" style="animation-delay:0.8s"/>
        <circle cx="410" cy="140" r="2" fill="#ECC246" class="star-twinkle" style="animation-delay:1.4s"/>
        <circle cx="1040" cy="70" r="3" fill="#C9A227" class="star-twinkle" style="animation-delay:0.5s"/>
        <circle cx="1210" cy="120" r="4" fill="#ECC246" class="star-twinkle" style="animation-delay:1.9s"/>
        <circle cx="1320" cy="250" r="2.5" fill="#C9A227" class="star-twinkle" style="animation-delay:2.4s"/>
    </svg>

    <div class="relative z-10 mx-auto max-w-7xl">
        @if ($surtitre)
            <p class="mb-gutter-xs font-label text-label-sm uppercase tracking-widest text-gold">{{ $surtitre }}</p>
        @endif
        <h1 class="font-headline text-display-lg-mobile text-on-primary md:text-display-lg">{{ $titre }}</h1>
        @if ($description)
            <p class="mt-gutter-md max-w-2xl font-body text-body-lg text-on-primary/90">{{ $description }}</p>
        @endif
    </div>
</section>
