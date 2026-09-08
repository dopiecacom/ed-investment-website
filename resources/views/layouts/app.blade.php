<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description"
        content="ED Investment Sp. z o.o. — doradztwo, inwestycje i finanse. Ponad 20 lat doświadczenia na rynku polskim oraz międzynarodowym.">

  <title>@yield('title', config('app.name', 'ED Investment'))</title>

  @fonts
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh font-sans">
  @yield('content')

  @livewireScripts
</body>
</html>
