{{-- Header => Navbar --}}
<header id="app-header">
  <div class="h-8 w-full bg-yellow"></div>
  <div class="boxed box-center pxy -mt-6 bg-darkgray text-neutral-50 xl:rounded-xl">
    <div class="text-2xl font-bold">{{ config('app.name') }}</div>
    <nav class="hidden space-x-6 font-medium md:flex">
      <a href="#" class="hover:text-yellow">Spiele</a>
      <a href="#" class="hover:text-yellow">Training</a>
      <a href="#" class="hover:text-yellow">Manschaften</a>
      <a href="#" class="hover:text-yellow">Kontakt</a>
    </nav>
  </div>
</header>