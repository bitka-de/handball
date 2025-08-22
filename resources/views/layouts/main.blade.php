<!DOCTYPE html>
<html lang="de">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>@yield('title', 'HGB')</title>
	@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
	<x-ui.navbar />
	<main class="grow">
		@yield('content')
	</main>

    <x-ui.footer />
</body>
</html>
