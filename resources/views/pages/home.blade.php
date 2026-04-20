<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ragaku Studio</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0B0F19] text-white">

  {{-- Navbar --}}
  @include('components.navbar')

  {{-- Hero --}}
  @include('components.hero')

</body>

</html>