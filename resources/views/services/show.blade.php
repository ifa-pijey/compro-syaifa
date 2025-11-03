<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $service->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body class="bg-gray-50 font-sans text-gray-800">

    <!-- Section dengan background image -->
    <section class="relative py-16" style="background-image: url('{{ asset('image/' . $service->background_image) }}'); background-size: cover; background-position: center;">
        <!-- Overlay supaya teks terbaca -->
        <div class="absolute inset-0 bg-black bg-opacity-30"></div>

        <div class="max-w-3xl mx-auto relative z-10 px-6">

            <!-- Card service -->
            <style>
                @keyframes smokeGlow {
                    0% {
                        box-shadow: 0 0 50px rgba(59, 130, 246, 0.7);
                    }

                    50% {
                        box-shadow: 0 0 100px rgba(59, 130, 246, 1);
                    }

                    100% {
                        box-shadow: 0 0 50px rgba(59, 130, 246, 0.7);
                    }
                }

                .smoke-glow {
                    animation: smokeGlow 3s ease-in-out infinite;
                }
            </style>

            <div class="bg-gray/50 rounded-3xl p-8 shadow-lg backdrop-blur-md smoke-glow">
                <div class="flex items-center mb-6">
                    <i class="{{ $service->icon }} text-4xl text-blue-600 mr-4"></i>
                    <h1 class="text-3xl font-bold text-white">{{ $service->title }}</h1>
                </div>

                <p class="text-white text-lg leading-relaxed whitespace-pre-line">
                    {{ $service->description }}
                </p>

                @if(!empty($service->more_info))
                <div class="mt-6 text-gray-600">
                    {{ $service->more_info }}
                </div>
                @endif
            </div>

            <!-- Kembali ke daftar service -->
            <style>
                @keyframes smokeGlow {
                    0% {
                        box-shadow: 0 0 30px rgba(59, 130, 246, 0.6);
                    }

                    50% {
                        box-shadow: 0 0 60px rgba(59, 130, 246, 0.9);
                    }

                    100% {
                        box-shadow: 0 0 30px rgba(59, 130, 246, 0.6);
                    }
                }

                .smoke-glow {
                    animation: smokeGlow 3s ease-in-out infinite;
                }
            </style>

            <div class="max-w-3xl mx-auto py-6 px-0">

                <div class="mt-4 flex justify-end">
                    <a href="{{ url('/#services') }}"
                        class="flex items-center space-x-2 px-4 py-2 rounded-full bg-white/20 backdrop-blur-md text-white smoke-glow">
                        <i class="bi bi-arrow-left"></i>
                        <span>Back</span>
                    </a>
                </div>

            </div>

    </section>

</body>


</html>