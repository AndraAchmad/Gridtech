@extends('layouts.public')
@section('title', 'Layanan Gridtech')

@section('content')
<section class="py-12 bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Layanan & Solusi Kami</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Kami menyediakan serangkaian layanan komprehensif untuk memenuhi semua kebutuhan produksi Anda.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="border border-gray-200 rounded-lg p-6 text-center hover:shadow-xl transition-shadow">
                <i class="fas fa-battery-full fa-3x text-blue-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Produksi Baterai Kustom</h3>
                <p class="text-gray-600">Desain dan produksi baterai lithium-ion sesuai spesifikasi unik Anda, dari prototipe hingga produksi massal.</p>
            </div>
            <div class="border border-gray-200 rounded-lg p-6 text-center hover:shadow-xl transition-shadow">
                <i class="fas fa-tools fa-3x text-blue-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Instalasi & Integrasi Sistem</h3>
                <p class="text-gray-600">Tim ahli kami memastikan instalasi yang mulus dan integrasi penuh dengan sistem yang ada di lokasi Anda.</p>
            </div>
            <div class="border border-gray-200 rounded-lg p-6 text-center hover:shadow-xl transition-shadow">
                <i class="fas fa-truck fa-3x text-blue-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Logistik & Pengiriman Global</h3>
                <p class="text-gray-600">Jaringan logistik kami yang efisien memastikan pengiriman produk Anda tepat waktu dan aman ke seluruh dunia.</p>
            </div>
            <div class="border border-gray-200 rounded-lg p-6 text-center hover:shadow-xl transition-shadow">
                <i class="fas fa-headset fa-3x text-blue-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Dukungan Purna Jual</h3>
                <p class="text-gray-600">Layanan dukungan teknis dan pemeliharaan untuk memastikan operasional Anda berjalan tanpa kendala.</p>
            </div>
        </div>
    </div>
</section>
@endsection