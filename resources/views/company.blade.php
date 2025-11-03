<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->company_name }}</title>
    <link rel="icon" type="image/png" href="{{ asset('image/logo-gold.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        html {
            scroll-behavior: smooth;
        }

        .fade-in-up {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.7s ease;
        }

        .fade-in-up.show {
            opacity: 1;
            transform: translateY(0);
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        #prevTestimonial,
        #nextTestimonial {
            z-index: 10;
            backdrop-filter: blur(4px);
        }
    </style>
</head>

<body class="font-sans text-gray-800">

    <!-- Modal FAQ -->
    <div id="faqModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-6 w-[90%] max-w-lg shadow-lg relative">
            <button onclick="closeFaqModal()" class="absolute top-2 right-3 text-gray-600 text-2xl">&times;</button>
            <h3 id="faqQuestion" class="text-xl font-bold mb-4"></h3>
            <p id="faqAnswer" class="text-gray-700"></p>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="fixed top-4 left-1/2 transform -translate-x-1/2 
    bg-white/40 backdrop-blur-md shadow-md rounded-2xl px-8 py-3 z-50 w-[90%] max-w-5xl">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <img src="/image/bg-logo.webp" alt="Logo" class="w-10 h-10 rounded-full">
                <span class="font-bold text-lg">NextWave Studio</span>
            </div>
            <ul class="flex space-x-6 font-medium">
                <li><a href="#about" class="hover:text-blue-500">About</a></li>
                <li><a href="#services" class="hover:text-blue-500">Service</a></li>
                <li><a href="#reasons" class="hover:text-blue-500">Reason</a></li>
                <li><a href="#testimonial" onclick="openTestimonial(event)" class="hover:text-blue-500">Testimonial</a></li>
                <li><a href="#contact" class="hover:text-blue-500">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero -->
    <section id="about" class="relative h-screen flex items-center justify-center bg-center bg-cover"
        style="background-image: url('{{ asset('image/' . $profile->background_image) }}');">
        <div class="bg-black bg-opacity-60 absolute inset-0"></div>

        <div id="hero-content" class="relative z-10 text-center text-white transition-all duration-700">
            <h1 class="text-5xl font-bold">{{ $profile->company_name }}</h1>
            <p class="mt-4 text-xl max-w-2xl mx-auto">{{ $profile->about }}</p>
        </div>

        <div id="about-content" class="absolute inset-0 flex items-center justify-center opacity-0 pointer-events-none transition-all duration-700 z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 text-white max-w-5xl px-6">
                <div class="bg-gray-800/70 p-6 rounded-2xl shadow-lg">
                    <h2 class="text-3xl font-bold mb-4">Visi</h2>
                    <ul class="list-disc list-inside space-y-2 text-lg">
                        <li>Menjadi ruang seni tanpa batas yang terbuka untuk semua bentuk ekspresi.</li>
                        <li>Mendorong lahirnya karya kreatif yang relevan dengan perkembangan zaman.</li>
                        <li>Menginspirasi masyarakat untuk melihat seni sebagai bagian penting dalam kehidupan.</li>
                    </ul>
                </div>
                <div class="bg-gray-800/70 p-6 rounded-2xl shadow-lg">
                    <h2 class="text-3xl font-bold mb-4">Misi</h2>
                    <ul class="list-disc list-inside space-y-2 text-lg">
                        <li>Membuka peluang kolaborasi lintas disiplin seni dan budaya.</li>
                        <li>Menghasilkan karya yang inovatif, autentik, dan bernilai.</li>
                        <li>Menyebarkan apresiasi seni melalui proyek, pameran, dan platform kreatif.</li>
                    </ul>
                </div>
            </div>
        </div>

        <button id="aboutBtn"
            class="absolute bottom-8 right-8 bg-white/20 backdrop-blur-md text-white px-6 py-3 rounded-full border border-white/40 hover:bg-white/30 transition z-20">
            About Us
        </button>
    </section>

    <!-- Services -->
    <section id="services" class="py-16 px-6 bg-[#1f2937] relative">
        <h2 class="text-3xl font-bold text-center text-white mb-10">Our Services</h2>
        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            @foreach($services as $service)
            <div class="bg-white/90 rounded-3xl p-6 shadow-lg relative group hover:shadow-xl transition">
                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-red-100 text-red-500 mb-4">
                    <i class="{{ $service->icon }} text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold mb-2 text-gray-900">{{ $service->title }}</h3>
                <p class="text-gray-600 mb-6">{{ $service->short_description }}</p>
                <a href="{{ route('services.show', $service->id) }}"
                    class="absolute bottom-4 right-4 text-gray-500 group-hover:text-blue-600 transition">
                    <i class="bi bi-arrow-up-right text-2xl"></i>
                </a>
            </div>
            @endforeach
        </div>

        <!-- Tombol Next -->
        <div class="flex justify-center mt-12">
            <button id="nextBtn"
                class="bg-white/20 backdrop-blur-md text-white px-8 py-3 rounded-full border border-white/40 hover:bg-white/30 transition z-20">
                Next
            </button>
        </div>
    </section>

    <!-- Overlay Animasi -->
    <div id="overlay" class="fixed inset-0 bg-black/90 backdrop-blur-sm hidden flex items-center justify-center z-50">
        <div class="max-w-3xl mx-auto text-center space-y-3 text-white">
            <h2 id="line1" class="text-3xl font-bold fade-in-up">Step in, take a look</h2>
            <h2 id="line2" class="text-3xl font-bold fade-in-up">these works are the heartbeat of Nextwave Studio</h2>
            <p id="line3" class="italic fade-in-up">Masuklah, lihatlah</p>
            <p id="line4" class="italic fade-in-up">karya-karya ini adalah detak jantung dari Nextwave Studio</p>
        </div>
    </div>

    <!-- Gallery Fullscreen -->
    <section id="gallery"
        class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm hidden z-[70] px-6 py-10 shadow-2xl overflow-y-auto no-scrollbar">

        <button id="closeGallery"
            class="absolute top-3 right-4 text-white text-3xl leading-none hover:text-red-400 transition">
            &times;
        </button>

        <h1 class="text-5xl md:text-6xl font-bold mb-6 text-center text-white">Our Archives</h1>
        <p class="text-lg text-gray-200 mb-10 text-center">Curated works, the heartbeat of Nextwave Studio.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition">
                <img src="{{ asset('image/teater.jpg') }}" class="w-full h-48 object-cover" alt="">
                <div class="p-4 text-white">
                    <h3 class="font-semibold">Pertunjukan Teater</h3>
                    <p class="text-sm text-gray-300">Drama panggung yang menghadirkan cerita mendalam dengan akting dan set kreatif.</p>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition">
                <img src="{{ asset('image/gambar 1.jpg') }}" class="w-full h-48 object-cover" alt="">
                <div class="p-4 text-white">
                    <h3 class="font-semibold">Seni Lukis</h3>
                    <p class="text-sm text-gray-300">Karya lukis yang mengekspresikan ide dan emosi melalui warna dan bentuk.</p>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition">
                <img src="{{ asset('image/pameran seni dark.webp') }}" class="w-full h-48 object-cover" alt="">
                <div class="p-4 text-white">
                    <h3 class="font-semibold">Pameran Seni</h3>
                    <p class="text-sm text-gray-300">Menampilkan berbagai karya lukis dan instalasi dari seniman lokal dan internasional.</p>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition">
                <img src="{{ asset('image/mural bekasi.jpg') }}" class="w-full h-48 object-cover" alt="">
                <div class="p-4 text-white">
                    <h3 class="font-semibold">Mural</h3>
                    <p class="text-sm text-gray-300">Menyuguhkan mural kreatif yang menghiasi ruang publik dan membawa pesan sosial.</p>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition">
                <img src="{{ asset('image/wayang.jpg') }}" class="w-full h-48 object-cover" alt="">
                <div class="p-4 text-white">
                    <h3 class="font-semibold">Pertunjukan Wayang</h3>
                    <p class="text-sm text-gray-300">Pagelaran wayang tradisional yang memadukan seni, cerita, dan budaya lokal.</p>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition">
                <img src="{{ asset('image/tari.jpeg') }}" class="w-full h-48 object-cover" alt="">
                <div class="p-4 text-white">
                    <h3 class="font-semibold">Tari Tradisional</h3>
                    <p class="text-sm text-gray-300">Menampilkan berbagai tarian tradisional Indonesia dengan kostum dan musik autentik.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Reasons Section -->
    <section id="reasons" class="py-16 px-6 bg-gray-100 relative">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-10">Why Choose Us</h2>
        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            @foreach($reasons as $reason)
            <div class="bg-white rounded-3xl p-6 shadow-lg text-center hover:shadow-xl transition">
                @if($reason->icon)
                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-100 text-blue-500 mx-auto mb-4">
                    <i class="{{ $reason->icon }} text-2xl"></i>
                </div>
                @endif
                <h3 class="text-lg font-semibold mb-2 text-gray-900">{{ $reason->title }}</h3>
                <p class="text-gray-600">{{ $reason->description }}</p>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Overlay Testimonial -->
    <div id="testimonialOverlayIntro" class="fixed inset-0 bg-black/90 backdrop-blur-sm hidden flex items-center justify-center z-[80]">
        <div class="max-w-3xl mx-auto text-center space-y-3 text-white">
            <h2 id="tLine1" class="text-4xl md:text-5xl font-bold fade-in-up">Ruang Berekspresi</h2>
            <p id="tLine2" class="italic fade-in-up text-lg">Setiap suara punya cerita,</p>
            <p id="tLine3" class="italic fade-in-up text-lg">dan setiap cerita itu berharga.</p>
        </div>
    </div>

    <!-- Testimonial Overlay -->
    <section id="testimonialOverlay" class="fixed inset-0 bg-black/90 backdrop-blur-sm hidden z-[70] flex flex-col">
        <!-- Close Button -->
        <button onclick="closeTestimonial()" class="absolute top-6 right-6 text-white text-4xl leading-none hover:text-red-400 transition z-10">
            &times;
        </button>

        <!-- Content -->
        <div class="flex-1 flex items-center justify-center px-6 py-16">
            <div class="max-w-5xl mx-auto w-full">
                <h1 class="text-4xl md:text-5xl font-bold mb-12 text-center text-white">What Our Customers Say</h1>

                <!-- Testimonial Slider Container -->
                <div class="relative">
                    <div class="overflow-hidden rounded-3xl">
                        <div id="testimonialSlider" class="flex transition-transform duration-500">
                            @foreach($testimonials as $index => $testimonial)
                            <div class="min-w-full bg-gradient-to-br from-gray-800/90 to-gray-900/90 backdrop-blur-sm rounded-3xl p-8 md:p-12 shadow-2xl">
                                <div class="flex flex-col md:flex-row items-center gap-8">
                                    <!-- Photo -->
                                    <div class="flex-shrink-0">
                                        <div class="w-32 h-32 rounded-full bg-gradient-to-br from-blue-400 via-purple-500 to-pink-500 p-1">
                                            @if($testimonial->photo)
                                            <img src="{{ asset($testimonial->photo) }}" alt="{{ $testimonial->name }}"
                                                class="w-full h-full rounded-full object-cover">
                                            @else
                                            <div class="w-full h-full rounded-full bg-gray-700 flex items-center justify-center text-gray-300 text-3xl overflow-hidden">
                                                <i class="bi bi-person"></i>
                                            </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Content -->
                                    <div class="flex-1 text-center md:text-left">
                                        <!-- Name -->
                                        <h3 class="text-2xl md:text-3xl font-bold text-white mb-2">{{ $testimonial->name }}</h3>
                                        @if(!empty($testimonial->position))
                                        <p class="text-lg md:text-xl text-blue-400 mb-6">{{ $testimonial->position }}</p>
                                        @endif

                                        <!-- Testimonial -->
                                        <blockquote class="text-base md:text-lg text-gray-200 leading-relaxed italic mb-6">
                                            "{{ $testimonial->message }}"
                                        </blockquote>

                                        <!-- Rating Stars
                                        <div class="flex justify-center md:justify-start gap-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star-fill text-yellow-400 text-xl"></i>
                                                @endfor
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            <div class="min-w-full bg-gradient-to-br from-gray-800/90 to-gray-900/90 ...">
                                <div class="flex items-center justify-center h-full">
                                    <div class="bg-white shadow-lg rounded-2xl p-6 w-full max-h-[300px] overflow-y-auto">
                                        <h2 class=" text-xl font-semibold mb-4">Tulis Ulasanmu</h2>
                                        <form action="{{ route('testimonials.storeFromCS') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                            @csrf
                                            <div>
                                                <input type="text" name="name" placeholder="Nama" class="w-full border rounded-lg p-2" required>
                                            </div>
                                            <div>
                                                <input type="file" name="photo" class="w-full border rounded-lg p-2">
                                            </div>
                                            <div>
                                                <textarea name="message" rows="3" placeholder="Tulis ulasan..." class="w-full border rounded-lg p-2" required></textarea>
                                            </div>
                                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                                Kirim
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <button id="prevTestimonial"
                        class="absolute -left-12 top-1/2 -translate-y-1/2 bg-white/20 backdrop-blur-md text-white p-4 rounded-full border border-white/30 hover:bg-white/30 transition z-10">
                        <i class="bi bi-chevron-left text-2xl"></i>
                    </button>
                    <button id="nextTestimonial"
                        class="absolute -right-12 top-1/2 -translate-y-1/2 bg-white/20 backdrop-blur-md text-white p-4 rounded-full border border-white/30 hover:bg-white/30 transition z-10">
                        <i class="bi bi-chevron-right text-2xl"></i>
                    </button>

                    <!-- Dots Indicator -->
                    <div id="dotsContainer" class="flex justify-center gap-3 mt-8">
                        @foreach($testimonials as $index => $testimonial)
                        <button class="dot w-3 h-3 rounded-full bg-white/30 transition hover:bg-white/80 {{ $index === 0 ? 'active bg-white/80' : '' }}"
                            data-slide="{{ $index }}"></button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="py-16 px-6 bg-black text-white relative z-10">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center md:items-start md:justify-start gap-10">
            <div class="flex-shrink-0 flex flex-col items-center justify-center md:items-center md:justify-center">
                <img src="{{ asset('image/' . $profile->logo) }}" alt="Logo" class="w-52 h-50 mb-4">
            </div>
            <div class="flex-1 text-center md:text-left">
                <h2 class="text-3xl font-bold mb-2">Contact Us</h2>
                <p class="text-gray-300 mb-6">Hubungi kami untuk konsultasi dan kerjasama</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-left">
                    <div class="flex items-start gap-3">
                        <i class="bi bi-geo-alt-fill text-blue-400 text-xl mt-1"></i>
                        <div>
                            <p class="font-semibold">Alamat</p>
                            <p>{{ $profile->address }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="bi bi-telephone-fill text-blue-400 text-xl mt-1"></i>
                        <div>
                            <p class="font-semibold">Telepon</p>
                            <p>{{ $profile->phone }}</p>
                            <p class="mt-1"><a href="tel:{{ $profile->phone }}" class="underline hover:text-blue-300">Telepon Sekarang</a></p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="bi bi-envelope-fill text-blue-400 text-xl mt-1"></i>
                        <div>
                            <p class="font-semibold">Email</p>
                            <p>{{ $profile->email }}</p>
                            <p class="mt-1"><a href="mailto:{{ $profile->email }}" class="underline hover:text-blue-300">Kirim Email</a></p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="bi bi-clock-fill text-blue-400 text-xl mt-1"></i>
                        <div>
                            <p class="font-semibold">Jam Operasional</p>
                            <p>Senin - Jumat: 09.00 - 18.00 WIB</p>
                            <p>Sabtu: 09.00 - 15.00 WIB</p>
                            <p>Minggu: Tutup</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating FAQ Button -->
    <button id="faqButton"
        class="fixed bottom-6 right-6 bg-red-600 text-white p-4 rounded-full shadow-lg z-50 hidden">
        <i class="bi bi-chat-dots text-2xl"></i>
    </button>

    <!-- Chatbox Popup -->
    <div id="faqChat"
        class="hidden fixed bottom-20 right-6 w-100 bg-red-50/80 rounded-2xl shadow-xl z-50 flex flex-col">

        <div class="p-4 border-b flex justify-between items-center">
            <h3 class="font-bold text-lg">FAQ</h3>
            <button onclick="toggleFaqChat()" class="text-gray-500">&times;</button>
        </div>

        <div class="p-4 flex-1 overflow-y-auto space-y-3">
            @foreach($faqs as $faq)
            <div class="border rounded-lg overflow-hidden">
                <button onclick="toggleFaq(this)"
                    class="w-full text-left px-3 py-2 bg-white/60 hover:bg-white/80 font-medium flex justify-between items-center">
                    {{ $faq->question }}
                    <span class="ml-2">+</span>
                </button>
                <div class="faq-answer hidden px-3 py-2 bg-gray-50/80 text-gray-700">
                    {{ $faq->answer }}
                </div>
            </div>
            @endforeach
        </div>

        <div class="p-3 border-t flex">
            <input id="faqInput" type="text"
                placeholder="Tulis pertanyaan..."
                class="flex-1 border rounded-l-lg px-2 py-1">
            <button onclick="submitQuestion()"
                class="bg-red-600 text-white px-4 rounded-r-lg">Kirim</button>
        </div>
    </div>

    <footer class="bg-black text-white py-4 text-center text-sm relative z-10">
        &copy; {{ date('Y') }} {{ $profile->company_name }}. All rights reserved.
    </footer>

    <!-- Script -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const body = document.body;

            // ---------- About Section ----------
            const aboutBtn = document.getElementById("aboutBtn");
            const heroContent = document.getElementById("hero-content");
            const aboutContent = document.getElementById("about-content");
            let showingAbout = false;
            aboutBtn.addEventListener("click", () => {
                if (!showingAbout) {
                    heroContent.classList.add("opacity-0", "translate-x-[-100%]");
                    aboutContent.classList.remove("opacity-0", "pointer-events-none");
                    aboutContent.classList.add("opacity-100");
                    aboutBtn.textContent = "Back";
                } else {
                    heroContent.classList.remove("opacity-0", "translate-x-[-100%]");
                    aboutContent.classList.add("opacity-0", "pointer-events-none");
                    aboutContent.classList.remove("opacity-100");
                    aboutBtn.textContent = "About Us";
                }
                showingAbout = !showingAbout;
            });

            // ---------- Services Next → Overlay → Gallery ----------
            const nextServiceBtn = document.getElementById("nextBtn");
            const overlay = document.getElementById("overlay");
            const gallery = document.getElementById("gallery");
            const closeGallery = document.getElementById("closeGallery");

            const lines = [
                document.getElementById("line1"),
                document.getElementById("line2"),
                document.getElementById("line3"),
                document.getElementById("line4"),
            ];

            function playOverlay() {
                body.classList.add("overflow-hidden");
                lines.forEach(l => l.classList.remove("show"));
                void lines[0].offsetWidth; // force reflow
                overlay.classList.remove("hidden");
                lines.forEach((l, i) => setTimeout(() => l.classList.add("show"), i * 600));
            }

            function openGallery() {
                overlay.classList.add("hidden");
                gallery.classList.remove("hidden");
            }

            function closeGalleryModal() {
                gallery.classList.add("hidden");
                body.classList.remove("overflow-hidden");
            }

            nextServiceBtn.addEventListener("click", () => {
                playOverlay();
                setTimeout(openGallery, 4000);
            });

            closeGallery.addEventListener("click", closeGalleryModal);
            document.addEventListener("keydown", (e) => {
                if (e.key === "Escape" && !gallery.classList.contains("hidden")) {
                    closeGalleryModal();
                }
            });

            // ---------- FAQ ----------
            const faqButton = document.getElementById("faqButton");
            const heroSection = document.getElementById("about");
            window.addEventListener("scroll", () => {
                const heroBottom = heroSection.getBoundingClientRect().bottom;
                faqButton.classList.toggle("hidden", heroBottom >= 0);
            });

            faqButton.addEventListener("click", () => {
                document.getElementById('faqChat').classList.toggle('hidden');
            });

            window.toggleFaq = function(button) {
                let answerBox = button.nextElementSibling;
                let symbol = button.querySelector("span");
                answerBox.classList.toggle("hidden");
                symbol.textContent = answerBox.classList.contains("hidden") ? "+" : "−";
            }

            window.toggleFaqChat = function() {
                const chat = document.getElementById('faqChat');
                chat.classList.toggle('hidden');
            }

            window.submitQuestion = function() {
                const input = document.getElementById("faqInput");
                const question = input.value.trim();
                if (!question) return;

                const container = document.querySelector("#faqChat .overflow-y-auto");
                const newQuestion = document.createElement("div");
                newQuestion.classList.add("border", "rounded-lg", "overflow-hidden", "bg-white", "p-2");
                newQuestion.innerHTML = `<p class="font-medium">${question}</p><p class="text-gray-400 text-sm">Menunggu jawaban admin...</p>`;
                container.prepend(newQuestion);

                input.value = "";

                fetch("{{ route('faq.storeQuestion') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        question
                    })
                }).then(res => res.json()).then(data => console.log(data.message)).catch(err => console.error(err));
            }

            // ---------- Testimonial Overlay & Slider ----------
            const testimonialOverlay = document.getElementById("testimonialOverlay");
            const testimonialIntro = document.getElementById("testimonialOverlayIntro");
            const tLines = [
                document.getElementById("tLine1"),
                document.getElementById("tLine2"),
                document.getElementById("tLine3")
            ];

            function playTestimonialOverlay() {
                body.classList.add("overflow-hidden");
                tLines.forEach(l => l.classList.remove("show"));
                void tLines[0].offsetWidth;

                testimonialIntro.classList.remove("hidden");
                tLines.forEach((l, i) => setTimeout(() => l.classList.add("show"), i * 800));

                setTimeout(() => {
                    testimonialIntro.classList.add("hidden");
                    testimonialOverlay.classList.remove("hidden");
                }, 3500);
            }

            window.openTestimonial = function(e) {
                e.preventDefault();
                playTestimonialOverlay();
            }

            window.closeTestimonial = function() {
                testimonialOverlay.classList.add("hidden");
                body.classList.remove("overflow-hidden");
            }

            const slider = document.getElementById("testimonialSlider");
            const prevBtn = document.getElementById("prevTestimonial");
            const nextBtn = document.getElementById("nextTestimonial");
            const dots = document.querySelectorAll(".dot");
            const total = slider.children.length;
            let index = 0;

            function updateSlider() {
                slider.style.transform = `translateX(-${index*100}%)`;
                dots.forEach(dot => dot.classList.remove("active", "bg-white/80"));
                dots[index].classList.add("active", "bg-white/80");
            }

            // Next / Prev
            nextBtn.addEventListener("click", () => {
                index = (index + 1) % total;
                updateSlider();
            });
            prevBtn.addEventListener("click", () => {
                index = (index - 1 + total) % total;
                updateSlider();
            });

            // Click dots
            dots.forEach((dot, i) => {
                dot.addEventListener("click", () => {
                    index = i;
                    updateSlider();
                });
            });
        });
    </script>