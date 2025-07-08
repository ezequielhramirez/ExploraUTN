<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ExploraUTN - Autenticación' }}</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Livewire -->
    @livewireStyles
</head>
<body class="bg-gray-50">
    @yield('content')
    {{ $slot ?? '' }}
    
    @livewireScripts
</body>
</html>
