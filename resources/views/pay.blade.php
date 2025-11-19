<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Pembayaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-lg text-center w-96">

    <!-- INFORMASI PRODUK -->
    <h2 class="text-2xl font-bold mb-4">Pembayaran:<br>Kripik Pisang Original</br></h2>
    <p class="text-lg mb-6">Harga: <b>Rp 20.000</b></p>

    {{-- JIKA QR BELUM DIBUAT → TAMPILKAN TOMBOL BAYAR --}}
    @if(!isset($qrUrl))

        <form action="{{ route('process.payment') }}" method="POST">
        
    @csrf
            <!-- Kirim Amount ke Controller (TANPA DB) -->
            <input type="hidden" name="amount" value="50000">

            <button type="submit"
                class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-6 rounded-lg transition duration-200">
                Bayar Sekarang
            </button>
        </form>

    @else
        <!-- JIKA QR SUDAH ADA -->
        <img src="{{ $qrUrl }}" alt="QRIS" class="mx-auto mb-6 w-64">

        <p class="text-gray-600 mb-4">Silakan scan QRIS untuk menyelesaikan pembayaran.</p>

        <a href="{{ route('products') }}"
           class="text-blue-600 underline">
           Kembali ke Produk
        </a>
    @endif

</div>

</body>
</html>
