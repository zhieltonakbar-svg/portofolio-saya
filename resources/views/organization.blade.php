@extends('layouts.app')

@section('title', 'Organization Experience')

@section('content')

<section class="container mx-auto px-6 py-10">

    <!-- Header -->
    <div
        class="text-center mb-16"
        data-aos="fade-down"
    >

        <h1 class="text-5xl md:text-6xl font-bold mb-4">
            Organization Experience
        </h1>

        <div class="w-32 h-1 bg-blue-500 mx-auto rounded-full"></div>

    </div>

    <div class="max-w-6xl mx-auto space-y-12">

        <!-- HMTI -->
        <div
            data-aos="fade-up"
            data-aos-delay="100"
            class="bg-slate-900 rounded-3xl overflow-hidden shadow-2xl hover:scale-[1.01] transition duration-300"
        >

            <img
                src="{{ asset('images/hmti.jpeg') }}"
                alt="HMTI"
                class="w-full h-[450px] object-contain bg-slate-950"
            >

            <div class="p-8">

                <span class="bg-blue-500/20 text-blue-300 px-4 py-2 rounded-full text-sm">
                    Maret 2026 - Sekarang
                </span>

                <h2 class="text-3xl font-bold mt-5">
                    Kepala Bidang Kaderisasi
                </h2>

                <p class="text-blue-400 text-lg mt-2">
                    Himpunan Mahasiswa Teknologi Informasi (HMTI)
                </p>

                <p class="text-slate-300 leading-8 mt-5">
                    Bertanggung jawab dalam merancang dan mengimplementasikan
                    program kaderisasi PROXIMITI guna meningkatkan kualitas
                    dan kompetensi anggota serta membangun budaya organisasi
                    yang berkelanjutan.
                </p>

            </div>

        </div>

        <!-- UKM BAND -->
        <div
            data-aos="fade-up"
            data-aos-delay="200"
            class="bg-slate-900 rounded-3xl overflow-hidden shadow-2xl hover:scale-[1.01] transition duration-300"
        >

            <img
                src="{{ asset('images/band.jpeg') }}"
                alt="Band"
                class="w-full h-[450px] object-contain bg-slate-950"
            >

            <div class="p-8">

                <span class="bg-purple-500/20 text-purple-300 px-4 py-2 rounded-full text-sm">
                    Desember 2025 - Sekarang
                </span>

                <h2 class="text-3xl font-bold mt-5">
                    Staf Ahli Divisi Sumber Daya Manusia
                </h2>

                <p class="text-purple-400 text-lg mt-2">
                    Unit Kegiatan Mahasiswa Band
                </p>

                <p class="text-slate-300 leading-8 mt-5">
                    Mendukung pengelolaan sumber daya manusia organisasi,
                    meningkatkan keterlibatan anggota, serta berkontribusi
                    dalam berbagai kegiatan dan event musik kampus.
                </p>

            </div>

        </div>

        <!-- PROXIMITI -->
        <div
            data-aos="fade-up"
            data-aos-delay="300"
            class="bg-slate-900 rounded-3xl overflow-hidden shadow-2xl hover:scale-[1.01] transition duration-300"
        >

            <img
                src="{{ asset('images/proximiti.jpeg') }}"
                alt="PROXIMITI"
                class="w-full h-[450px] object-contain bg-slate-950"
            >

            <div class="p-8">

                <span class="bg-cyan-500/20 text-cyan-300 px-4 py-2 rounded-full text-sm">
                    September 2025 - Desember 2025
                </span>

                <h2 class="text-3xl font-bold mt-5">
                    Panitia Divisi Logistik
                </h2>

                <p class="text-cyan-400 text-lg mt-2">
                    PROXIMITI
                </p>

                <p class="text-slate-300 leading-8 mt-5">
                    Bertanggung jawab terhadap pengelolaan kebutuhan logistik,
                    distribusi perlengkapan kegiatan, serta memastikan seluruh
                    kebutuhan acara tersedia tepat waktu.
                </p>

            </div>

        </div>

        <!-- RAWVOLUTION -->
        <div
            data-aos="fade-up"
            data-aos-delay="400"
            class="bg-slate-900 rounded-3xl overflow-hidden shadow-2xl hover:scale-[1.01] transition duration-300"
        >

            <img
                src="{{ asset('images/rawvolution.jpeg') }}"
                alt="RAWVOLUTION"
                class="w-full h-[450px] object-contain bg-slate-950"
            >

            <div class="p-8">

                <span class="bg-pink-500/20 text-pink-300 px-4 py-2 rounded-full text-sm">
                    April 2025 - Mei 2025
                </span>

                <h2 class="text-3xl font-bold mt-5">
                    Panitia Divisi Hubungan Masyarakat
                </h2>

                <p class="text-pink-400 text-lg mt-2">
                    RAWVOLUTION
                </p>

                <p class="text-slate-300 leading-8 mt-5">
                    Mengelola komunikasi eksternal, publikasi acara,
                    menjalin hubungan dengan pihak terkait, serta
                    mendukung branding dan promosi kegiatan.
                </p>

            </div>

        </div>

    </div>

</section>

@endsection