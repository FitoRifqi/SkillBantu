@extends('layouts.app')

@section('title', 'Kontak - SkillBantu')

@section('content')
<!-- Header - Gradient dengan warna palet Anda -->
<section class="bg-gradient-skillbantu text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Hubungi Kami</h1>
        <p class="text-xl opacity-90 max-w-3xl mx-auto">
            Ada pertanyaan atau ingin bekerja sama? Tim kami siap membantu Anda
        </p>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Informasi Kontak</h2>
                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div
                            class="w-12 h-12 bg-skillbantu-light rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-skillbantu-dark text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">Alamat</h3>
                            <p class="text-gray-600">Kos As 19, Tumenggungan, Lamongan, Jawa Timur
                                12345</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-12 h-12 bg-skillbantu-light rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone-alt text-skillbantu-dark text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">Telepon</h3>
                            <p class="text-gray-600">+62 812 3456 7890</p>
                            <p class="text-gray-600">+62 21 1234 5678</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-12 h-12 bg-skillbantu-light rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-skillbantu-dark text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">Email</h3>
                            <p class="text-gray-600">info@skillbantu.com</p>
                            <p class="text-gray-600">support@skillbantu.com</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-12 h-12 bg-skillbantu-light rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-skillbantu-dark text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">Jam Operasional</h3>
                            <p class="text-gray-600">Senin - Jumat: 09.00 - 17.00 WIB</p>
                            <p class="text-gray-600">Sabtu & Minggu: Tutup</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <h3 class="font-semibold text-lg mb-4">Ikuti Kami</h3>
                    <div class="flex space-x-4">
                        <a href="#"
                            class="w-10 h-10 bg-skillbantu-light rounded-full flex items-center justify-center hover:bg-skillbantu-dark transition duration-300 group">
                            <i class="fab fa-facebook-f text-skillbantu-dark group-hover:text-white"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-skillbantu-light rounded-full flex items-center justify-center hover:bg-skillbantu-dark transition duration-300 group">
                            <i class="fab fa-twitter text-skillbantu-dark group-hover:text-white"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-skillbantu-light rounded-full flex items-center justify-center hover:bg-skillbantu-dark transition duration-300 group">
                            <i class="fab fa-instagram text-skillbantu-dark group-hover:text-white"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-skillbantu-light rounded-full flex items-center justify-center hover:bg-skillbantu-dark transition duration-300 group">
                            <i class="fab fa-linkedin-in text-skillbantu-dark group-hover:text-white"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Kirim Pesan</h2>
                <form action="#" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skillbantu-dark focus:border-transparent"
                            placeholder="Masukkan nama Anda">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Email</label>
                        <input type="email" name="email"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skillbantu-dark focus:border-transparent"
                            placeholder="Masukkan email Anda">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Subjek</label>
                        <input type="text" name="subject"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skillbantu-dark focus:border-transparent"
                            placeholder="Subjek pesan">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Pesan</label>
                        <textarea name="message" rows="5"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skillbantu-dark focus:border-transparent"
                            placeholder="Tulis pesan Anda..."></textarea>
                    </div>
                    <button type="submit"
                        class="bg-skillbantu-dark text-white px-6 py-3 rounded-lg font-semibold hover:bg-skillbantu-medium transition duration-300 w-full">
                        <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection