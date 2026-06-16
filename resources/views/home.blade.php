@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- HERO -->
<section
    class="min-h-screen flex items-center justify-center relative bg-cover bg-center"
    style="background-image: url('{{ asset('images/background.jpeg') }}');">

    <div class="absolute inset-0 bg-slate-950/80"></div>

    <div class="absolute top-20 left-20 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-20 w-72 h-72 bg-cyan-500/20 rounded-full blur-3xl"></div>

    <div
        class="text-center relative z-10 px-6"
        data-aos="zoom-in"
        data-aos-duration="1200">

        <img
            src="{{ asset('images/profile.jpeg') }}"
            alt="Profile"
            class="w-56 h-56 rounded-full mx-auto object-cover border-4 border-blue-500 shadow-[0_0_40px_rgba(59,130,246,0.5)]">

        <h1 class="mt-8 text-5xl md:text-7xl font-extrabold bg-gradient-to-r from-white via-blue-300 to-blue-500 bg-clip-text text-transparent">
            Mochamad Zhielton Akbar
        </h1>

        <p class="mt-5 text-xl md:text-2xl text-slate-300">
            Information Technology Student
        </p>

        <p class="mt-3 text-slate-400">
            Web Development • Internet of Things • UI/UX Design
        </p>

        <div class="mt-10 animate-bounce">
            <span class="text-3xl text-blue-400">↓</span>
        </div>

    </div>

</section>

<!-- STATS -->
<section class="py-12">

    <div class="container mx-auto px-6">

        <div
            class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto"
            data-aos="fade-up">

            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-8 text-center">
                <h3 class="text-4xl font-bold text-blue-400">4+</h3>
                <p class="text-slate-400 mt-2">Proyek Selesai</p>
            </div>

            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-8 text-center">
                <h3 class="text-4xl font-bold text-blue-400">4</h3>
                <p class="text-slate-400 mt-2">Pengalaman Organisasi</p>
            </div>

            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-8 text-center">
                <h3 class="text-4xl font-bold text-blue-400">9+</h3>
                <p class="text-slate-400 mt-2">Technical Skills</p>
            </div>

        </div>

    </div>

</section>

<!-- ABOUT -->
<section class="py-28">

    <div class="container mx-auto px-6 max-w-6xl">

        <div
            class="mb-12"
            data-aos="fade-right">

            <span class="uppercase tracking-widest text-blue-400 text-sm">
                Introduction
            </span>

            <h2 class="text-5xl font-bold mt-2">
                About Zilooo
            </h2>

            <div class="w-24 h-1 bg-blue-500 rounded-full mt-4"></div>

        </div>

        <div
            class="grid md:grid-cols-2 gap-8"
            data-aos="fade-up">

            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8">

                <p class="text-slate-300 leading-8">
                    Saya merupakan mahasiswa Teknologi Informasi Universitas Telkom
                    yang memiliki minat pada pengembangan web, Internet of Things (IoT),
                    Cloud Computing, dan UI/UX Design.
                </p>

            </div>

            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8">

                <ul class="space-y-4 text-slate-300">
                    <li>🎓 Telkom University</li>
                    <li>📍 Bandung, Indonesia</li>
                    <li>💻 Web Developer</li>
                    <li>🎨 UI/UX Enthusiast</li>
                </ul>

            </div>

        </div>

        <a href="/about"
           class="inline-block mt-8 px-6 py-3 bg-blue-600 rounded-xl hover:bg-blue-700 transition">
            Lihat Selengkapnya
        </a>

    </div>

</section>

<!-- EDUCATION -->
<section
    class="py-28 bg-slate-900/50"
    data-aos="fade-left">

    <div class="container mx-auto px-6 max-w-6xl">

        <h2 class="text-5xl font-bold mb-12">
            Education
        </h2>

        <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8">

            <h3 class="text-2xl font-bold">
                Telkom University
            </h3>

            <p class="text-blue-400 mt-2">
                Teknologi Informasi
            </p>

            <p class="text-slate-400 mt-2">
                2023 - 2027
            </p>

            <a href="/education"
               class="inline-block mt-6 text-blue-400 hover:text-blue-300">
                Lihat Detail →
            </a>

        </div>

    </div>

