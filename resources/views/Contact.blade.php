<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 flex flex-col">
    <nav class="bg-blue-200 p-4 flex justify-center gap-4">
        <a href="/" class="text-blue-900 font-semibold hover:underline">Go to Showroom</a>
        <span>|</span>
        <a href="contact" class="text-blue-900 font-semibold hover:underline">Go to Contact</a>
    </nav>
    <main class="flex-1 flex flex-col items-center justify-center py-8">
        <div class="bg-white rounded-lg shadow-md p-8 w-full max-w-md">
            <h1 class="text-3xl font-bold mb-6">Contact:</h1>
            <div class="space-y-2">
                <p><span class="font-semibold">Bedrijfsnaam:</span> {{ $company->name }}</p>
                <p><span class="font-semibold">Adres:</span> {{ $company->address }}</p>
                <p><span class="font-semibold">Telefoon:</span> {{ $company->phone }}</p>
                <p><span class="font-semibold">Email:</span> {{ $company->email }}</p>
            </div>
        </div>
    </main>
</body>
</html>