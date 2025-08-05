@extends('layouts.public')
@section('title', 'Selamat Datang di Gridtech')

@section('content')
<section class="bg-gray-900 text-white h-[60vh] flex items-center justify-center text-center" style="background-image: url('https://images.unsplash.com/photo-1553028822-44520a221a71?q=80&w=2070&auto=format&fit=crop'); background-size:cover; background-position:center; background-blend-mode: overlay;">
    <div class="bg-black bg-opacity-50 p-12 rounded-lg">
        <h1 class="text-5xl font-extrabold mb-4">Inovasi Produksi, Kualitas Terdepan</h1>
        <p class="text-xl max-w-2xl mx-auto mb-8">Kami menghadirkan solusi manufaktur presisi dengan teknologi terkini untuk hasil yang efisien dan andal.</p>
        <a href="{{ route('services') }}" class="bg-blue-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-blue-700 transition duration-300">Lihat Layanan Kami</a>
    </div>
</section>

<section class="py-16">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-10">Mengapa Memilih Gridtech?</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <i class="fas fa-cogs fa-3x text-blue-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Produksi Presisi</h3>
                <p>Proses produksi terstandarisasi untuk menjamin kualitas dan ketepatan setiap produk.</p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <i class="fas fa-chart-line fa-3x text-blue-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Monitoring Real-time</h3>
                <p>Lacak setiap tahap produksi Anda kapan saja dan di mana saja melalui dashboard kami.</p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <i class="fas fa-shield-alt fa-3x text-blue-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Kualitas Terjamin</h3>
                <p>Setiap produk melewati kontrol kualitas yang ketat untuk memastikan keandalan maksimal.</p>
            </div>
        </div>
    </div>
</section>
@endsection