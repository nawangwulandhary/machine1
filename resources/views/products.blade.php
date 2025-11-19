<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pisang Mania - Landing Page</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-white">

    <!-- NAVBAR -->
    <nav class="w-full bg-white/90 backdrop-blur shadow-sm">
        <div class="max-w-7xl mx-auto flex items-center justify-between p-4">
            <h1 class="text-4xl font-bold text-yellow-600">PisangMania</h1>
            <div class="space-x-6 text-gray-700">
                <a href="{{ route('home') }}" class="hover:text-yellow-300">Home</a>
                <a href="{{ route('products') }}" class="hover:text-yellow-300">Products</a>
            </div>
        </div>
    </nav>

    <!-- SECTION PRODUK HEADER -->
    <section id="products" class="relative bg-yellow-400 text-center py-28 overflow-hidden">
        <h1 class="text-[180px] font-extrabold text-yellow-300 opacity-40 absolute left-1/2 -translate-x-1/2 top-6 select-none">
            PisangMania
        </h1>

        <h2 class="text-5xl font-bold text-white relative z-10">Produk Kami</h2>
    </section>

    <!-- BG MOTIF + PRODUK -->
    <div class="relative w-full bg-[#f5f5f5]">

        <!-- MOTIF BG -->
        <img src="/images/bg1.jpg"
             class="absolute inset-0 w-full h-full object-cover opacity-20 pointer-events-none">

        <!-- LIST PRODUK -->
        <section class="relative z-10 py-16">
            <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

                <!-- CARD PRODUK -->
                <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow duration-300 cursor-pointer p-5">

                    <!-- GAMBAR PRODUK (TENGAH) -->
                    <div class="overflow-hidden rounded-lg flex justify-center">
                        <img src="/images/product1.jpg"
                             class="rounded-lg h-64 object-cover mx-auto block max-w-[260px]">
                    </div>

                    <h3 class="font-bold mt-4 text-xl text-gray-800 text-center">Kripik Pisang Original</h3>
                    <p class="text-gray-600 text-base mb-4 text-center">Rp 20.000 / Kg</p>

                    <div class="flex justify-center">
    <form action="{{ route('process.payment') }}" method="POST" class="flex justify-center">
    @csrf
    <input type="hidden" name="amount" value="12000">

    <button 
        type="submit" 
        class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-5 rounded-full transition-all duration-300"
    >
        Beli Sekarang
    </button>
</form>
</div>



                    </div>
                </div>

            </div>
        </section>

    </div>

</body>
</html>