</section>

<!-- ORGANIZATION -->
<section class="py-28">

    <div class="container mx-auto px-6 max-w-6xl">

        <h2
            class="text-5xl font-bold mb-12"
            data-aos="fade-right">
            Organization
        </h2>

        <div class="grid md:grid-cols-2 gap-6">

            <div
                class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8 hover:-translate-y-2 transition duration-300"
                data-aos="flip-left">

                <h3 class="font-bold text-xl">
                    Kepala Bidang Kaderisasi
                </h3>

                <p class="text-slate-400 mt-2">
                    Himpunan Mahasiswa Teknologi Informasi
                </p>

            </div>

            <div
                class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8 hover:-translate-y-2 transition duration-300"
                data-aos="flip-right">

                <h3 class="font-bold text-xl">
                    Staf Ahli Divisi Sumber Daya Manusia
                </h3>

                <p class="text-slate-400 mt-2">
                    Unit Kegiatan Mahasiswa Band
                </p>

            </div>

        </div>

        <a href="/organization"
           class="inline-block mt-8 text-blue-400 hover:text-blue-300">
            Lihat Selengkapnya →
        </a>

    </div>

</section>

<!-- SKILLS -->
<section
    class="py-28 bg-slate-900/50"
    data-aos="fade-up">

    <div class="container mx-auto px-6 max-w-6xl">

        <h2 class="text-5xl font-bold mb-12">
            Skills
        </h2>

        <div class="flex flex-wrap gap-4">

            @foreach(['HTML','CSS','JavaScript','PHP','Laravel','MySQL','Java','Python','GitHub'] as $skill)

            <span
                class="px-5 py-3 rounded-full bg-white/5 border border-blue-500/30 hover:border-blue-500 transition"
                data-aos="zoom-in">

                {{ $skill }}

            </span>

            @endforeach

        </div>

        <a href="/skills"
           class="inline-block mt-8 text-blue-400">
            Lihat Detail →
        </a>

    </div>

</section>

<!-- PROJECTS -->
<section class="py-28">

    <div class="container mx-auto px-6 max-w-6xl">

        <h2 class="text-5xl font-bold mb-12">
            Projects
        </h2>

        <div class="grid md:grid-cols-2 gap-8">

            <div
                class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8 hover:-translate-y-2 hover:border-blue-500 transition duration-300"
                data-aos="fade-right">

                <h3 class="font-bold text-2xl">
                    Sistem Rekrutmen Perusahaan
                </h3>

                <p class="text-slate-400 mt-4">
                    Laravel • MySQL
                </p>

            </div>

            <div
                class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8 hover:-translate-y-2 hover:border-blue-500 transition duration-300"
                data-aos="fade-left">

                <h3 class="font-bold text-2xl">
                    BoxBuddy
                </h3>

                <p class="text-slate-400 mt-4">
                    Web Application
                </p>

            </div>

        </div>

        <a href="/projects"
           class="inline-block mt-8 text-blue-400">
            Lihat Detail →
        </a>

    </div>

</section>

<!-- CONTACT -->
<section
    class="py-28 bg-slate-900/50"
    data-aos="zoom-in-up">

    <div class="container mx-auto px-6 max-w-4xl text-center">

        <h2 class="text-5xl font-bold mb-10">
            Let's Connect
        </h2>

        <p class="text-slate-300 text-lg">
            Terbuka untuk kolaborasi, magang, maupun proyek teknologi lainnya.
        </p>

        <div class="mt-8 space-y-3 text-slate-400">
            <p>📧 Zhielton.akbar@gmail.com</p>
            <p>📍 Bandung, Indonesia</p>
        </div>

        <a href="/contact"
           class="inline-block mt-8 px-8 py-3 bg-blue-600 rounded-xl hover:bg-blue-700 transition">
            Contact Me
        </a>

    </div>

</section>

@endsection