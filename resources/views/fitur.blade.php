@extends('layouts.app')

@section('title', 'Fitur - SkillBantu')

@section('content')
<!-- Header - Gradient dari dark ke medium -->
<section class="bg-gradient-skillbantu text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Fitur Unggulan SkillBantu</h1>
        <p class="text-xl opacity-90 max-w-3xl mx-auto">
            Kami menyediakan berbagai fitur untuk memudahkan Anda berkontribusi dan mendapatkan penghasilan
        </p>
    </div>
</section>

<!-- Features Grid -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12">
            <div class="flex gap-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-skillbantu-light rounded-lg flex items-center justify-center">
                        <i class="fas fa-search text-skillbantu-dark text-xl"></i>
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-semibold mb-2">Pencarian Proyek Mudah</h3>
                    <p class="text-gray-600">Temukan proyek volunteering atau gig sesuai dengan keahlian dan minat Anda
                        dengan filter yang lengkap.</p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-skillbantu-light rounded-lg flex items-center justify-center">
                        <i class="fas fa-credit-card text-skillbantu-dark text-xl"></i>
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-semibold mb-2">Pembayaran Aman & Cepat</h3>
                    <p class="text-gray-600">Sistem pembayaran terintegrasi dengan berbagai metode transfer bank dan
                        e-wallet.</p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-skillbantu-light rounded-lg flex items-center justify-center">
                        <i class="fas fa-star text-skillbantu-dark text-xl"></i>
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-semibold mb-2">Rating & Review</h3>
                    <p class="text-gray-600">Bangun reputasi Anda melalui sistem rating dan review dari pengguna lain.
                    </p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-skillbantu-light rounded-lg flex items-center justify-center">
                        <i class="fas fa-chart-line text-skillbantu-dark text-xl"></i>
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-semibold mb-2">Portofolio Digital</h3>
                    <p class="text-gray-600">Tampilkan karya dan pengalaman Anda melalui portofolio digital yang
                        terintegrasi.</p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-skillbantu-light rounded-lg flex items-center justify-center">
                        <i class="fas fa-comments text-skillbantu-dark text-xl"></i>
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-semibold mb-2">Chat Real-time</h3>
                    <p class="text-gray-600">Komunikasi langsung dengan mitra atau relawan melalui fitur chat real-time.
                    </p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-skillbantu-light rounded-lg flex items-center justify-center">
                        <i class="fas fa-certificate text-skillbantu-dark text-xl"></i>
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-semibold mb-2">Sertifikat Digital</h3>
                    <p class="text-gray-600">Dapatkan sertifikat digital setelah menyelesaikan proyek volunteering
                        sebagai bukti kontribusi.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-16 bg-skillbantu-soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Cara Kerja SkillBantu</h2>
            <p class="text-gray-600">Ikuti 4 langkah mudah untuk mulai berkontribusi</p>
        </div>
        <div class="grid md:grid-cols-4 gap-8">
            <div class="text-center">
                <div
                    class="w-20 h-20 bg-skillbantu-dark text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                    1</div>
                <h3 class="font-semibold text-lg mb-2">Daftar Akun</h3>
                <p class="text-gray-600 text-sm">Registrasi gratis dengan email atau akun Google</p>
            </div>
            <div class="text-center">
                <div
                    class="w-20 h-20 bg-skillbantu-dark text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                    2</div>
                <h3 class="font-semibold text-lg mb-2">Lengkapi Profil</h3>
                <p class="text-gray-600 text-sm">Isi data diri dan keahlian yang Anda miliki</p>
            </div>
            <div class="text-center">
                <div
                    class="w-20 h-20 bg-skillbantu-dark text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                    3</div>
                <h3 class="font-semibold text-lg mb-2">Pilih Proyek</h3>
                <p class="text-gray-600 text-sm">Temukan proyek volunteering atau gig yang sesuai</p>
            </div>
            <div class="text-center">
                <div
                    class="w-20 h-20 bg-skillbantu-dark text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                    4</div>
                <h3 class="font-semibold text-lg mb-2">Mulai Berkontribusi</h3>
                <p class="text-gray-600 text-sm">Kerjakan proyek dan dapatkan penghasilan</p>
            </div>
        </div>
    </div>
</section>
@endsection