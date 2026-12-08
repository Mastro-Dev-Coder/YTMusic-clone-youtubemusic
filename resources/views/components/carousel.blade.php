@props(['items' => []])
<div class="carousel-wrapper">
    <button class="carousel-btn carousel-btn-prev">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round">
            <path d="M15 19l-7-7 7-7" />
        </svg>
    </button>
    <div class="carousel">
        {{ $slot }}
    </div>
    <button class="carousel-btn carousel-btn-next">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round">
            <path d="M9 5l7 7-7 7" />
        </svg>
    </button>
</div>
