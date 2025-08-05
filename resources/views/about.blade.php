@extends('layouts.public')
@section('title', 'Tentang Gridtech')

@section('content')
<section class="py-12 bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Tentang Kami</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Gridtech adalah pemimpin dalam industri manufaktur berbasis teknologi, berdedikasi untuk memberikan inovasi, kualitas, dan efisiensi kepada klien kami di seluruh dunia.</p>
        </div>
        <div class="mt-12 grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h3 class="text-2xl font-semibold mb-3">Misi Kami</h3>
                <p class="text-gray-600 mb-6">Mendorong batas-batas kemungkinan dalam produksi dengan mengintegrasikan teknologi cerdas, proses yang efisien, dan sumber daya manusia yang terampil untuk menciptakan produk unggulan yang berdampak positif bagi dunia.</p>
                <h3 class="text-2xl font-semibold mb-3">Visi Kami</h3>
                <p class="text-gray-600">Menjadi mitra manufaktur paling tepercaya dan inovatif di tingkat global, yang dikenal karena kualitas tanpa kompromi dan kepuasan pelanggan yang luar biasa.</p>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1521737852577-6848d81b952a?q=80&w=2070&auto=format&fit=crop" alt="Tim Gridtech" class="rounded-lg shadow-xl">
            </div>
        </div>
    </div>
</section>
@endsection