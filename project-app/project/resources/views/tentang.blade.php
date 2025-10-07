<!DOCTYPE html>
<html lang="en">
<head>    
  <meta charset="UTF-8">    
  <meta name="viewport" content="width=device-width, initial-scale=1.0">    
  <title>Tentang</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Handwriting & Body -->
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/@phosphor-icons/web"></script>
  <style>
    .font-script { font-family: 'Great Vibes', cursive; }
    .font-body { font-family: 'Quicksand', sans-serif; }
  </style>
</head>
<body>
    @include('navbar')
    
<section class="relative h-screen bg-cover bg-center" style="background-image: url('/assets/img/pantai%20koneng%204.jpg');">
    <div class="relative z-10 flex flex-col justify-center h-full max-w-5xl mx-auto px-4">
    </div>
</section> 

<section class="bg-gray-100 py-16">
  <div class="max-w-5xl mx-auto flex flex-col lg:flex-row items-center lg:space-x-12">
    <div class="w-full lg:w-3/5 p-5">
      <h2 class="text-3xl font-bold text-gray-800 mb-4">Pantai Koneng</h2>
      <p class="text-gray-600 leading-relaxed">
        Pantai Koneng yang terletak di Kelurahan Teluk Makmur, Kecamatan Medang Kampai, Kota Dumai ini lokasinya sekitar 19 km dari pusat kota. Daerah yang berada di kawasan pesisir ini berhadapan langsung dengan negara seberang dengan potensi wisata perairan yang menarik. Pantai Koneng memiliki sensasi pasir pantai dan dengan hamparan pasir dan laut khas pesisir timur Pulau Sumatera, bebatuan di bibir pantai, jejeran rimbun pohon kelapa dan mengundang kita berfoto sepuasnya untuk menambah kenangan koleksi foto di media social. Untuk lebih merasakan sensasi langsung hamparan laut Pantai Koneng kita bisa menikmati atraksi air yaitu dengan menaiki speedboat. Di Pantai Koneng tersebut pengunjung bebas memilih sejumlah saung di sana untuk duduk santai sambil menikmati pantai dan merasakan semilir angin berhembus sambil menikmati kuliner ataupun cemilan. Harga tiket dipantai koneng sebesar Pengunjung yang ingin menikmati Pantai Koneng akan dikenakan tiket masuk sebesar Rp 30.000 untuk satu rombongan kendaraan roda empat dan Rp 10.000 untuk sepeda motor. Jarak tempuh Pantai Koneng dari pusat Kota Dumai sekitar 20 kilometer dengan waktu tempuh kurang lebih 43 menit.
        
        Pelestarian Potensi Alam Pantai Pasir Koneng dikenal sebagai suatu daya tarik wisata yang kaya akan potensi alamiah dengan pantai yang berpasir putih dan ombak yang tenang. Pantai ini juga memiliki garis pantai yang panjang, pasirnya halus dan merupakan panorama alam yang sangat indah menjadi daya tarik wisata utama bagi wisatawan. Ketika wisatawan yang berkunjung ke Pantai Pasir Koneng pada sore hari, juga bisa melihat panorama alam matahari terbenam (sunset) yang indah dan di tepi pantai rindangnya pohon lontar yang menawarkan daya tarik tersendiri bagi wisatawan. Adapun aktivitasaktivitas yang bisa dilakukan oleh para wisatawan/ pengunjung di Pantai Pasir Koneng, seperti rekreasi di tepi pantai dan duduk santai menikmati pemandangan alam, mandi dan selam, makan dan minum khas daerah, fotografi dan olahraga pantai
      </p>
    </div>
    <div class="w-full lg:w-2/5 mt-8 lg:mt-0">
      <img src="/assets/img/gambar pantai koneng 2.jpg" alt="Pemandangan Pantai Koneng" class="w-full h-auto rounded-lg shadow-lg" />
    </div>
  </div>
</section>


    @include('footer')
</body>
</html>