<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Home | {{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="w-full bg-white flex flex-col">
        <nav class="w-full h-20 flex flex-row bg-gray-300 px-5 lg:px-10 items-center justify-between fixed">
            <div class="h-fit p-2 border">
                MyLibrary
            </div>
            <ul class="hidden lg:flex flex-row gap-7.5 items-center">
                <li>Home</li>
                <li>Books</li>
                <li>Categories</li>
                <li>
                    <button class="p-2 bg-blue-800 text-white">Login</button>
                </li>
            </ul>
            <div class="w-10 h-10 bg-gray-500 inline lg:hidden"></div>
        </nav>

        <section id="hero-section" 
         class="w-full h-screen flex flex-col items-center justify-center bg-cover bg-center px-10" 
         style="--bg-url: url('{{ asset('image/bg_perpus_path.png') }}'); background-image: var(--bg-url); background-size: cover;">
            <h1 class="font-bold text-2xl lg:text-4xl text-white">Selamat datang di MyLibrary</h1>
            <p class="text-xl mt-5 w-full lg:w-1/2 text-center text-white">Jelajahi ribuan koleksi buku kami secara bebas. Temukan bacaan favoritmu sekarang, dan daftarkan dirimu menjadi anggota untuk mulai meminjam buku dengan mudah!</p>
            <button class="bg-blue-700 w-fit p-4 mt-5 text-xs lg:text-base">Daftar anggota sekarang</button>
        </section>

        <section id="book-section"
            class="w-full p-5 lg:p-10 flex flex-col">
        <div class="w-full flex flex-row justify-between items-center">
            <h2 class="font-bold text-4xl">Section Title</h2>
            <a href="" class="ms-auto hidden lg:inline">
                Lihat Lainnya
            </a>
        </div>
        <div class="mt-5 lg:mt-10 grid grid-cols-1 lg:grid-cols-4 gap-5 lg:gap-10">
            @for($index = 0; $index < 8; $index++)
            <div class="w-full h-100 bg-gray-500">
            </div>
            @endfor
        </div>
        <a href="" class="inline mt-5 mx-auto lg:hidden">
            Lihat Lainnya
        </a>
        </section>

        <footer class="w-full px-5 lg:px-10 pt-5 lg:pt-10 pb-5 flex flex-col gap-10 lg:gap-0">
            <div class="w-full grid grid-cols-1 lg:grid-cols-4">
                <div class="flex flex-col col-span-2">
                    <div class="w-fit h-fit p-2 border">
                        MyLibrary
                    </div>
                    <p class="font-light text-base mt-4">
                        Placeholde text
                    </p>
                </div>
                <div class="flex flex-row">
                    <span class="font-bold lg:font-light text-base lg:text-2xl uppercase">
                        Links
                    </span>
                    <a href="#" class="mt-4 font-light text-base">
                        Link 1
                    </a>
                    <a href="#" class="font-light">
                        Link 2
                    </a>
                </div>
                <div class="flex flex-row">
                    <span class="font-bold lg:font-light text-base lg:text-2xl uppercase">
                        Contacts
                    </span>
                    <a href="#" class="mt-4 font-light text-base">
                        Contact 1
                    </a>
                    <a href="#" class="font-light">
                        Contact 2
                    </a>
                </div>
            </div>
            <span class="font-light text-xs mt-15 mx-auto">
                &copy; Copyright 2026 MyLibrary
            </span>
        </footer>
    </body>
</html>