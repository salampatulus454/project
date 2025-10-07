<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Destinasi</title>
    <link rel="stylesheet" href="/assets/styles/style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/fill/style.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
</head>

<body class="font-sans bg-white text-gray-800">
    @include ('navbar')

    <section class="w-full mx-auto mt-10 mb-10 space-y-10 px-4 sm:px-6 lg:px-8">

        {{-- GALERI --}}
        <div class="max-w-5xl m-auto">
            <h3 class="font-bold text-center text-2xl md:text-3xl text-[#282414] mb-4">
                Galeri {{ $hotel->name }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Kiri: Foto utama --}}
                <div>
                    <img class="w-full h-[250px] sm:h-[350px] md:h-[530px] rounded-xl object-cover"
                        src="/storage/{{ $hotel->image }}" alt="Foto utama {{ $hotel->name }}">
                </div>

                {{-- Kanan: Foto tambahan --}}
                <div class="grid grid-rows-2 gap-4">
                    @if($hotel->detail && $hotel->detail->image2)
                        <img class="w-full h-[180px] sm:h-[200px] md:h-[260px] rounded-xl object-cover"
                            src="/storage/{{ $hotel->detail->image2 }}" alt="Foto tambahan 1 {{ $hotel->name }}">
                    @endif

                    @if($hotel->detail && $hotel->detail->image3)
                        <img class="w-full h-[180px] sm:h-[200px] md:h-[260px] rounded-xl object-cover"
                            src="/storage/{{ $hotel->detail->image3 }}" alt="Foto tambahan 2 {{ $hotel->name }}">
                    @endif
                </div>
            </div>
        </div>

        {{-- DETAIL HOTEL --}}
        <section class="max-w-5xl m-auto flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold mb-2">{{ $hotel->name }}</h1>
                <div class="flex items-start text-gray-600 mb-4 text-sm md:text-base">
                    <i class="ph-map-pin-line mr-2 text-xl mt-1"></i>
                    <p>{{ $hotel->alamat }}</p>
                </div>
            </div>
            <div class="mt-2 md:mt-0 text-left md:text-right">
                <p class="text-xl md:text-2xl font-bold text-green-600">
                    Rp {{ number_format($hotel->detail->harga, 0, ',', '.') }}
                </p>
            </div>
        </section>

        {{-- FASILITAS --}}
        <section class="max-w-5xl m-auto">
            <h2 class="text-xl font-bold mb-4">Fasilitas</h2>
            <ul class="space-y-2 text-gray-600 text-sm md:text-base">
                <li class="flex items-center"><i class="ph ph-car-simple text-xl mr-2"></i>Tempat Parkir</li>
                <li class="flex items-center"><i class="ph ph-wifi-high text-xl mr-2"></i>Wi-Fi</li>
                <li class="flex items-center"><i class="ph ph-wind text-xl mr-2"></i>AC</li>
            </ul>
            <p class="mt-6 text-gray-600 text-sm md:text-base">
                Keseluruhan lokasi bagus untuk wisata, rekreasi, bersantap, dan berkeliling.
            </p>
        </section>

        {{-- LOKASI GMAPS LEAFLET --}}
        <section class="max-w-5xl m-auto">
            <h2 class="text-xl font-bold mb-4">Location by Gmaps</h2>
            <div id="map" class="mb-5 w-full h-[250px] sm:h-[300px] md:h-[400px] border rounded-lg shadow-md"></div>
        </section>
    </section>

    @include('footer')

    {{-- LEAFLET SCRIPT --}}
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var lat = {{ $hotel->detail->latitude }};
            var lng = {{ $hotel->detail->longtitude }};

            var map = L.map('map').setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            L.marker([lat, lng])
                .addTo(map)
                .bindPopup(`<div style="max-width:220px">
                    <a href="{{ route('detail', $hotel->id) }}">
                        <b>{{ $hotel->name }}</b>
                    </a><br>
                        <img src="/storage/{{ $hotel->image }}" alt="{{ $hotel->name }}"
                            style="width:100%; height:140px; object-fit:cover; border-radius:8px; margin:6px 0;">
                            <p class="text-sm text-gray-700">{{ $hotel->detail->alamat }}</p>
                        </div>`)
                        .openPopup();
        });
    </script>
</body>

</html>