@extends('layouts.app')

@section('title', 'About Me')

@section('content')

<section class="container mx-auto px-6 py-16">

    <!-- Header -->
    <div
        class="text-center mb-20"
        data-aos="fade-down">

        <span class="text-blue-400 uppercase tracking-[4px] text-sm">
            Introduction
        </span>

        <h1 class="text-5xl md:text-6xl font-bold mt-4">
            About Zilooo
        </h1>

        <div class="w-32 h-1 bg-blue-500 mx-auto rounded-full mt-5"></div>

    </div>

    <!-- Main Content -->
    <div class="grid lg:grid-cols-2 gap-16 items-center">

        <!-- Profile Image -->
        <div
            class="flex justify-center"
            data-aos="zoom-in-right">

            <div class="relative">

                <div class="absolute inset-0 bg-blue-500/20 blur-3xl rounded-full"></div>

                <img
                    src="{{ asset('images/profile.jpeg') }}"
                    alt="Zhielton"
                    class="relative w-80 h-80 md:w-96 md:h-96 object-cover rounded-3xl border-4 border-blue-500 shadow-[0_0_40px_rgba(59,130,246,0.4)] hover:scale-105 transition duration-500"
                >

            </div>

        </div>

        <!-- Description -->
        <div
            data-aos="fade-left"
            data-aos-duration="1200">

            <h2 class="text-4xl font-bold text-blue-400 mb-6">
                Halo, this is zilooo
            </h2>

            <p class="text-slate-300 leading-8 text-lg mb-6">
                Saya adalah mahasiswa Teknologi Informasi Universitas Telkom
                yang memiliki minat besar dalam pengembangan teknologi digital,
                khususnya pada bidang Web Development, Internet of Things (IoT),
                Cloud Computing, dan UI/UX Design.
            </p>

            <p class="text-slate-400 leading-8 mb-6">
                Saya menikmati proses membangun solusi yang mampu memberikan
                dampak nyata bagi pengguna. Mulai dari pengembangan aplikasi web
                berbasis Laravel, perancangan antarmuka pengguna yang intuitif,
                hingga pengembangan sistem IoT yang terintegrasi.
            </p>

            <p class="text-slate-400 leading-8">
                Selain aktif di bidang teknologi, saya juga terlibat dalam
                berbagai organisasi kemahasiswaan yang membantu saya mengembangkan
                kemampuan kepemimpinan, komunikasi, kerja sama tim,
                dan manajemen proyek.
            </p>

        </div>

    </div>

    <!-- Statistics -->
    <div class="grid md:grid-cols-3 gap-6 mt-24">

        <!-- IPK -->
        <div
            data-aos="flip-left"
            class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8 text-center hover:-translate-y-3 hover:border-blue-500 transition duration-300">

            <h3 class="text-4xl font-bold text-blue-400">
                3.41
            </h3>

            <p class="text-slate-400 mt-2">
                IPK
            </p>

        </div>

        <!-- Project -->
        <div
            data-aos="flip-up"
            data-aos-delay="150"
            class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8 text-center hover:-translate-y-3 hover:border-blue-500 transition duration-300">

            <h3 class="text-4xl font-bold text-blue-400">
                4+
            </h3>

            <p class="text-slate-400 mt-2">
                Proyek Selesai
            </p>

        </div>

        <!-- Organisasi -->
        <div
            data-aos="flip-right"
            data-aos-delay="300"
            class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8 text-center hover:-translate-y-3 hover:border-blue-500 transition duration-300">

            <h3 class="text-4xl font-bold text-blue-400">
                4
            </h3>

            <p class="text-slate-400 mt-2">
                Pengalaman Organisasi
            </p>

        </div>

    </div>

    <!-- Personal Statement -->
    <div
        class="mt-20"
        data-aos="fade-up"
        data-aos-duration="1200">

        <div class="bg-gradient-to-r from-blue-500/10 via-slate-900 to-purple-500/10 border border-white/10 rounded-3xl p-10 md:p-12">

            <h2 class="text-3xl font-bold mb-6 text-white">
                Siapa Saya?
            </h2>

            <p class="text-slate-300 leading-8 text-lg">
                Saya percaya bahwa teknologi bukan hanya tentang menulis kode,
                tetapi juga tentang menciptakan solusi yang memberikan manfaat
                bagi banyak orang. Karena itu, saya terus mengembangkan kemampuan
                dalam bidang Web Development, Cloud Computing, Internet of Things,
                dan Software Engineering sambil aktif berkontribusi dalam berbagai
                organisasi serta proyek pengembangan teknologi.
            </p>

        </div>

    </div>

    <!-- Personal Info -->
    <div
        class="grid md:grid-cols-4 gap-6 mt-16"
        data-aos="fade-up">

        <div class="bg-slate-900 rounded-2xl p-6 text-center hover:-translate-y-2 transition duration-300">
            <h3 class="text-blue-400 text-xl mb-2">🎓</h3>
            <p class="text-sm text-slate-400">Universitas</p>
            <p class="font-semibold">Telkom University</p>
        </div>

        <div class="bg-slate-900 rounded-2xl p-6 text-center hover:-translate-y-2 transition duration-300">
            <h3 class="text-blue-400 text-xl mb-2">📍</h3>
            <p class="text-sm text-slate-400">Domisili</p>
            <p class="font-semibold">Bandung</p>
        </div>

        <div class="bg-slate-900 rounded-2xl p-6 text-center hover:-translate-y-2 transition duration-300">
            <h3 class="text-blue-400 text-xl mb-2">💻</h3>
            <p class="text-sm text-slate-400">Fokus</p>
            <p class="font-semibold">Web Developer</p>
        </div>

        <div class="bg-slate-900 rounded-2xl p-6 text-center hover:-translate-y-2 transition duration-300">
            <h3 class="text-blue-400 text-xl mb-2">🚀</h3>
            <p class="text-sm text-slate-400">Minat</p>
            <p class="font-semibold">IoT & UI/UX</p>
        </div>

    </div>

</section>

@endsection