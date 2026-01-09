<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BusTraveller - Landing Page</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Custom Font -->
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            position: relative;
            padding-bottom: 100px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        html {
            scroll-behavior: smooth;
        }

        /* Fixed responsive navbar */
        .navbar-blur {
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            background: rgba(238, 238, 238, 0.95);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .content-wrapper {
            flex: 1;
        }

        footer {
            position: absolute;
            bottom: 0;
            width: 100%;
        }

        /* Mobile menu improvements */
        .mobile-menu-item {
            padding: 12px 16px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .mobile-menu-item:hover {
            background: rgba(0, 27, 183, 0.1);
            transform: translateX(4px);
        }

        /* Armada swiper responsive fixes */
        .armada-swiper {
            padding-bottom: 40px;
        }

        .armada-swiper img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 1rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            transition: transform 0.5s ease-in-out;
        }

        @media (min-width: 768px) {
            .armada-swiper img {
                height: 400px;
            }
        }

        @media (min-width: 1024px) {
            .armada-swiper img {
                height: 500px;
            }
        }

        .armada-swiper img:hover {
            transform: scale(1.03);
        }

        /* Efek hover untuk card - improved */
        .destinasi-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .destinasi-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        /* Efek zoom pada gambar */
        .destinasi-img {
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .destinasi-card:hover .destinasi-img {
            transform: scale(1.1);
        }

        /* Animasi modal - improved */
        .modal-hidden {
            opacity: 0;
            visibility: hidden;
            transform: translateY(30px) scale(0.95);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }

        .modal-show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: auto;
        }

        /* Modal backdrop blur */
        .modal-backdrop {
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        /* Service cards hover - modern glassmorphism */
        .service-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .service-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px -8px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.9);
        }

        /* Floating button improvements */
        #pesanSekarangBtn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(139, 69, 19, 0.3);
        }

        #pesanSekarangBtn:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 12px 35px rgba(139, 69, 19, 0.4);
        }

        /* Mode ikon saja */
        .icon-only {
            width: 60px;
            height: 60px;
            padding: 0 !important;
            border-radius: 50%;
        }

        /* Responsive hero section fixes */
        .hero-section {
            min-height: 100vh;
            padding-top: 80px;
        }

        @media (max-width: 768px) {
            .hero-section {
                padding-top: 100px;
            }
        }

        /* Typewriter cursor */
        .typewriter-cursor {
            animation: blink 1s infinite;
        }

        @keyframes blink {

            0%,
            50% {
                opacity: 1;
            }

            51%,
            100% {
                opacity: 0;
            }
        }

        /* Responsive testimonial improvements */
        .testimonial-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.02);
        }

        /* Swiper pagination custom */
        .swiper-pagination-bullet {
            background: rgba(255, 255, 255, 0.5);
            opacity: 1;
            transition: all 0.3s ease;
        }

        .swiper-pagination-bullet-active {
            background: white;
            transform: scale(1.2);
        }

        /* Animasi slide-in dari kanan bawah saat pertama kali muncul */
        @keyframes slideInBottomRight {
            0% {
                transform: translate(100%, 100%);
                opacity: 0;
            }

            100% {
                transform: translate(0, 0);
                opacity: 1;
            }
        }

        /* Responsive fixes for mobile */
        @media (max-width: 640px) {
            .hero-title {
                font-size: 2.5rem;
                line-height: 1.1;
            }

            .service-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .modal-content {
                margin: 1rem;
                max-width: calc(100vw - 2rem);
                max-height: 85vh;
                overflow-y: auto;
            }

            .destinasi-layout {
                flex-direction: column;
            }

            .stats-grid {
                gap: 1rem;
            }
        }

        /* Tablet responsive fixes */
        @media (min-width: 641px) and (max-width: 1024px) {
            .service-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }

            .hero-title {
                font-size: 3.5rem;
            }
        }

        /* Desktop improvements */
        @media (min-width: 1025px) {
            .service-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 2rem;
            }

            .hero-title {
                font-size: 4rem;
            }
        }

        /* Enhanced button styles */
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        /* Scroll indicator enhancement */
        .scroll-indicator {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0) translateX(-50%);
            }

            40% {
                transform: translateY(-10px) translateX(-50%);
            }

            60% {
                transform: translateY(-5px) translateX(-50%);
            }
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'fade-in-up': 'fadeInUp 1s ease-out',
                        'fade-in-left': 'fadeInLeft 1s ease-out 0.3s both',
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(30px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            }
                        },
                        fadeInLeft: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateX(30px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateX(0)'
                            }
                        },
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-10px)'
                            }
                        }
                    }
                }
            }
        }
    </script>

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

</head>

