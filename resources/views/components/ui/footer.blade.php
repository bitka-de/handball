{{-- Footer --}}
<footer class="pxy bg-neutral-100">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between px-6 md:flex-row">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Alle Rechte vorbehalten.</p>
        <div class="mt-4 flex space-x-4 md:mt-0">
            <a href="#" class="hover:text-white">Impressum</a>
            <a href="#" class="hover:text-white">Datenschutz</a>
        </div>
    </div>
</footer>
