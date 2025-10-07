<?php
// $latest_post=[
//     [
//         'image'=> 'SATU.jpg',
//         'description'=> 'Nikmati Wisata Jelajah Susur Sungai',
//         'link'=> '#'
//     ],
//     [
//         'image'=> 'DUA.jpg',
//         'description'=> 'Jadi Destinasi Terbaik 2025, Ini Wisata Lombok yang Wajib Dikunjungi',
//         'link'=> '#'
//     ],
//     [
//         'image'=> 'TIGA.jpg',
//         'description'=> 'Keunikan Kebumen yang Perlu Kamu Tahu',
//         'link'=> '#'
//     ],
//     [
//         'image'=> 'EMPAT.jpg',
//         'description'=> 'Tempat Belanja Murah di Bali yang "Tersembunyi"',
//         'link'=> '#'
//     ]
//     ];

// $galeri_post=[
//     [
//         'image'=> 'pantai koneng 1.png',
//         'alt'=> 'Pemandangan Pantai Koneng dengan pohon kelapa'
//     ],
//     [
//         'image'=> 'pantai koneng 5.jpg',
//         'alt'=> 'Matahari terbenam di Pantai Koneng'
//     ],
//     [
//         'image'=> 'pantai koneng 6.jpg',
//         'alt'=> 'Pasir pantai dan pengunjung'
//     ]
//     ];

// $foto_post=[
//     [
//         'image'=> 'gambar pantai koneng 2.jpg',
//         'alt'=> 'Pemandangan udara Pantai Koneng'
//     ],
//     [
//         'image'=> 'pantai koneng 4.jpg',
//         'alt'=> 'Pemandangan udara semenanjung Pantai Koneng'
//     ]
//     ];
    
// $sugges_post=[
//     [
//         'image'=> '1.jpg',
//         'description'=> 'Tempat Wisata di Solo yang Kece',
//         'link'=> '#'
//     ],
//     [
//         'image'=> '3.jpg',
//         'description'=> 'Wisata di Padang yang Pas buat Liburan Long Weekend',
//         'link'=> '#'
//     ],
//     [
//         'image'=> '2.jpg',
//         'description'=> 'Spot Ngabuburit di Jogja',
//         'link'=> '#'
//     ],
//     [
//         'image'=> '4.jpg',
//         'description'=> '5 Pilihan Wisata Air Eksotis di Banjarnegara Jawa Tengah',
//         'link'=> '#'
//     ]
//     ];
?>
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
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/fill/style.css"/>
<!-- Primary Meta Tags -->
<meta name="title" content="Pantai Koneng Website" />
    <meta name="description"
        content="Pantai Koneng Dumai menjadi ikon wisata pesisir Riau dengan pemandangan indah, tiket murah, dan akses mudah melalui tol Pekanbaru–Dumai." />

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="http://pantaikoneng.blk-pariwisata.my.id" />
    <meta property="og:title" content="Pantai Koneng Website" />
    <meta property="og:description"
        content="Pantai Koneng Dumai menjadi ikon wisata pesisir Riau dengan pemandangan indah, tiket murah, dan akses mudah melalui tol Pekanbaru–Dumai." />
    <meta property="og:image" content="/assets/img/pantai koneng 1.png" />

    <!-- X (Twitter) -->
    <meta property="twitter:card" content="summary_large_image" />
    <meta property="twitter:url" content="http://pantaikoneng.blk-pariwisata.my.id" />
    <meta property="twitter:title" content="Pantai Koneng Website" />
    <meta property="twitter:description"
        content="Pantai Koneng Dumai menjadi ikon wisata pesisir Riau dengan pemandangan indah, tiket murah, dan akses mudah melalui tol Pekanbaru–Dumai." />
    <meta property="twitter:image" content="/assets/img/pantai koneng 1.png" />
</head>

<!-- Meta Tags Generated with https://metatags.io -->
<body class="overflow-x-hidden">
  @include('navbar')

<!-- HERO -->
<section class="relative h-[70vh] md:h-screen bg-cover bg-center" style="background-image: url('/assets/img/pantai%20koneng%201.png');">
  <div class="relative z-10 flex flex-col justify-center h-full max-w-5xl mx-auto px-4">
    <div class="text-xs md:text-sm text-white mb-6 md:mb-8">
      <span>Koneng Beach > </span>
      <span>Blog > </span>
      <span class="font-semibold">Destinasi > </span>
      <span class="font-semibold">Wisata Pantai Koneng Dumai</span>
    </div>
    <div class="text-white">
      <p class="text-base md:text-lg font-semibold mb-2">Destinasi</p>
      <h1 class="instrument-serif-regular text-3xl md:text-5xl font-bold leading-snug">Wisata Pantai Koneng Dumai</h1>
      <div class="flex items-center mt-4 md:mt-6 space-x-3 text-[#ffffff]">
        <i class="ph ph-user text-xl md:text-2xl"></i>
        <span class="text-sm md:text-base">Sapatu_ _ _ _</span>
      </div>
    </div>
  </div>
