<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /* Style bawaan kamu tetap di sini (Tailwind v4 inline) */
                {!! file_get_contents(public_path('css/style_kamu_tadi.css')) !!} 
                /* Catatan: Karena kodenya sangat panjang, pastikan blok CSS tadi tetap ada di sini */
            </style>
        @endif
        
        <style>
            body { background-color: #1b1b18; color: white; }
        </style>
    </head>
    <body class="antialiased">

        <div class="w-full h-64 overflow-hidden mb-12">
            <img src="{{ asset('img/bakery-header.jpg') }}" class="w-full h-full object-cover">
        </div>

        <div class="text-center mb-10">
            <h2 class="text-[#F8B803] text-2xl font-semibold uppercase tracking-widest">Our Menu</h2>
        </div>

        <div class="container mx-auto px-6 pb-20">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
                
                <div class="bg-[#26211c] p-5 rounded-2xl flex flex-col items-center shadow-lg border border-transparent hover:border-[#F8B803] transition">
                    <div class="w-full aspect-[3/4] overflow-hidden rounded-xl mb-4">
                        <img src="{{ asset('img/donat.jpg') }}" alt="Donat" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-[#F8B803] font-bold">Donat Cokelat</h3>
                    <p class="text-gray-400 text-[10px]">Manis & Lembut</p>
                    <p class="text-[#F8B803] mt-2 font-medium">Rp 10.000</p>
                    <a href="#" class="mt-4 bg-[#25D366] text-white px-4 py-2 rounded-full text-[10px] font-bold uppercase">Pesan via WhatsApp</a>
                </div>

                <div class="bg-[#26211c] p-5 rounded-2xl flex flex-col items-center shadow-lg border border-transparent hover:border-[#F8B803] transition">
                    <div class="w-full aspect-[3/4] overflow-hidden rounded-xl mb-4">
                        <img src="{{ asset('img/roti-tawar.jpg') }}" alt="Roti Tawar" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-[#F8B803] font-bold">Roti Tawar</h3>
                    <p class="text-gray-400 text-[10px]">Fresh setiap hari</p>
                    <p class="text-[#F8B803] mt-2 font-medium">Rp 15.000</p>
                    <a href="#" class="mt-4 bg-[#25D366] text-white px-4 py-2 rounded-full text-[10px] font-bold uppercase">Pesan via WhatsApp</a>
                </div>

                <div class="bg-[#26211c] p-5 rounded-2xl flex flex-col items-center shadow-lg border border-transparent hover:border-[#F8B803] transition">
                    <div class="w-full aspect-[3/4] overflow-hidden rounded-xl mb-4">
                        <img src="{{ asset('img/sweet-bun.jpg') }}" alt="Sweet Bun" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-[#F8B803] font-bold">Sweet Bun</h3>
                    <p class="text-gray-400 text-[10px]">Roti manis premium</p>
                    <p class="text-[#F8B803] mt-2 font-medium">Rp 12.000</p>
                    <a href="#" class="mt-4 bg-[#25D366] text-white px-4 py-2 rounded-full text-[10px] font-bold uppercase">Pesan via WhatsApp</a>
                </div>

                <div class="bg-[#26211c] p-5 rounded-2xl flex flex-col items-center shadow-lg border border-transparent hover:border-[#F8B803] transition">
                    <div class="w-full aspect-[3/4] overflow-hidden rounded-xl mb-4">
                        <img src="{{ asset('img/brioche.jpg') }}" alt="Brioche" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-[#F8B803] font-bold">Brioche</h3>
                    <p class="text-gray-400 text-[10px]">French style bread</p>
                    <p class="text-[#F8B803] mt-2 font-medium">Rp 20.000</p>
                    <a href="#" class="mt-4 bg-[#25D366] text-white px-4 py-2 rounded-full text-[10px] font-bold uppercase">Pesan via WhatsApp</a>
                </div>

                <div class="bg-[#26211c] p-5 rounded-2xl flex flex-col items-center shadow-lg border border-transparent hover:border-[#F8B803] transition">
                    <div class="w-full aspect-[3/4] overflow-hidden rounded-xl mb-4">
                        <img src="{{ asset('img/croissant.jpg') }}" alt="Croissant" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-[#F8B803] font-bold">Croissant</h3>
                    <p class="text-gray-400 text-[10px]">Crispy & Buttery</p>
                    <p class="text-[#F8B803] mt-2 font-medium">Rp 18.000</p>
                    <a href="#" class="mt-4 bg-[#25D366] text-white px-4 py-2 rounded-full text-[10px] font-bold uppercase">Pesan via WhatsApp</a>
                </div>

                <div class="bg-[#26211c] p-5 rounded-2xl flex flex-col items-center shadow-lg border border-transparent hover:border-[#F8B803] transition">
                    <div class="w-full aspect-[3/4] overflow-hidden rounded-xl mb-4">
                        <img src="{{ asset('img/begel.jpg') }}" alt="Bagel" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-[#F8B803] font-bold">Bagel</h3>
                    <p class="text-gray-400 text-[10px]">Healthy bakery</p>
                    <p class="text-[#F8B803] mt-2 font-medium">Rp 17.000</p>
                    <a href="#" class="mt-4 bg-[#25D366] text-white px-4 py-2 rounded-full text-[10px] font-bold uppercase">Pesan via WhatsApp</a>
                </div>

            </div>
        </div>
    </body>
</html>