@extends('layouts.app')

@section('title', 'Tentang - SkillBantu')

@section('content')
<!-- Header - Gradient dari dark ke medium -->
<section class="bg-gradient-skillbantu text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Tentang SkillBantu</h1>
        <p class="text-xl opacity-90 max-w-3xl mx-auto">
            Mengubah potensi menjadi kontribusi nyata bagi masyarakat
        </p>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12">
            <div class="bg-skillbantu-soft p-8 rounded-2xl">
                <div class="w-16 h-16 bg-skillbantu-dark rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-eye text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Visi</h3>
                <p class="text-gray-700 text-lg">
                    Menjadi platform terdepan di Indonesia yang menghubungkan semangat berbagi dengan peluang ekonomi
                    melalui ekosistem micro-volunteering dan gig economy yang inklusif.
                </p>
            </div>
            <div class="bg-skillbantu-soft p-8 rounded-2xl">
                <div class="w-16 h-16 bg-skillbantu-dark rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-bullseye text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Misi</h3>
                <ul class="space-y-3 text-gray-700">
                    <li><i class="fas fa-check-circle text-skillbantu-dark mr-2"></i> Memudahkan akses peluang
                        volunteering bagi masyarakat</li>
                    <li><i class="fas fa-check-circle text-skillbantu-dark mr-2"></i> Memberdayakan talenta lokal
                        melalui proyek gig economy</li>
                    <li><i class="fas fa-check-circle text-skillbantu-dark mr-2"></i> Membangun ekosistem kolaborasi
                        yang berkelanjutan</li>
                    <li><i class="fas fa-check-circle text-skillbantu-dark mr-2"></i> Menciptakan dampak sosial positif
                        bagi masyarakat luas</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Story -->
<section class="py-16 bg-skillbantu-soft">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Cerita Kami</h2>
        <div class="relative">
            <i class="fas fa-quote-left text-4xl text-skillbantu-light absolute -top-4 -left-4"></i>
            <p class="text-gray-700 text-lg leading-relaxed px-8">
                SkillBantu lahir dari keprihatinan melihat banyaknya potensi yang belum tersalurkan.
                Kami percaya setiap orang memiliki keahlian yang dapat bermanfaat bagi sesama.
                Dengan menghubungkan relawan dan peluang micro-volunteering serta gig economy,
                kami ingin menciptakan ekosistem di mana berbagi bukan hanya memberi dampak sosial,
                tetapi juga membuka peluang ekonomi bagi semua pihak.
            </p>
            <i class="fas fa-quote-right text-4xl text-skillbantu-light absolute -bottom-4 -right-4"></i>
        </div>
        <div class="mt-8">
            <p class="font-semibold text-gray-800">Tim SkillBantu</p>
            <p class="text-gray-500">Sejak 2026</p>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Tim Penggerak</h2>
            <p class="text-gray-600">Orang-orang di balik SkillBantu yang berdedikasi</p>
        </div>
        <div class="grid md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-32 h-32 bg-skillbantu-light rounded-full mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-user-circle text-6xl text-skillbantu-dark"></i>
                </div>
                <h4 class="font-semibold">Fito Rifqi</h4>
                <p class="text-gray-500 text-sm">Founder 1</p>
            </div>
            <div class="text-center">
                <div class="w-32 h-32 bg-skillbantu-light rounded-full mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-user-circle text-6xl text-skillbantu-dark"></i>
                </div>
                <h4 class="font-semibold">Abdullah Husaini</h4>
                <p class="text-gray-500 text-sm">Founder 2</p>
            </div>
            <div class="text-center">
                <div class="w-32 h-32 bg-skillbantu-light rounded-full mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-user-circle text-6xl text-skillbantu-dark"></i>
                </div>
                <h4 class="font-semibold">Pius Hari Purba</h4>
                <p class="text-gray-500 text-sm">Founder 3</p>
            </div>
            <div class="text-center">
                <div class="w-32 h-32 bg-skillbantu-light rounded-full mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-user-circle text-6xl text-skillbantu-dark"></i>
                </div>
                <h4 class="font-semibold">Brayen Prastio</h4>
                <p class="text-gray-500 text-sm">Founder 4</p>
            </div>
        </div>
    </div>
</section>
@endsection