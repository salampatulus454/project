<nav class="bg-white border-b border-gray-200">
  <div class="max-w-5xl mx-auto px-4">
    <div class="flex justify-between items-center h-20">
      <!-- Logo -->
      <a href="/" class="flex items-center space-x-2">
        <img class="h-14 w-14" src="/assets/img/LOGO.jpg" alt="Koneng Beach Logo">
        <div class="flex flex-col">
          <span class="text-lg font-semibold text-cyan-500 leading-tight">koneng</span>
          <span class="text-lg font-semibold text-cyan-500 leading-tight">beach</span>
        </div>
      </a>

      <!-- Menu Desktop -->
      <div class="hidden md:flex items-center space-x-6">
        <a href="/" class="text-[#000000] hover:text-cyan-600 font-medium">Beranda</a>
        <a href="/tentang" class="text-[#000000] hover:text-cyan-600 font-medium">Tentang</a>
        <a href="/hotel" class="text-[#000000] hover:text-cyan-600 font-medium">Hotel</a>
        <a href="/kontak" class="text-[#000000] hover:text-cyan-600 font-medium">Kontak</a>
      </div>

      <!-- Button Mobile -->
      <div class="md:hidden flex items-center">
        <button id="mobile-menu-button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100">
          <i id="hamburger-icon" class="ph ph-list text-2xl"></i>
          <i id="close-icon" class="ph ph-x text-2xl hidden"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- Menu Mobile -->
  <div class="hidden md:hidden px-4" id="mobile-menu">
    <div class="pt-2 pb-3 space-y-1">
      <a href="/" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-cyan-600">Beranda</a>
      <a href="/tentang" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-cyan-600">Tentang</a>
      <a href="/hotel" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-cyan-600">Hotel</a>
      <a href="/kontak" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-cyan-600">Kontak</a>
      <div class="border-t border-gray-200 mt-4 pt-4">
        <button class="w-full bg-gray-100 text-gray-800 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-200">Indonesia</button>
      </div>
    </div>
  </div>
</nav>

<!-- Script Toggle -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const menuButton = document.getElementById("mobile-menu-button");
    const mobileMenu = document.getElementById("mobile-menu");
    const hamburgerIcon = document.getElementById("hamburger-icon");
    const closeIcon = document.getElementById("close-icon");

    menuButton.addEventListener("click", function () {
      mobileMenu.classList.toggle("hidden");
      hamburgerIcon.classList.toggle("hidden");
      closeIcon.classList.toggle("hidden");
    });
  });
</script>
