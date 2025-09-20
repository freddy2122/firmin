<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">

    <div class="min-h-screen flex">
        <!-- Image à gauche -->
        <div class="hidden md:flex w-1/2 bg-cover bg-center" style="background-image: url('{{ asset('https://www.shutterstock.com/image-photo/two-happy-mature-business-men-600nw-1671900805.jpg') }}');">
            <!-- Optionnel : tu peux ajouter un overlay ou du texte ici -->
        </div>

        <!-- Formulaire à droite -->
        <div class="w-full md:w-1/2 flex items-center justify-center p-6">
            <div class="w-full max-w-md bg-white shadow-lg rounded-lg px-8 py-6">
                <div class="flex justify-center mb-4">
                    <a href="/">
                        <img src="https://reussiratoutprix.com/img/core-img/ll.png" alt="Logo"
     class="w-28 h-auto max-h-24 object-contain" />

                    </a>
                </div>

                {{-- Affiche le contenu injecté via <x-guest-layout> --}}
                {{ $slot }}
            </div>
        </div>
    </div>

</body>
</html>
