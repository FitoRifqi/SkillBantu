@extends('layouts.app')

@section('title', 'Home - Platform Micro-Volunteering & Gig Economy')

@section('content')
<!-- Hero Section - Gradient dari dark ke medium -->
<section class="bg-gradient-skillbantu text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-4">
                    Berkontribusi untuk Sesama, <br>
                    <span class="text-skillbantu-soft">Dapatkan Penghasilan</span>
                </h1>
                <p class="text-lg mb-8 opacity-90">
                    SkillBantu adalah platform micro-volunteering dan gig economy yang menghubungkan
                    relawan dengan peluang berkontribusi sambil mendapatkan penghasilan tambahan.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#"
                        class="bg-white text-skillbantu-dark px-6 py-3 rounded-full font-semibold hover:bg-skillbantu-soft transition duration-300 text-center">
                        Mulai Sekarang
                    </a>
                    <a href="{{ route('fitur') }}"
                        class="border-2 border-white text-white px-6 py-3 rounded-full font-semibold hover:bg-white hover:text-skillbantu-dark transition duration-300 text-center">
                        Lihat Fitur
                    </a>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="flex justify-center">
                    <img src="{{ asset('images/hero.png') }}" alt="Hero Illustration"
                        class="w-full max-w-md lg:max-w-lg xl:max-w-xl">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-3xl md:text-4xl font-bold text-skillbantu-dark">100+</div>
                <div class="text-gray-600 mt-2">Volunteer Aktif</div>
            </div>
            <div>
                <div class="text-3xl md:text-4xl font-bold text-skillbantu-dark">20+</div>
                <div class="text-gray-600 mt-2">Proyek Selesai</div>
            </div>
            <div>
                <div class="text-3xl md:text-4xl font-bold text-skillbantu-dark">Rp 1Jt+</div>
                <div class="text-gray-600 mt-2">Penghasilan Tersalurkan</div>
            </div>
            <div>
                <div class="text-3xl md:text-4xl font-bold text-skillbantu-dark">10+</div>
                <div class="text-gray-600 mt-2">Mitra Kerja Sama</div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-16 bg-skillbantu-soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Layanan Unggulan SkillBantu</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Berbagai layanan yang bisa Anda akses sebagai volunteer atau mitra
            </p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="w-16 h-16 bg-skillbantu-light rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-hands-helping text-2xl text-skillbantu-dark"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Micro-Volunteering</h3>
                <p class="text-gray-600">
                    Berkontribusi dalam tugas-tugas kecil yang berdampak besar, fleksibel sesuai waktu luang Anda.
                </p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="w-16 h-16 bg-skillbantu-light rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-briefcase text-2xl text-skillbantu-dark"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Gig Economy</h3>
                <p class="text-gray-600">
                    Dapatkan penghasilan dari keahlian Anda melalui proyek-proyek lepas yang tersedia.
                </p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="w-16 h-16 bg-skillbantu-light rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-chalkboard-user text-2xl text-skillbantu-dark"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Skill Development</h3>
                <p class="text-gray-600">
                    Tingkatkan kemampuan Anda melalui pelatihan dan workshop yang tersedia secara gratis.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-skillbantu-dark">
    <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Siap Menjadi Bagian dari SkillBantu?</h2>
        <p class="text-white opacity-90 mb-8">Bergabunglah bersama ribuan volunteer dan mitra yang sudah berkontribusi
        </p>
        <a href="#"
            class="bg-white text-skillbantu-dark px-8 py-3 rounded-full font-semibold hover:bg-skillbantu-soft transition duration-300 inline-block">
            Daftar Sekarang Gratis
        </a>
    </div>
</section>
@endsection