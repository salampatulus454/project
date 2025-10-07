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

</head>
<body>
    @include('navbar')
    <section class="relative h-screen bg-cover bg-center" style="background-image: url('/assets/img/pantai%20koneng%206.jpg');">
  <div class="relative z-10 flex flex-col justify-center h-full max-w-5xl mx-auto px-4">
  </div>
</section> 
<section>
        <div class="mb-5 bg-white py-16">
            <div class="max-w-5xl mx-auto text-center">
                <h3 class="font-bold text-2xl text-[#282414] mb-8">Kontak</h3>
            </div>
            <div class="max-w-5xl m-auto shadow-xl rounded-xl p-5 pt-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <!-- Contact Information -->
                    <div class="space-y-8">
                        <!-- Phone -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <i class="ph ph-phone text-green-600 text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="text-sm text-gray-500 mb-1">Requesting A Call:</h4>
                                <p class="text-lg font-semibold text-gray-900">+6280932389245</p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <i class="ph ph-envelope text-green-600 text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="text-sm text-gray-500 mb-1">E-mail</h4>
                                <p class="text-lg font-semibold text-gray-900">pantaikoneng@gmail.com</p>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <i class="ph ph-map-pin text-green-600 text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="text-sm text-gray-500 mb-1">Location</h4>
                                <p class="text-lg font-semibold text-gray-900">Selat Malaka, Sunter Agung, Tanjung Priok, Tlk. Makmur, Kec. Medang Kampai, Jakarta Utara, Riau 14350</p>
                            </div>
                        </div>

                        <!-- Hours -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <i class="ph ph-clock text-green-600 text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="text-sm text-gray-500 mb-1">Setiap Hari</h4>
                                <p class="text-lg font-semibold text-gray-900">08.00 - 18.00 WIB</p>
                            </div>
                        </div>
                    </div>

                    <!-- Map -->
                    <div class="map-responsive">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15957.57689885141!2d101.5434537!3d1.6416269!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d10223783a0001%3A0x1434c4f9715112f4!2sPantai%20Koneng!5e0!3m2!1sid!2sid!4v1678825800000!5m2!1sid!2sid" 
                            width="100%" 
                            height="400" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Peta Pantai Koneng, Dumai"
                        ></iframe>
    
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('footer')
</body>
</html>