<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <header class="fixed top-0 w-full z-50">
        <div
            class="navbar-blur bg-white/70 backdrop-blur-md shadow-lg border-b border-white/30 py-3 sm:py-4 px-4 sm:px-6">
            <div class="max-w-7xl mx-auto flex justify-between items-center">

                <!-- Brand -->
                <a href="#top" class="block">
                    <h1
                        class="text-xl sm:text-2xl font-bold flex items-center gap-2 cursor-pointer hover:scale-105 transition-transform duration-300">
                        <i class="fas fa-bus-alt text-[#FFD93D]"></i>
                        <span class="bg-gradient-to-r from-[#001BB7] to-[#456882] bg-clip-text text-transparent">
                            BusTraveller
                        </span>
                    </h1>
                </a>


                <!-- Desktop Menu -->
                <nav class="hidden md:flex space-x-4 lg:space-x-6">
                    <a href="#layanan"
                        class="relative text-[#456882] font-medium text-sm lg:text-base px-3 py-2 transition group">
                        Layanan
                        <span
                            class="absolute bottom-0 left-0 w-0 h-[2px] bg-[#001BB7] transition-all group-hover:w-full"></span>
                    </a>
                    <a href="#tentang"
                        class="relative text-[#456882] font-medium text-sm lg:text-base px-3 py-2 transition group">
                        Tentang
                        <span
                            class="absolute bottom-0 left-0 w-0 h-[2px] bg-[#001BB7] transition-all group-hover:w-full"></span>
                    </a>
                    <a href="#destinasi"
                        class="relative text-[#456882] font-medium text-sm lg:text-base px-3 py-2 transition group">
                        Destinasi
                        <span
                            class="absolute bottom-0 left-0 w-0 h-[2px] bg-[#001BB7] transition-all group-hover:w-full"></span>
                    </a>
                    <a href="#testimoni"
                        class="relative text-[#456882] font-medium text-sm lg:text-base px-3 py-2 transition group">
                        Testimoni
                        <span
                            class="absolute bottom-0 left-0 w-0 h-[2px] bg-[#001BB7] transition-all group-hover:w-full"></span>
                    </a>
                    <a href="#armada"
                        class="relative text-[#456882] font-medium text-sm lg:text-base px-3 py-2 transition group">
                        Armada
                        <span
                            class="absolute bottom-0 left-0 w-0 h-[2px] bg-[#001BB7] transition-all group-hover:w-full"></span>
                    </a>
                </nav>

                <!-- Mobile Toggle -->
                <button id="menu-toggle" class="md:hidden text-[#456882] focus:outline-none p-2">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden mt-2 px-4 hidden animate-fadeIn">
            <div class="bg-white/90 backdrop-blur-md rounded-xl p-4 shadow-xl border border-white/30 space-y-3">
                <a href="#layanan" class="block text-[#456882] hover:text-[#001BB7] transition font-medium">Layanan</a>
                <a href="#tentang"
                    class="mobile-menu-item block text-[#456882] hover:text-[#001BB7] transition font-medium">Tentang</a>
                <a href="#destinasi"
                    class="block text-[#456882] hover:text-[#001BB7] transition font-medium">Destinasi</a>
                <a href="#testimoni"
                    class="block text-[#456882] hover:text-[#001BB7] transition font-medium">Testimoni</a>
                <a href="#armada" class="block text-[#456882] hover:text-[#001BB7] transition font-medium">Armada</a>
            </div>
        </div>
    </header>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.3s ease-out;
        }
    </style>


    <script>
        document.getElementById('menu-toggle').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            const mobileMenu = document.getElementById('mobile-menu');
            const menuToggle = document.getElementById('menu-toggle');

            if (!mobileMenu.contains(e.target) && !menuToggle.contains(e.target)) {
                mobileMenu.classList.add('hidden');
            }
        });

        // Close mobile menu when clicking on links
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('mobile-menu').classList.add('hidden');
            });
        });
    </script>

    <!-- Hero Section -->
    <section class="relative min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-100 overflow-hidden">

        <!-- Background Patterns -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600 rounded-full filter blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-purple-600 rounded-full filter blur-3xl"></div>
        </div>

        <!-- Main Content Grid -->
        <div
            class="relative h-screen grid grid-cols-1 lg:grid-cols-2 items-center max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Content Section -->
            <div class="order-2 lg:order-1 space-y-8 text-center lg:text-left animate-fade-in-up">

                <!-- Main Heading -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-black text-gray-900 leading-tight">
                    Sewa Kendaraan
                    <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600">
                        Mudah & Terpercaya
                    </span>
                </h1>

                <!-- Typewriter Effect -->
                <div
                    class="text-xl sm:text-2xl lg:text-3xl text-gray-600 font-semibold h-16 flex items-center justify-center lg:justify-start">
                    <span id="typewriter-text" class="text-indigo-700"></span>
                    <span class="w-0.5 h-8 bg-indigo-700 animate-pulse ml-1"></span>
                </div>

                <!-- Description -->
                <p class="text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Layanan profesional, nyaman, dan aman untuk kebutuhan perjalanan Anda.
                    Nikmati pengalaman berkendara terbaik dengan armada terawat dan pelayanan 24/7.
                </p>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8 animate-fade-in-left">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-indigo-600">500+</div>
                        <div class="text-sm text-gray-600">Kendaraan</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-indigo-600">1,3K+</div>
                        <div class="text-sm text-gray-600">Pelanggan</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-indigo-600">24/7</div>
                        <div class="text-sm text-gray-600">Support</div>
                    </div>
                </div>
            </div>

            <!-- Image Section -->
            <div class="order-1 lg:order-2 relative flex justify-center lg:justify-end items-center">

                <!-- Main Car Image -->
                <div class="relative animate-float">
                    <img src="{{ asset('foto/mobil.png') }}" alt="Bus Wisata"
                        class="w-full max-w-lg lg:max-w-xl xl:max-w-2xl h-auto object-contain transform hover:scale-110 transition-transform duration-700 ease-out filter drop-shadow-2xl">

                    <!-- Floating Elements -->
                    <div
                        class="absolute -top-6 -left-6 w-20 h-20 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full opacity-20 animate-ping">
                    </div>
                    <div
                        class="absolute -bottom-4 -right-4 w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-600 rounded-full opacity-20 animate-pulse">
                    </div>

                    <!-- Background Glow -->
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-blue-400/20 to-purple-400/20 rounded-full filter blur-3xl scale-150 -z-10">
                    </div>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2">
                <div class="flex flex-col items-center space-y-2 animate-bounce">
                    <span class="text-sm text-gray-500">Scroll untuk lanjut</span>
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </div>
            </div>


            <!-- Tombol Pesan Sekarang -->
            <a id="pesanSekarangBtn" href="{{ url('/form-peminjaman') }}"
                class="fixed bottom-4 right-4 md:bottom-6 md:right-6 z-50 
           bg-gradient-to-r from-pink-500 via-purple-500 to-indigo-500 
           text-white rounded-full shadow-lg hover:shadow-2xl 
           opacity-80 hover:opacity-100 gap-2 px-6 py-4 text-lg"
                style="animation: slideInBottomRight 0.8s ease-out;">
                <i class="fas fa-calendar-check text-xl"></i>
                <span id="btnText">Pesan Sekarang</span>
            </a>

            <script>
                let scrollTimeout;
                const btn = document.getElementById("pesanSekarangBtn");
                const btnText = document.getElementById("btnText");

                // Saat scroll
                window.addEventListener("scroll", () => {
                    btn.classList.add("icon-only");
                    btnText.style.display = "none";

                    clearTimeout(scrollTimeout);
                    scrollTimeout = setTimeout(() => {
                        btn.classList.remove("icon-only");
                        btnText.style.display = "inline";
                    }, 300); // 300ms setelah berhenti scroll
                });
            </script>
        </div>
    </section>




    <!-- Layanan -->
    <section id="layanan"
        class="relative py-20 bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-100 overflow-hidden">

        <!-- Background Patterns -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-1/4 w-80 h-80 bg-blue-600 rounded-full filter blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-72 h-72 bg-purple-600 rounded-full filter blur-3xl"></div>
        </div>

        <!-- Title -->
        <h3 class="text-3xl sm:text-4xl font-extrabold text-transparent bg-clip-text 
           bg-gradient-to-r from-blue-500 to-purple-500 text-center mb-6"
            data-aos="fade-up">
            Layanan Kami
        </h3>
        <div class="w-20 h-1 bg-gradient-to-r from-blue-500 to-purple-500 mx-auto mb-14 rounded-full"></div>


        <!-- Grid -->
        <div class="relative grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 max-w-6xl mx-auto px-6"
            data-aos="fade-up">

            <!-- Card -->
            <div
                class="bg-white/70 backdrop-blur-md shadow-xl rounded-2xl p-8 text-center hover:scale-105 hover:shadow-2xl transition duration-500">
                <div
                    class="w-16 h-16 mx-auto mb-6 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center shadow-md">
                    <i class="fas fa-route text-white text-2xl"></i>
                </div>
                <h4 class="text-xl font-semibold mb-3 text-gray-800">Rute Fleksibel</h4>
                <p class="text-gray-600">Tentukan sendiri rute perjalanan Anda dengan mudah.</p>
            </div>

            <!-- Card -->
            <div
                class="bg-white/70 backdrop-blur-md shadow-xl rounded-2xl p-8 text-center hover:scale-105 hover:shadow-2xl transition duration-500">
                <div
                    class="w-16 h-16 mx-auto mb-6 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center shadow-md">
                    <i class="fas fa-users text-white text-2xl"></i>
                </div>
                <h4 class="text-xl font-semibold mb-3 text-gray-800">Kapasitas Beragam</h4>
                <p class="text-gray-600">Bus tersedia dari ukuran kecil hingga besar sesuai kebutuhan.</p>
            </div>

            <!-- Card -->
            <div
                class="bg-white/70 backdrop-blur-md shadow-xl rounded-2xl p-8 text-center hover:scale-105 hover:shadow-2xl transition duration-500">
                <div
                    class="w-16 h-16 mx-auto mb-6 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center shadow-md">
                    <i class="fas fa-couch text-white text-2xl"></i>
                </div>
                <h4 class="text-xl font-semibold mb-3 text-gray-800">Fasilitas Lengkap</h4>
                <p class="text-gray-600">Bus dengan fasilitas terbaik agar nyaman sepanjang perjalanan.</p>
            </div>

            <!-- Card -->
            <div
                class="bg-white/70 backdrop-blur-md shadow-xl rounded-2xl p-8 text-center hover:scale-105 hover:shadow-2xl transition duration-500">
                <div
                    class="w-16 h-16 mx-auto mb-6 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center shadow-md">
                    <i class="fas fa-shield-alt text-white text-2xl"></i>
                </div>
                <h4 class="text-xl font-semibold mb-3 text-gray-800">Aman & Terpercaya</h4>
                <p class="text-gray-600">Armada terverifikasi dan selalu terawat dengan baik.</p>
            </div>

            <!-- Card -->
            <div
                class="bg-white/70 backdrop-blur-md shadow-xl rounded-2xl p-8 text-center hover:scale-105 hover:shadow-2xl transition duration-500">
                <div
                    class="w-16 h-16 mx-auto mb-6 rounded-full bg-gradient-to-r from-yellow-500 to-orange-500 flex items-center justify-center shadow-md">
                    <i class="fas fa-star text-white text-2xl"></i>
                </div>
                <h4 class="text-xl font-semibold mb-3 text-gray-800">Berkualitas</h4>
                <p class="text-gray-600">Pelayanan terbaik untuk pengalaman perjalanan yang tak terlupakan.</p>
            </div>

            <!-- Card -->
            <div
                class="bg-white/70 backdrop-blur-md shadow-xl rounded-2xl p-8 text-center hover:scale-105 hover:shadow-2xl transition duration-500">
                <div
                    class="w-16 h-16 mx-auto mb-6 rounded-full bg-gradient-to-r from-pink-500 to-red-500 flex items-center justify-center shadow-md">
                    <i class="fas fa-headset text-white text-2xl"></i>
                </div>
                <h4 class="text-xl font-semibold mb-3 text-gray-800">Layanan 24/7</h4>
                <p class="text-gray-600">Kami siap membantu kapan saja melalui WhatsApp.</p>
            </div>

        </div>
    </section>

    <!-- Tentang Kami -->
    <section id="tentang"
        class="bg-gradient-to-b from-white to-blue-50 min-h-screen flex items-center px-6 md:px-20 lg:px-32 py-12 md:py-0">

        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">

            <!-- Teks -->
            <div data-aos="fade-right" class="space-y-6">
                <!-- Judul -->
                <h2
                    class="text-3xl md:text-5xl font-extrabold text-transparent bg-clip-text 
                       bg-gradient-to-r from-blue-500 to-purple-500 leading-tight text-center md:text-left">
                    Tentang Kami
                </h2>
                <div
                    class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 
                        mx-auto md:mx-0 rounded-full">
                </div>

                <!-- Deskripsi -->
                <p class="text-gray-700 leading-relaxed text-lg">
                    <span class="font-semibold text-[#ED3500]">BusTraveller</span> adalah penyedia layanan transportasi
                    yang berfokus pada kenyamanan, keamanan, dan pengalaman terbaik pelanggan.
                    Kami hadir dengan armada modern, fasilitas lengkap, serta pelayanan ramah
                    untuk menemani perjalanan wisata, bisnis, maupun perjalanan keluarga Anda.
                </p>

                <!-- List -->
                <ul class="space-y-3 text-gray-700 text-base">
                    <li class="flex items-center gap-3">
                        <i class="fas fa-check-circle text-green-500 text-lg"></i>
                        Armada bus terbaru dan terawat
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-check-circle text-green-500 text-lg"></i>
                        Layanan profesional & ramah
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-check-circle text-green-500 text-lg"></i>
                        Harga kompetitif & transparan
                    </li>
                </ul>

                <!-- Tombol -->
                <a href="#armada"
                    class="inline-block px-8 py-3 bg-[#001BB7] text-white font-semibold rounded-lg 
                      shadow-md hover:bg-[#ED3500] transition duration-300">
                    Lihat Armada Kami
                </a>
            </div>

            <!-- (Tambahkan Gambar di sini kalau ada, biar grid balance) -->
            <div data-aos="fade-left" class="flex justify-center">
                <img src="{{ asset('foto/mobil.png') }}" alt="Tentang Kami"
                    class="rounded-xl shadow-lg max-w-sm md:max-w-full">
            </div>

        </div>
    </section>

    <!-- Destinasi -->
    <section id="destinasi" class="py-16 sm:py-20 bg-gradient-to-br from-blue-50 via-white to-purple-50"
        data-aos="fade-up">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-transparent bg-clip-text 
               bg-gradient-to-r from-blue-500 to-purple-500 text-center"
                data-aos="fade-up">
                Destinasi Populer
            </h2>
            <div class="w-20 h-1 bg-gradient-to-r from-blue-500 to-purple-500 mx-auto mt-2 rounded-full"></div>
            <br>
            <br>
            <!-- Jawa Tengah -->
            <div class="destinasi-layout destinasi-card bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 flex flex-col md:flex-row mb-6 sm:mb-8 overflow-hidden"
                data-aos="zoom-in">
                <img src="https://images.unsplash.com/photo-1539650116574-75c0c6d73f6e?w=800&h=600&fit=crop&crop=center"
                    class="destinasi-img w-full md:w-1/2 h-60 sm:h-64 md:h-80 object-cover transform group-hover:scale-105 transition-transform duration-700"
                    alt="Jawa Tengah">
                <div
                    class="p-4 sm:p-6 md:w-1/2 flex flex-col justify-between text-left bg-gradient-to-br from-white to-blue-50">
                    <div>
                        <h3 class="font-semibold text-lg sm:text-xl text-gray-800">Jawa Tengah</h3>
                        <p class="text-sm sm:text-base text-gray-600 mt-2 leading-relaxed">
                            Jawa Tengah memiliki banyak destinasi wisata terkenal seperti Candi Borobudur, Candi
                            Prambanan, dan Dieng Plateau. Kaya akan budaya, sejarah, dan keindahan alam.
                        </p>
                    </div>
                    <button onclick="openModal('modalJawaTengah')"
                        class="mt-4 inline-block bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-lg hover:opacity-90 transition text-sm sm:text-base font-medium shadow-md">
                        Lihat Selengkapnya
                    </button>
                </div>
            </div>

            <!-- Jawa Timur -->
            <div class="destinasi-layout destinasi-card bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 flex flex-col md:flex-row mb-6 sm:mb-8 overflow-hidden"
                data-aos="zoom-in">
                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop&crop=center"
                    class="destinasi-img w-full md:w-1/2 h-60 sm:h-64 md:h-80 object-cover transform group-hover:scale-105 transition-transform duration-700"
                    alt="Jawa Timur">
                <div
                    class="p-4 sm:p-6 md:w-1/2 flex flex-col justify-between text-left bg-gradient-to-br from-white to-purple-50">
                    <div>
                        <h3 class="font-semibold text-lg sm:text-xl text-gray-800">Jawa Timur</h3>
                        <p class="text-sm sm:text-base text-gray-600 mt-2 leading-relaxed">
                            Jawa Timur terkenal dengan keindahan sunrise di Gunung Bromo dan wisata alam yang memukau.
                        </p>
                    </div>
                    <button onclick="openModal('modalJawaTimur')"
                        class="mt-4 inline-block bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-lg hover:opacity-90 transition text-sm sm:text-base font-medium shadow-md">
                        Lihat Selengkapnya
                    </button>
                </div>
            </div>

            <!-- Jawa Barat -->
            <div class="destinasi-layout destinasi-card bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 flex flex-col md:flex-row mb-6 sm:mb-8 overflow-hidden"
                data-aos="zoom-in">
                <img src="https://images.unsplash.com/photo-1571919743851-c8c95b41e030?w=800&h=600&fit=crop&crop=center"
                    class="destinasi-img w-full md:w-1/2 h-60 sm:h-64 md:h-80 object-cover transform group-hover:scale-105 transition-transform duration-700"
                    alt="Jawa Barat">
                <div
                    class="p-4 sm:p-6 md:w-1/2 flex flex-col justify-between text-left bg-gradient-to-br from-white to-blue-50">
                    <div>
                        <h3 class="font-semibold text-lg sm:text-xl text-gray-800">Jawa Barat</h3>
                        <p class="text-sm sm:text-base text-gray-600 mt-2 leading-relaxed">
                            Jawa Barat menawarkan wisata alam, pegunungan, dan budaya Sunda yang memikat.
                        </p>
                    </div>
                    <button onclick="openModal('modalJawaBarat')"
                        class="mt-4 inline-block bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-lg hover:opacity-90 transition text-sm sm:text-base font-medium shadow-md">
                        Lihat Selengkapnya
                    </button>
                </div>
            </div>

            <!-- DKI Jakarta -->
            <div class="destinasi-layout destinasi-card bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 flex flex-col md:flex-row mb-6 sm:mb-8 overflow-hidden"
                data-aos="zoom-in">
                <img src="https://images.unsplash.com/photo-1555212697-194d092e3b8f?w=800&h=600&fit=crop&crop=center"
                    class="destinasi-img w-full md:w-1/2 h-60 sm:h-64 md:h-80 object-cover transform group-hover:scale-105 transition-transform duration-700"
                    alt="DKI Jakarta">
                <div
                    class="p-4 sm:p-6 md:w-1/2 flex flex-col justify-between text-left bg-gradient-to-br from-white to-purple-50">
                    <div>
                        <h3 class="font-semibold text-lg sm:text-xl text-gray-800">DKI Jakarta</h3>
                        <p class="text-sm sm:text-base text-gray-600 mt-2 leading-relaxed">
                            Pusat pemerintahan, bisnis, dan destinasi modern di Indonesia.
                        </p>
                    </div>
                    <button onclick="openModal('modalDKIJakarta')"
                        class="mt-4 inline-block bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-lg hover:opacity-90 transition text-sm sm:text-base font-medium shadow-md">
                        Lihat Selengkapnya
                    </button>
                </div>
            </div>

            <!-- DIY Yogyakarta -->
            <div class="destinasi-layout destinasi-card bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 flex flex-col md:flex-row overflow-hidden"
                data-aos="zoom-in">
                <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop&crop=center"
                    class="destinasi-img w-full md:w-1/2 h-60 sm:h-64 md:h-80 object-cover transform group-hover:scale-105 transition-transform duration-700"
                    alt="DIY Yogyakarta">
                <div
                    class="p-4 sm:p-6 md:w-1/2 flex flex-col justify-between text-left bg-gradient-to-br from-white to-blue-50">
                    <div>
                        <h3 class="font-semibold text-lg sm:text-xl text-gray-800">DIY Yogyakarta</h3>
                        <p class="text-sm sm:text-base text-gray-600 mt-2 leading-relaxed">
                            Kota budaya, seni, dan pendidikan yang kental dengan tradisi Jawa.
                        </p>
                    </div>
                    <button onclick="openModal('modalDIYJogja')"
                        class="mt-4 inline-block bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-lg hover:opacity-90 transition text-sm sm:text-base font-medium shadow-md">
                        Lihat Selengkapnya
                    </button>
                </div>
            </div>
        </div>
    </section>


    <!-- Modal Jawa Tengah -->
    <div id="modalJawaTengah"
        class="modal-backdrop fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-4 modal-hidden">
        <div
            class="modal-content bg-gradient-to-br from-blue-50 via-white to-blue-100 rounded-2xl shadow-2xl max-w-4xl w-full overflow-y-auto max-h-[90vh] relative border border-blue-200">
            <button onclick="closeModal('modalJawaTengah')"
                class="absolute top-4 right-4 sm:top-6 sm:right-6 bg-white rounded-full p-2 shadow-lg text-gray-600 hover:text-red-500 hover:scale-110 transition z-50">
                ✕
            </button>
            <img src="https://images.unsplash.com/photo-1539650116574-75c0c6d73f6e?w=800&h=600&fit=crop&crop=center"
                class="w-full h-48 sm:h-64 lg:h-72 object-cover rounded-t-2xl">
            <div class="p-4 sm:p-6">
                <h3 class="text-2xl sm:text-3xl font-bold mb-4 text-blue-700">Jawa Tengah</h3>
                <p class="text-gray-700 mb-4 text-sm sm:text-base">Jawa Tengah kaya akan sejarah, budaya, dan keindahan
                    alam.</p>
                <h4 class="text-lg sm:text-xl font-semibold mb-3 text-blue-600">10 Destinasi Populer:</h4>
                <ul class="list-disc list-inside space-y-1 sm:space-y-2 text-sm sm:text-base text-gray-700">
                    <li>Candi Borobudur</li>
                    <li>Candi Prambanan</li>
                    <li>Dieng Plateau</li>
                    <li>Kota Lama Semarang</li>
                    <li>Lawang Sewu</li>
                    <li>Kampung Batik Laweyan</li>
                    <li>Pantai Karimunjawa</li>
                    <li>Gunung Merbabu</li>
                    <li>Umbul Ponggok</li>
                    <li>Goa Jatijajar</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Modal Jawa Timur -->
    <div id="modalJawaTimur"
        class="modal-backdrop fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-4 modal-hidden">
        <div
            class="modal-content bg-gradient-to-br from-orange-50 via-white to-yellow-100 rounded-2xl shadow-2xl max-w-4xl w-full overflow-y-auto max-h-[90vh] relative border border-orange-200">
            <button onclick="closeModal('modalJawaTimur')"
                class="absolute top-4 right-4 sm:top-6 sm:right-6 bg-white rounded-full p-2 shadow-lg text-gray-600 hover:text-red-500 hover:scale-110 transition z-50">
                ✕
            </button>
            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop&crop=center"
                class="w-full h-48 sm:h-64 lg:h-72 object-cover rounded-t-2xl">
            <div class="p-4 sm:p-6">
                <h3 class="text-2xl sm:text-3xl font-bold mb-4 text-orange-700">Jawa Timur</h3>
                <p class="text-gray-700 mb-4 text-sm sm:text-base">Jawa Timur terkenal dengan gunung berapi, pantai,
                    dan kekayaan budayanya.</p>
                <h4 class="text-lg sm:text-xl font-semibold mb-3 text-orange-600">10 Destinasi Populer:</h4>
                <ul class="list-disc list-inside space-y-1 sm:space-y-2 text-sm sm:text-base text-gray-700">
                    <li>Gunung Bromo</li>
                    <li>Kawah Ijen</li>
                    <li>Air Terjun Tumpak Sewu</li>
                    <li>Pantai Balekambang</li>
                    <li>Pantai Papuma</li>
                    <li>Pulau Sempu</li>
                    <li>Museum Angkut</li>
                    <li>Gunung Semeru</li>
                    <li>Wisata Bahari Lamongan</li>
                    <li>Alun-alun Malang</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Modal Jawa Barat -->
    <div id="modalJawaBarat"
        class="modal-backdrop fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-4 modal-hidden">
        <div
            class="modal-content bg-gradient-to-br from-green-50 via-white to-green-100 rounded-2xl shadow-2xl max-w-4xl w-full overflow-y-auto max-h-[90vh] relative border border-green-200">
            <button onclick="closeModal('modalJawaBarat')"
                class="absolute top-4 right-4 sm:top-6 sm:right-6 bg-white rounded-full p-2 shadow-lg text-gray-600 hover:text-red-500 hover:scale-110 transition z-50">
                ✕
            </button>
            <img src="https://images.unsplash.com/photo-1571919743851-c8c95b41e030?w=800&h=600&fit=crop&crop=center"
                class="w-full h-48 sm:h-64 lg:h-72 object-cover rounded-t-2xl">
            <div class="p-4 sm:p-6">
                <h3 class="text-2xl sm:text-3xl font-bold mb-4 text-green-700">Jawa Barat</h3>
                <p class="text-gray-700 mb-4 text-sm sm:text-base">Jawa Barat terkenal dengan alam pegunungan, danau,
                    dan budaya Sunda.</p>
                <h4 class="text-lg sm:text-xl font-semibold mb-3 text-green-600">10 Destinasi Populer:</h4>
                <ul class="list-disc list-inside space-y-1 sm:space-y-2 text-sm sm:text-base text-gray-700">
                    <li>Kawah Putih</li>
                    <li>Tangkuban Perahu</li>
                    <li>Situ Patenggang</li>
                    <li>Pantai Pangandaran</li>
                    <li>Curug Cimahi</li>
                    <li>Gunung Papandayan</li>
                    <li>Situ Cileunca</li>
                    <li>Tebing Keraton</li>
                    <li>Kampung Naga</li>
                    <li>Gunung Gede Pangrango</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Modal DKI Jakarta -->
    <div id="modalDKIJakarta"
        class="modal-backdrop fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-4 modal-hidden">
        <div
            class="modal-content bg-gradient-to-br from-purple-50 via-white to-purple-100 rounded-2xl shadow-2xl max-w-4xl w-full overflow-y-auto max-h-[90vh] relative border border-purple-200">
            <button onclick="closeModal('modalDKIJakarta')"
                class="absolute top-4 right-4 sm:top-6 sm:right-6 bg-white rounded-full p-2 shadow-lg text-gray-600 hover:text-red-500 hover:scale-110 transition z-50">
                ✕
            </button>
            <img src="https://images.unsplash.com/photo-1555212697-194d092e3b8f?w=800&h=600&fit=crop&crop=center"
                class="w-full h-48 sm:h-64 lg:h-72 object-cover rounded-t-2xl">
            <div class="p-4 sm:p-6">
                <h3 class="text-2xl sm:text-3xl font-bold mb-4 text-purple-700">DKI Jakarta</h3>
                <p class="text-gray-700 mb-4 text-sm sm:text-base">Jakarta adalah pusat pemerintahan, bisnis, dan
                    hiburan Indonesia.</p>
                <h4 class="text-lg sm:text-xl font-semibold mb-3 text-purple-600">10 Destinasi Populer:</h4>
                <ul class="list-disc list-inside space-y-1 sm:space-y-2 text-sm sm:text-base text-gray-700">
                    <li>Monas</li>
                    <li>Kota Tua</li>
                    <li>Kepulauan Seribu</li>
                    <li>Taman Mini Indonesia Indah</li>
                    <li>Ragunan Zoo</li>
                    <li>Sea World Ancol</li>
                    <li>Museum Nasional</li>
                    <li>Museum MACAN</li>
                    <li>Masjid Istiqlal</li>
                    <li>Gereja Katedral</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Modal DIY Yogyakarta -->
    <div id="modalDIYJogja"
        class="modal-backdrop fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-4 modal-hidden">
        <div
            class="modal-content bg-gradient-to-br from-pink-50 via-white to-pink-100 rounded-2xl shadow-2xl max-w-4xl w-full overflow-y-auto max-h-[90vh] relative border border-pink-200">
            <button onclick="closeModal('modalDIYJogja')"
                class="absolute top-4 right-4 sm:top-6 sm:right-6 bg-white rounded-full p-2 shadow-lg text-gray-600 hover:text-red-500 hover:scale-110 transition z-50">
                ✕
            </button>
            <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop&crop=center"
                class="w-full h-48 sm:h-64 lg:h-72 object-cover rounded-t-2xl">
            <div class="p-4 sm:p-6">
                <h3 class="text-2xl sm:text-3xl font-bold mb-4 text-pink-700">DIY Yogyakarta</h3>
                <p class="text-gray-700 mb-4 text-sm sm:text-base">Yogyakarta adalah kota budaya dan pendidikan yang
                    kental dengan tradisi Jawa.</p>
                <h4 class="text-lg sm:text-xl font-semibold mb-3 text-pink-600">10 Destinasi Populer:</h4>
                <ul class="list-disc list-inside space-y-1 sm:space-y-2 text-sm sm:text-base text-gray-700">
                    <li>Candi Prambanan</li>
                    <li>Keraton Yogyakarta</li>
                    <li>Malioboro</li>
                    <li>Taman Sari</li>
                    <li>Pantai Parangtritis</li>
                    <li>Gunung Merapi</li>
                    <li>Goa Pindul</li>
                    <li>Kalibiru</li>
                    <li>Hutan Pinus Mangunan</li>
                    <li>Alun-alun Kidul</li>
                </ul>
            </div>
        </div>
    </div>


    <!-- Script Modal -->
    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('modal-hidden');
            modal.classList.add('modal-show');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('modal-show');
            modal.classList.add('modal-hidden');
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        document.querySelectorAll('[id^="modal"]').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeModal(modal.id);
                }
            });
        });
    </script>



    <!-- Testimoni -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />

    <section id="testimoni"
        class="bg-gradient-to-br from-[#001BB7] to-[#456882] min-h-screen flex items-center justify-center px-4 relative overflow-hidden"
        data-aos="fade-up">

        <div class="w-full max-w-5xl relative z-10">
            <!-- Opening Testimoni -->
            <div class="text-center text-white mb-12" data-aos="fade-up">
                <!-- Typewriter -->
                <h3 id="typewriter" class="text-xl md:text-2xl font-medium h-8"></h3>

                <!-- Count-Up -->
                <div class="mt-4 text-5xl md:text-6xl font-extrabold text-yellow-300 drop-shadow-lg">
                    <span id="count">0</span>+
                </div>
                <p class="text-base md:text-lg mt-2 text-white/80">Pengguna puas dengan layanan kami</p>
            </div>

            <!-- Title -->
            <h2 class="text-center text-3xl md:text-5xl font-bold text-white mb-12 drop-shadow-lg" data-aos="fade-up">
                Apa Kata Mereka?
            </h2>

            <!-- Swiper -->
            <div class="swiper mySwiper" data-aos="fade-up">
                <div class="swiper-wrapper">

                    <!-- Slide 1 -->
                    <div class="swiper-slide">
                        <div
                            class="backdrop-blur-md bg-white/20 border border-white/30 rounded-2xl p-6 md:p-10 text-white shadow-2xl hover:scale-105 transition-transform duration-500">
                            <p class="text-lg md:text-2xl italic leading-relaxed">“Pelayanannya luar biasa, cepat dan
                                ramah. Aku sangat merekomendasikan!”</p>
                            <div class="mt-6 text-right font-semibold text-yellow-300">– Nabila</div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="swiper-slide">
                        <div
                            class="backdrop-blur-md bg-white/20 border border-white/30 rounded-2xl p-6 md:p-10 text-white shadow-2xl hover:scale-105 transition-transform duration-500">
                            <p class="text-lg md:text-2xl italic leading-relaxed">“Desain web-nya keren dan mudah
                                digunakan. Efek kacanya aesthetic banget!”</p>
                            <div class="mt-6 text-right font-semibold text-yellow-300">– Dimas</div>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="swiper-slide">
                        <div
                            class="backdrop-blur-md bg-white/20 border border-white/30 rounded-2xl p-6 md:p-10 text-white shadow-2xl hover:scale-105 transition-transform duration-500">
                            <p class="text-lg md:text-2xl italic leading-relaxed">“Saya suka animasinya! Webnya terasa
                                hidup dan profesional.”</p>
                            <div class="mt-6 text-right font-semibold text-yellow-300">– Putri</div>
                        </div>
                    </div>

                </div>

                <!-- Pagination -->
                <div class="swiper-pagination mt-8"></div>
            </div>
        </div>

        <!-- Background Accent -->
        <div class="absolute top-0 left-0 w-40 h-40 bg-yellow-400 rounded-full blur-3xl opacity-20 animate-pulse">
        </div>
        <div class="absolute bottom-0 right-0 w-60 h-60 bg-blue-300 rounded-full blur-3xl opacity-20 animate-pulse">
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
        });
    </script>


    <!-- Armada -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <section id="armada" class="py-20 bg-gradient-to-br from-blue-50 via-white to-purple-50">

        <div class="pb-20">
            <!-- Accent Background -->
            <div class="absolute top-0 left-0 w-52 h-52 bg-yellow-400 rounded-full blur-3xl opacity-20 animate-pulse">
            </div>
            <div
                class="absolute bottom-0 right-0 w-72 h-72 bg-blue-400 rounded-full blur-3xl opacity-20 animate-pulse">
            </div>

            <!-- Title -->
            <div class="text-center mb-12">
                <h2
                    class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 uppercase tracking-wide">
                    Armada Kami
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-blue-600 to-purple-600 mx-auto mt-3 rounded-full"></div>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                    Pilihan armada terbaik dengan kenyamanan dan fasilitas lengkap untuk perjalanan Anda.
                </p>
            </div>

            <!-- Swiper Container Armada -->
            <div class="swiper armada-swiper max-w-5xl mx-auto relative z-10 px-4 sm:px-6" data-aos="fade-up">
                <div class="swiper-wrapper">

                    <!-- Slide 1 -->
                    <div class="swiper-slide">
                        <div
                            class="overflow-hidden rounded-2xl shadow-xl hover:scale-105 transition-transform duration-500">
                            <img src="{{ asset('foto/bali.jpeg') }}" class="w-full h-56 sm:h-72 md:h-80 object-cover"
                                alt="Armada 1">
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="swiper-slide">
                        <div
                            class="overflow-hidden rounded-2xl shadow-xl hover:scale-105 transition-transform duration-500">
                            <img src="{{ asset('foto/borobudur.jpeg') }}"
                                class="w-full h-56 sm:h-72 md:h-80 object-cover" alt="Armada 2">
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="swiper-slide">
                        <div
                            class="overflow-hidden rounded-2xl shadow-xl hover:scale-105 transition-transform duration-500">
                            <img src="{{ asset('foto/mobil.png') }}" class="w-full h-56 sm:h-72 md:h-80 object-cover"
                                alt="Armada 3">
                        </div>
                    </div>

                    <!-- Slide 4 -->
                    <div class="swiper-slide">
                        <div
                            class="overflow-hidden rounded-2xl shadow-xl hover:scale-105 transition-transform duration-500">
                            <img src="{{ asset('foto/bromo.jpeg') }}" class="w-full h-56 sm:h-72 md:h-80 object-cover"
                                alt="Armada 4">
                        </div>
                    </div>

                    <!-- Slide 5 -->
                    <div class="swiper-slide">
                        <div
                            class="overflow-hidden rounded-2xl shadow-xl hover:scale-105 transition-transform duration-500">
                            <img src="{{ asset('foto/mobil.png') }}" class="w-full h-56 sm:h-72 md:h-80 object-cover"
                                alt="Armada 5">
                        </div>
                    </div>

                </div>

                <!-- Pagination -->
                <div class="swiper-pagination armada-pagination mt-6"></div>
            </div>


            <!-- Swiper JS -->
            <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
            <script>
                document.addEventListener("DOMContentLoaded", () => {
                    new Swiper(".armada-swiper", {
                        loop: true,
                        centeredSlides: true, // slide aktif di tengah
                        grabCursor: true, // kursor jadi tangan
                        slidesPerView: 1,
                        spaceBetween: 20,
                        autoplay: {
                            delay: 3000,
                            disableOnInteraction: false,
                        },
                        effect: "coverflow",
                        coverflowEffect: {
                            rotate: 20, // sudut rotasi
                            stretch: 0, // jarak antar slide
                            depth: 100, // kedalaman 3D
                            modifier: 1,
                            slideShadows: true, // efek shadow
                        },
                        pagination: {
                            el: ".armada-pagination",
                            clickable: true,
                        },
                        breakpoints: {
                            768: {
                                slidesPerView: 2
                            }, // tablet
                            1024: {
                                slidesPerView: 3
                            }, // desktop
                        },
                    });
                });
            </script>
        </div>
    </section>
    <br>
    <br>
    <br>
    <br>



    <!-- Footer -->
    <footer class="relative bg-gradient-to-br from-[#0F1C5D] to-[#1A2A80] text-[#EEEEEE] py-10 w-full">
        <!-- Divider Atas -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-400 via-pink-500 to-purple-600">
        </div>

        <div
            class="max-w-6xl mx-auto px-4 flex flex-col md:flex-row justify-between items-start md:items-center space-y-8 md:space-y-0">

            <!-- Info Brand -->
            <div>
                <h3 class="font-bold text-2xl mb-2 flex items-center gap-2 text-white">
                    <i data-lucide="bus" class="w-6 h-6 text-yellow-400"></i>
                    <a href="#top"
                        class="bg-gradient-to-r from-yellow-300 to-yellow-500 bg-clip-text text-transparent">BusTraveller</a>
                </h3>
                <p class="text-sm text-gray-300">© <span id="year"></span> BusTraveller. Semua hak
                    dilindungi.
                </p>
            </div>

            <!-- Navigasi Link -->
            <div class="flex flex-wrap gap-6 text-sm font-medium uppercase tracking-wide">
                <a href="#tentang" class="hover:text-yellow-400 transition duration-300">Tentang</a>
                <a href="#destinasi" class="hover:text-yellow-400 transition duration-300">Destinasi</a>
                <a href="#testimoni" class="hover:text-yellow-400 transition duration-300">Testimoni</a>
                <a href="#kontak" class="hover:text-yellow-400 transition duration-300">Kontak</a>
            </div>

            <!-- Social Media -->
            <div class="flex gap-4">
                <a href="https://facebook.com" target="_blank"
                    class="p-2 rounded-full bg-white/10 hover:bg-yellow-400 hover:text-[#1A2A80] transition transform hover:scale-110"
                    aria-label="Facebook">
                    <i data-lucide="facebook" class="w-5 h-5"></i>
                </a>
                <a href="https://instagram.com" target="_blank"
                    class="p-2 rounded-full bg-white/10 hover:bg-yellow-400 hover:text-[#1A2A80] transition transform hover:scale-110"
                    aria-label="Instagram">
                    <i data-lucide="instagram" class="w-5 h-5"></i>
                </a>
                <a href="https://twitter.com" target="_blank"
                    class="p-2 rounded-full bg-white/10 hover:bg-yellow-400 hover:text-[#1A2A80] transition transform hover:scale-110"
                    aria-label="Twitter">
                    <i data-lucide="twitter" class="w-5 h-5"></i>
                </a>
                <a href="mailto:info@bustraveller.com"
                    class="p-2 rounded-full bg-white/10 hover:bg-yellow-400 hover:text-[#1A2A80] transition transform hover:scale-110"
                    aria-label="Email">
                    <i data-lucide="mail" class="w-5 h-5"></i>
                </a>
            </div>

        </div>
    </footer>

    <script>
        // Tahun otomatis
        document.getElementById("year").textContent = new Date().getFullYear();

        // Inisialisasi ikon Lucide
        lucide.createIcons();
    </script>


    <!-- Script untuk tahun -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
        });
    </script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper('.mySwiper', {
            loop: true,
            autoplay: {
                delay: 800,
                disableOnInteraction: false,
                easing: 'ease-in-out',
                once: true // hanya animasi sekali saat scroll
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        }); < script script
        script src = "https://unpkg.com/aos@next/dist/aos.js" >
            <
            />
    </script>

    <script>
        const texts = [
            "Sewa Bus Pariwisata",
            "Booking Travel",
            "Sewa Elf",
            "Sewa Hiace",
            "Paket Wisata",
            "Sewa Mobil Harian"
        ];
        const el = document.getElementById("typewriter-text");

        let textIndex = 0;
        let charIndex = 0;
        let isDeleting = false;

        function type() {
            const currentText = texts[textIndex];
            const visibleText = isDeleting ?
                currentText.substring(0, charIndex--) :
                currentText.substring(0, charIndex++);

            el.textContent = visibleText;

            if (!isDeleting && charIndex === currentText.length + 1) {
                isDeleting = true;
                setTimeout(type, 500); // jeda sebelum hapus
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                textIndex = (textIndex + 1) % texts.length;
                setTimeout(type, 100); // jeda sebelum mulai teks baru
            } else {
                setTimeout(type, isDeleting ? 50 : 120);
            }
        }

        document.addEventListener("DOMContentLoaded", type);
    </script>

    <!-- Script untuk Typewriter & CountUp -->
    <script>
        // Typewriter
        const text = "Sudah coba layanan wisata kami?";
        let i = 0;
        const typeSpeed = 80;

        function typeWriter() {
            if (i < text.length) {
                document.getElementById("typewriter").innerHTML += text.charAt(i);
                i++;
                setTimeout(typeWriter, typeSpeed);
            }
        }
        typeWriter();

        // Count-Up
        function countUp(target, end, duration) {
            let start = 0;
            const stepTime = Math.abs(Math.floor(duration / end));
            const timer = setInterval(function() {
                start++;
                target.innerText = start.toLocaleString("id-ID");
                if (start >= end) clearInterval(timer);
            }, stepTime);
        }

        window.addEventListener("load", () => {
            const countTarget = document.getElementById("count");
            countUp(countTarget, 1328, 2000); // 1200 pengguna dalam 2 detik
        });
    </script>
    <script>
        document.getElementById("year").textContent = new Date().getFullYear();
        lucide.createIcons();
    </script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>


</body>

</html>
