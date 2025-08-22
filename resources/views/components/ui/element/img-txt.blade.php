{{-- Text Section --}}
<section class="mx-auto max-w-3xl px-6 py-24 text-center text-balance">

    <x-ui.element.headline type="h2" text="Willkommen beim Handballverein Musterstadt" />

    <x-ui.element.text
        text="Hier dreht sich alles um Handball, Teamgeist und Gemeinschaft. Egal ob du ein erfahrener Spieler bist oder gerade erst anfängst – bei uns findest du deinen Platz im Team." />

    <x-ui.element.link text="Trainingszeiten" />

</section>

{{-- Bild links / Text rechts --}}
<section class="boxed px grid items-center gap-12 bg-neutral-50 py-16 md:grid-cols-2 xl:rounded-xl text-balance">
    <!-- Bild -->
    <div>
        <img src="https://plus.unsplash.com/premium_photo-1709303662270-22915cf61ecd?q=80&w=2671&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
            alt="Handball Team" class="h-80 w-full rounded-2xl object-cover shadow-lg" />
    </div>

    <!-- Text -->
    <div>
        <h2 class="mb-4 text-3xl font-bold text-gray-900">Unser Verein – Mehr als nur Handball</h2>
        <p class="mb-6 leading-relaxed text-gray-700">Bei uns geht es nicht nur um Tore und Punkte. Wir fördern
            Gemeinschaft, Teamgeist und persönliche Entwicklung – auf und neben dem Spielfeld. Ob Jugend, Damen oder
            Herren: Jeder findet seinen Platz.</p>
        <a href="#mitglied"
            class="inline-block rounded-lg bg-indigo-900 px-6 py-3 font-semibold text-white transition hover:bg-indigo-800">
            Mitglied werden </a>
    </div>
</section>


<!-- Text links / Bild rechts (mobil: Bild oben) -->
<section class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 py-16 md:grid-cols-2">
    <!-- Bild (auf Mobil oben, auf Desktop rechts) -->
    <div class="order-1 md:order-2">
        <img src="https://plus.unsplash.com/premium_photo-1709303662278-b67d55b53db2?q=80&w=3432&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
            alt="Handball Action" class="h-80 w-full rounded-2xl object-cover shadow-lg" />
    </div>

    <!-- Text (auf Mobil unten, auf Desktop links) -->
    <div class="order-2 md:order-1 text-balance">
        <h2 class="mb-6 text-3xl font-bold text-gray-900">Warum du Teil unseres Handballvereins werden solltest</h2>
        <ul class="space-y-4 text-gray-700">
            <li class="flex items-start">
                <span class="mr-3 font-bold text-green-600">✓</span>
                Starker Teamgeist und familiäre Atmosphäre
            </li>
            <li class="flex items-start">
                <span class="mr-3 font-bold text-green-600">✓</span>
                Qualifizierte Trainer für jedes Leistungsniveau
            </li>
            <li class="flex items-start">
                <span class="mr-3 font-bold text-green-600">✓</span>
                Regelmäßige Spiele, Turniere und Vereinsfeste
            </li>
            <li class="flex items-start">
                <span class="mr-3 font-bold text-green-600">✓</span>
                Förderung von Jugend bis Senioren
            </li>
            <li class="flex items-start">
                <span class="mr-3 font-bold text-green-600">✓</span>
                Spaß, Bewegung und Freundschaften fürs Leben
            </li>
        </ul>

</section>
