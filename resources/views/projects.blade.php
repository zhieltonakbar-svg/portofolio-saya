@extends('layouts.app')

@section('title', 'Projects')

@section('content')

<section class="container mx-auto px-6 py-12">

    <!-- Header -->
    <div
        class="text-center mb-20"
        data-aos="fade-down"
    >

        <span class="uppercase tracking-[4px] text-blue-400 text-sm">
            Portfolio
        </span>

        <h1 class="text-5xl md:text-6xl font-bold mt-4">
            Proyek Saya
        </h1>

        <div class="w-32 h-1 bg-blue-500 mx-auto rounded-full mt-5"></div>

        <p class="text-slate-400 text-lg max-w-3xl mx-auto mt-6">
            Kumpulan proyek yang saya kerjakan selama perkuliahan sebagai
            bentuk pengembangan kemampuan dalam menyelesaikan berbagai
            permasalahan menggunakan teknologi informasi.
        </p>

    </div>

    <!-- Statistik -->
    <div class="grid md:grid-cols-3 gap-6 mb-20">

        <div
            class="bg-slate-900 border border-slate-800 rounded-3xl p-8 text-center"
            data-aos="zoom-in"
            data-aos-delay="100"
        >
            <h3 class="text-4xl font-bold text-blue-400">4+</h3>
            <p class="text-slate-400 mt-2">Proyek Selesai</p>
        </div>

        <div
            class="bg-slate-900 border border-slate-800 rounded-3xl p-8 text-center"
            data-aos="zoom-in"
            data-aos-delay="200"
        >
            <h3 class="text-4xl font-bold text-purple-400">3+</h3>
            <p class="text-slate-400 mt-2">Bidang Teknologi</p>
        </div>

        <div
            class="bg-slate-900 border border-slate-800 rounded-3xl p-8 text-center"
            data-aos="zoom-in"
            data-aos-delay="300"
        >
            <h3 class="text-4xl font-bold text-cyan-400">2025</h3>
            <p class="text-slate-400 mt-2">Tahun Aktif Proyek</p>
        </div>

    </div>

    <!-- Project Grid -->
    <div class="grid md:grid-cols-2 gap-8">

        <!-- Project 1 -->
        <div
            class="bg-slate-900 border border-slate-800 rounded-3xl p-8 hover:border-blue-500 hover:-translate-y-2 transition duration-300"
            data-aos="fade-right"
        >

            <div class="flex justify-between items-center mb-5">

                <span class="text-sm font-medium text-blue-400 bg-blue-500/10 px-3 py-1 rounded-full">
                    Sep 2025 – Des 2025
                </span>

                <span class="text-xs font-semibold text-green-400 bg-green-500/10 px-3 py-1 rounded-full">
                    Selesai
                </span>

            </div>

            <h2 class="text-2xl font-bold mb-4">
                Sistem Jemuran Otomatis Berbasis IoT
            </h2>

            <p class="text-slate-400 leading-relaxed">
                Merancang sistem yang mampu mendeteksi kondisi cuaca secara
                otomatis sehingga jemuran dapat bergerak menyesuaikan
                keadaan lingkungan dan membantu melindungi pakaian dari hujan.
            </p>

        </div>

        <!-- Project 2 -->
        <div
            class="bg-slate-900 border border-slate-800 rounded-3xl p-8 hover:border-purple-500 hover:-translate-y-2 transition duration-300"
            data-aos="fade-left"
        >

            <div class="flex justify-between items-center mb-5">

                <span class="text-sm font-medium text-purple-400 bg-purple-500/10 px-3 py-1 rounded-full">
                    Sep 2025 – Des 2025
                </span>

                <span class="text-xs font-semibold text-green-400 bg-green-500/10 px-3 py-1 rounded-full">
                    Selesai
                </span>

            </div>

            <h2 class="text-2xl font-bold mb-4">
                Smart Production Manager
            </h2>

            <p class="text-slate-400 leading-relaxed">
                Mengembangkan sistem untuk membantu proses pemantauan dan
                pengelolaan kegiatan produksi sehingga informasi dapat
                diakses dengan lebih cepat, terstruktur, dan efisien.
            </p>

        </div>

        <!-- Project 3 -->
        <div
            class="bg-slate-900 border border-slate-800 rounded-3xl p-8 hover:border-cyan-500 hover:-translate-y-2 transition duration-300"
            data-aos="fade-up"
            data-aos-delay="100"
        >

            <div class="flex justify-between items-center mb-5">

                <span class="text-sm font-medium text-cyan-400 bg-cyan-500/10 px-3 py-1 rounded-full">
                    Sep 2025 – Des 2025
                </span>

                <span class="text-xs font-semibold text-green-400 bg-green-500/10 px-3 py-1 rounded-full">
                    Selesai
                </span>

            </div>

            <h2 class="text-2xl font-bold mb-4">
                Sistem Rekrutmen Perusahaan
            </h2>

            <p class="text-slate-400 leading-relaxed">
                Membuat aplikasi yang membantu proses rekrutmen mulai dari
                pendaftaran pelamar hingga pengelolaan data kandidat secara
                lebih terorganisir dan mudah dipantau.
            </p>

        </div>

        <!-- Project 4 -->
        <div
            class="bg-slate-900 border border-slate-800 rounded-3xl p-8 hover:border-pink-500 hover:-translate-y-2 transition duration-300"
            data-aos="fade-up"
            data-aos-delay="200"
        >

            <div class="flex justify-between items-center mb-5">

                <span class="text-sm font-medium text-pink-400 bg-pink-500/10 px-3 py-1 rounded-full">
                    Sep 2025 – Des 2025
                </span>

                <span class="text-xs font-semibold text-green-400 bg-green-500/10 px-3 py-1 rounded-full">
                    Selesai
                </span>

            </div>

            <h2 class="text-2xl font-bold mb-4">
                BoxBuddy
            </h2>

            <p class="text-slate-400 leading-relaxed">
                Mengembangkan aplikasi yang membantu pengguna mengelola dan
                memantau proses pengiriman barang sehingga informasi
                pengiriman dapat diperoleh dengan lebih mudah dan jelas.
            </p>

        </div>

    </div>

</section>

@endsection