</section> 

<hr>

<!-- CONTENT GRID -->
<section class="max-w-5xl mx-auto py-8 px-4">
  <div class="grid grid-cols-1 md:grid-cols-12 gap-8">

    <!-- LEFT -->
    <div class="md:col-span-2 space-y-8">
      <div>
        <h3 class="font-bold text-gray-800 mb-4 text-center">SHARE ON</h3>
        <div class="grid grid-cols-2 gap-2 justify-items-center">
            <a href="#" class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-[#000000] hover:bg-gray-300">
                <i class="ph ph-facebook-logo text-xl"></i>
            </a>
            <a href="#" class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-[#000000] hover:bg-gray-300">
                <i class="ph ph-twitter-logo text-xl"></i>
            </a>
            <a href="#" class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-[#000000] hover:bg-gray-300">
                <i class="ph ph-pinterest-logo text-xl"></i>
            </a>
            <a href="#" class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-[#000000] hover:bg-gray-300">
                <i class="ph ph-envelope-simple text-xl"></i>
            </a>
        </div>
      </div>      
      <div>
        <h3 class="font-bold text-gray-800 mb-4 text-center">READ NEXT</h3>
        <div class="space-y-2 text-center">
            <img src="/assets/img/gambar lanjutan.png" alt="Bandar Bakau" class="w-20 h-20 md:w-24 md:h-24 object-cover rounded-full mx-auto shadow-md">
            <p><a href="#" class="text-[#000000] hover:underline text-sm">Bandar Bakau Dumai: Daya Tarik, Aktifitas, Jam Buka, dan Rute</a></p>
        </div>
      </div>
    </div>

    <!-- CENTER -->
    <div class="md:col-span-7 prose lg:prose-lg max-w-none">
        <p>Pantai Koneng Dumai terletak di Kelurahan Teluk Makmur, Kecamatan Medang Kampai, Kota Dumai, 
          Provinsi Riau. Pantai Koneng Dumai atau Pantai Koneng menawarkan pemandangan indah di kawasan 
          pesisir timur. Wisata pantai ini merupakan salah satu ikon khas Kota Dumai.</p>
        <p>Kawasan wisata Pantai Koneng Dumai menjadi salah satu tempat wisata favorit untuk rekreasi 
          masyarakat luar kota. Terlebih setelah adanya Tol Pekanbaru–Dumai atau disebut Permai, banyak 
          wisatawan luar kota yang memanfaatkan liburan di Pantai Koneng. Pantai Koneng yang berada di 
          pesisir timur ini, memiliki hamparan pasir dan laut khas Pulau Sumatera, sehingga bisa menjadi pilihan 
          wisata pesisir pantai dan deretan pohon kelapa. Pengunjung dapat berfoto di tepian yang 
          berhadapan dengan negara seberang di Dumai, dengan tarif terjangkau.</p>
        <p>Terdapat sejumlah pondok atau tempat singgah yang dapat digunakan untuk bersantai sambil 
          menikmati pemandangan pantai dan semilir angin pantai untuk menghasilkan aktivitas piknik 
          bersama keluarga. Pengunjung juga dapat merasakan unik spotted di hamparan laut Kota Dumai, 
          dengan tarif terjangkau.</p>
        <h3 class="font-bold mt-6">Harga Tiket Pantai Koneng Dumai</h3>
        <p>Pengunjung yang ingin menikmati Pantai Koneng akan dikenakan tiket masuk sebesar Rp 30.000 untuk satu rombongan kendaraan roda empat dan Rp 10.000 untuk sepeda motor.</p>
        
        <h3 class="font-bold mt-6">Rute Pantai Koneng Dumai</h3>
        <p>Jarak tempuh Pantai Koneng dari pusat kota Dumai sekitar 20 kilometer dengan waktu tempuh kurang lebih 40 menit. Perjalanan melalui Jalan Raya Simpang Bumi Ayu, Jalan Sudirman, Jalan Ahmad Yani, Jalan Bukit Datuk, Jalan Sekarno Hatta, Jalan Arifin Ahmad, Jalan Yong Mamod, dan Pantai Koneng.</p>
    </div>

    <!-- RIGHT -->
    <div class="md:col-span-3 space-y-6">
        <h3 class="font-bold text-gray-800 pb-2">LATEST POST</h3>
        <div class="space-y-4">
            <?php for($i=0;$i<count($latest_Posts);$i++){ ?>
            <div class="flex flex-col md:flex-row items-start md:items-center gap-2 md:space-x-4">
                <img src="/assets/img/<?php echo $latest_Posts[$i]['image']; ?>" alt="Susur Sungai" class="w-full md:w-24 h-24 md:h-16 object-cover">
                <a href="#" class="font-semibold text-gray-800 hover:underline text-sm md:text-base">Nikmati Wisata Jelajah Susur Sungai</a>
            </div>
            <?php } ?>
        </div>
        <p class="text-center text-[#000000]">- Advertisement -</p>
    </div>
  </div>
</section>

<!-- GALLERY -->
<section class="max-w-5xl mx-auto py-8">
  <div class="text-3xl instrument-serif-regular text-[#000000] font-bold mb-6">
    <h3 id="h3">Foto Pantai Koneng</h3>
  </div>

  <div class="flex flex-col gap-4">
    
    <!-- Baris Pertama -->
    <div class="flex flex-wrap md:flex-nowrap gap-4">
      <?php
        for($i = 0; $i < count($galeri_Posts); $i += 1) {
      ?>
        <img src="/assets/img/<?php echo $galeri_Posts[$i]['image']; ?>" 
             class="w-full md:w-1/3 h-64 object-cover rounded-lg shadow-lg" 
             alt="Pemandangan Pantai Koneng dengan pohon kelapa">
      <?php
        }
      ?>
    </div>
    
    <!-- Baris Kedua -->
    <div class="flex flex-wrap md:flex-nowrap gap-4">
      <?php
        for($i = 0; $i < count($foto_Posts); $i += 1) {
      ?>
        <img src="/assets/img/<?php echo $foto_Posts[$i]['image'];?>" 
             class="w-full h-64 object-cover rounded-lg shadow-lg" 
             alt="Pemandangan udara Pantai Koneng">
      <?php
        }
      ?>
    </div>
  </div>
</section>

<!-- SHARE + PREV/NEXT + COMMENTS -->
<section class="max-w-5xl mx-auto py-8 px-4">
  <!-- TAGS + SHARE -->
  <div class="space-y-4 mb-8">
      <div class="flex flex-wrap items-center gap-2">
          <i class="ph ph-tag"></i>
          <span class="font-bold">TAGS:</span>
          <span class="font-bold text-lg">#PARIWISATA</span>
      </div>
      <div class="flex flex-wrap gap-2 items-center">
          <i class="ph ph-share-network"></i>
          <span class="text-[#000000]">Share on</span>
          <a href="#" class="bg-gray-200 text-[#000000] px-3 py-2 rounded-md flex items-center gap-2 hover:bg-gray-300">
              <i class="ph ph-facebook-logo"></i><span>Facebook</span>
          </a>
          <a href="#" class="bg-gray-200 text-[#000000] px-3 py-2 rounded-md flex items-center gap-2 hover:bg-gray-300">
              <i class="ph ph-twitter-logo"></i><span>Twitter</span>
          </a>
      </div>
  </div>

  <!-- PREV/NEXT -->
  <div class="flex flex-col md:flex-row justify-between items-start gap-6 mb-12">
      <div class="flex-1 text-left">
          <span class="text-[#000000]">&lt; Previous Article</span>
          <div class="flex items-center space-x-4 mt-2">
              <img src="/assets/img/enam.jpg" class="w-16 h-16 md:w-20 md:h-20 object-cover rounded-full">
              <a href="#" class="font-semibold text-base md:text-lg hover:underline">Memasuki Bangunan Ndakem Joyokusuman</a>
          </div>
      </div>
      <div class="flex-1 text-right">
          <span class="text-[#000000]">Next Article ></span>
          <div class="flex items-center justify-end space-x-4 mt-2">
              <a href="#" class="font-semibold text-base md:text-lg hover:underline">DPRD DKI fraksi PSI Minta Anies Uji Coba Buka Kepulauan Seribu</a>
              <img src="/assets/img/lima.jpg" class="w-16 h-16 md:w-20 md:h-20 object-cover rounded-full">
          </div>
      </div>
  </div>
</section>

@include('footer')
<a href="https://api.whatsapp.com/send?phone=6281310673505&text=Halo, saya ingin bertanya mengenai wisata Pantai Koneng Dumai" 
   target="_blank" aria-label="Chat via WhatsApp"
   class="fixed bottom-5 right-5 w-14 h-14 bg-green-500 rounded-full flex items-center justify-center shadow-lg hover:bg-green-600 transition duration-300 z-50">
   <i class="ph ph-whatsapp-logo text-white text-3xl"></i>
</a>
</body>
</html>
