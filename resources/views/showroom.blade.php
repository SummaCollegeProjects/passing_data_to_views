<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Showroom</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 flex flex-col">
    <nav class="bg-blue-200 p-4 flex justify-center gap-4">
        <a href="/" class="text-blue-900 font-semibold hover:underline">Go to Showroom</a>
        <span>|</span>
        <a href="contact" class="text-blue-900 font-semibold hover:underline">Go to Contact</a>
    </nav>

    <main class="flex-1 flex flex-col items-center py-8">
        <h1 class="text-3xl font-bold mb-8">De showroom:</h1>
        <div
            class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 w-full max-w-7xl px-4"
        >
            @foreach($showroom as $car)
                <!-- Mobile: clickable card, price overlay on image -->
                <a href="contact" class="block md:hidden">
                    <div class="flex flex-col h-full bg-white rounded-lg shadow-md overflow-hidden transition-transform hover:scale-105">
                        <div class="p-4 border-b">
                            <div class="font-semibold text-lg">{{ $car['brand'] }} - {{ $car['model'] }}</div>
                        </div>
                        <div class="relative flex-1">
                            <img src="https://media.ed.edmunds-media.com/audi/rs-6/2025/oem/2025_audi_rs-6_wagon_performance_fq_oem_1_1600.jpg" alt="Auto" class="w-full h-40 object-cover">
                            <div class="absolute right-2 bottom-2 bg-white bg-opacity-90 rounded px-2 py-1 text-gray-800 font-bold text-sm">
                                €{{ number_format($car['price'], 0, ',', '.') }},-
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Tablet: clickable card, no button -->
                <a href="contact" class="hidden md:block lg:hidden">
                    <div class="flex flex-col h-full bg-white rounded-lg shadow-md overflow-hidden transition-transform hover:scale-105">
                        <div class="p-4 border-b">
                            <div class="font-semibold text-lg">{{ $car['brand'] }} - {{ $car['model'] }}</div>
                        </div>
                        <div class="flex-1 bg-gray-50">
                            <img src="https://media.ed.edmunds-media.com/audi/rs-6/2025/oem/2025_audi_rs-6_wagon_performance_fq_oem_1_1600.jpg" alt="Auto" class="w-full h-40 object-cover">
                        </div>
                        <div class="p-4 border-t">
                            <div class="font-bold text-blue-700">€{{ number_format($car['price'], 0, ',', '.') }},-</div>
                        </div>
                    </div>
                </a>

                <!-- Desktop: non-clickable card with button -->
                <div class="hidden lg:block">
                    <div class="flex flex-col h-full bg-white rounded-lg shadow-md overflow-hidden transition-transform hover:scale-105">
                        <div class="p-4 border-b">
                            <div class="font-semibold text-lg">{{ $car['brand'] }} - {{ $car['model'] }}</div>
                        </div>
                        <div class="flex-1 bg-gray-50">
                            <img src="https://media.ed.edmunds-media.com/audi/rs-6/2025/oem/2025_audi_rs-6_wagon_performance_fq_oem_1_1600.jpg" alt="Auto" class="w-full h-40 object-cover">
                        </div>
                        <div class="p-4 border-t flex justify-between items-center">
                            <span class="font-bold text-blue-700">€{{ number_format($car['price'], 0, ',', '.') }},-</span>
                            <button class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Bekijk details</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>
</body>
</html>