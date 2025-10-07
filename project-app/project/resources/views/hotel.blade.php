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

</head>

<body>
    @include('navbar')
    <section class="relative h-screen bg-cover bg-center"
        style="background-image: url('/assets/img/pantai%20koneng%205.jpg');">
        <div class="relative z-10 flex flex-col justify-center h-full max-w-5xl mx-auto px-4">
        </div>
    </section>
    <h2 class="text-3xl font-bold text-center m-8 text-gray-800">Jelajahi Hotel Populer Kami</h2>
    <section class="max-w-5xl m-auto mb-5">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Location by Gmaps</h2>
        <div id="map" class="w-full h-[400px] border rounded-lg shadow-md"></div>
    </section>
    <main class="max-w-5xl mx-auto mb-12">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($hotels as $hotel)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <img src="/storage/{{ $hotel->image }}" alt="{{ $hotel->name }}" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <a href="{{ route('detail', $hotel->id) }}" class="text-xl font-bold mb-2">
                            {{ $hotel->name }}
                        </a>
                        <div class="flex items-center mb-2">
                            <!-- Bintang -->
                            <div class="flex text-yellow-400 mr-2">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $hotel->rating)
                                        <i class="ph-fill ph-star"></i> <!-- Bintang terisi -->
                                    @else
                                        <i class="ph ph-star"></i> <!-- Bintang kosong -->
                                    @endif
                                @endfor
                            </div>
                            <!-- Skor -->
                            <span class="text-sm text-gray-600">{{ $hotel->rating }}/5</span>
                        </div>
                        <p class="text-gray-600">{{ $hotel->kota }},{{ $hotel->provinsi }}</p>
                        <p class="text-gray-600">{{ $hotel->deskripsi }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        </section>
    </main>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var lat = {{ $hotel->detail->latitude }};
            var lng = {{ $hotel->detail->longtitude }};
            var map = L.map('map').setView([lat, lng], 13); // default Indonesia

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            @foreach($hotels as $hotel)
                @if($hotel->detail)
                            var priceIcon = L.divIcon({
                                className: 'custom-price-icon',
                                html: `
                                        <div class="flex items-center gap-1 bg-red-600 text-white px-2 py-1 rounded-full shadow-md text-sm font-semibold">
                                            <i class="ph-fill ph-bed"></i>
                                            Rp {{ number_format($hotel->detail->harga, 0, ',', '.') }}
                                        </div>
                                    `,
                                iconSize: [100, 30],
                                iconAnchor: [50, 15], // posisi anchor di tengah bawah
                            });

                            L.marker([{{ $hotel->detail->latitude }}, {{ $hotel->detail->longtitude }}], { icon: priceIcon })
                                .addTo(map)
                                .bindPopup(`
                        <div style="max-width:200px">
                            <a href="{{ route('detail', $hotel->id) }}">
                                <b>{{ $hotel->name }}</b>
                            </a><br>
                            <img src="/storage/{{ $hotel->image }}" alt="{{ $hotel->name }}" 
                                 style="width:100%; height:120px; object-fit:cover; border-radius:8px; margin:6px 0;">
                            {{ $hotel->detail->alamat }}<br>
                            <span class='text-green-600 font-bold'>Rp {{ number_format($hotel->detail->harga, 0, ',', '.') }}</span>
                        </div>
                    `);
                @endif
            @endforeach

    });
    </script>
    @include('footer')
</body>

</html>