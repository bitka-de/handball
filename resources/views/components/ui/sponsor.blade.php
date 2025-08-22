@props([
    'sponsors' => [
        [
            'img' => 'https://upload.wikimedia.org/wikipedia/commons/a/a7/React-icon.svg',
            'url' => 'https://react.dev',
            'alt' => 'React'
        ],
        [
            'img' => 'https://upload.wikimedia.org/wikipedia/commons/6/6a/JavaScript-logo.png',
            'url' => 'https://www.javascript.com',
            'alt' => 'JavaScript'
        ],
        [
            'img' => 'https://upload.wikimedia.org/wikipedia/commons/9/96/SVG_Logo.svg',
            'url' => 'https://svg.org',
            'alt' => 'SVG'
        ],
        [
            'img' => 'https://upload.wikimedia.org/wikipedia/commons/1/17/Google-flutter-logo.png',
            'url' => 'https://flutter.dev',
            'alt' => 'Flutter'
        ],
        [
            'img' => 'https://upload.wikimedia.org/wikipedia/commons/4/4c/Typescript_logo_2020.svg',
            'url' => 'https://www.typescriptlang.org',
            'alt' => 'TypeScript'
],        [
            'img' => 'https://upload.wikimedia.org/wikipedia/commons/a/a7/React-icon.svg',
            'url' => 'https://react.dev',
            'alt' => 'React'
        ],
        [
            'img' => 'https://upload.wikimedia.org/wikipedia/commons/6/6a/JavaScript-logo.png',
            'url' => 'https://www.javascript.com',
            'alt' => 'JavaScript'
        ],
        [
            'img' => 'https://upload.wikimedia.org/wikipedia/commons/9/96/SVG_Logo.svg',
            'url' => 'https://svg.org',
            'alt' => 'SVG'
        ],
        [
            'img' => 'https://upload.wikimedia.org/wikipedia/commons/1/17/Google-flutter-logo.png',
            'url' => 'https://flutter.dev',
            'alt' => 'Flutter'
        ],
        [
            'img' => 'https://upload.wikimedia.org/wikipedia/commons/4/4c/Typescript_logo_2020.svg',
            'url' => 'https://www.typescriptlang.org',
            'alt' => 'TypeScript'
        ]
    ]
])

<style>
.sponsor-slider {
    overflow: hidden;
    position: relative;
    width: 100vw;
    left: 50%;
    right: 50%;
    margin-left: -50vw;
    margin-right: -50vw;
    padding-block: 1.25rem;
    background: #fff;
    max-width: 100vw;
    max-height: none;
}
/* Fade-Effekt für Anfang und Ende */
.sponsor-slider::before,
.sponsor-slider::after {
    content: '';
    position: absolute;
    top: 0;
    width: 80px;
    height: 100%;
    z-index: 2;
    pointer-events: none;
}
.sponsor-slider::before {
    left: 0;
    background: linear-gradient(to right, #fff 0%, rgba(255,255,255,0) 100%);
}
.sponsor-slider::after {
    right: 0;
    background: linear-gradient(to left, #fff 0%, rgba(255,255,255,0) 100%);
}
.sponsor-track {
    display: flex;
    width: max-content;
    gap: 3rem;
    animation: sponsor-scroll 30s linear infinite;
}
.sponsor-slider:hover .sponsor-track {
    animation-play-state: paused;
}
.sponsor-item {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
}
.sponsor-img {
    max-height: 2rem;
    max-width: 30vw;
    filter: grayscale(100%);
    transition: transform 0.2s, filter 0.2s;
}
.sponsor-img:hover {
    transform: scale(1.08);
    filter: grayscale(0%);
}
@keyframes sponsor-scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
</style>

<div class="sponsor-slider" tabindex="0">
    <div class="sponsor-track">
        @foreach($sponsors as $sponsor)
            <div class="sponsor-item">
                <a href="{{ $sponsor['url'] ?? '#' }}" target="_blank" rel="noopener">
                    <img src="{{ $sponsor['img'] }}" alt="{{ $sponsor['alt'] ?? 'Sponsor' }}" class="sponsor-img" />
                </a>
            </div>
        @endforeach
        @foreach($sponsors as $sponsor) {{-- Dupliziere für Endlosschleife --}}
            <div class="sponsor-item">
                <a href="{{ $sponsor['url'] ?? '#' }}" target="_blank" rel="noopener">
                    <img src="{{ $sponsor['img'] }}" alt="{{ $sponsor['alt'] ?? 'Sponsor' }}" class="sponsor-img" />
                </a>
            </div>
        @endforeach
    </div>
</div>