@extends('layouts.app')

@section('title', 'Contact')

@section('content')

<section class="container mx-auto px-6 py-12">

    <!-- Header -->
    <div
        class="text-center mb-20"
        data-aos="fade-down"
    >

        <span class="uppercase tracking-[4px] text-blue-400 text-sm">
            Contact
        </span>

        <h1 class="text-5xl md:text-6xl font-bold mt-4">
            Hubungi Saya
        </h1>

        <div class="w-32 h-1 bg-blue-500 mx-auto rounded-full mt-5"></div>

        <p class="text-slate-400 text-lg max-w-3xl mx-auto mt-6">
            Terima kasih telah mengunjungi portofolio saya. Jangan ragu
            untuk menghubungi saya apabila ingin berdiskusi, berkolaborasi,
            atau mengetahui lebih lanjut mengenai pengalaman dan proyek
            yang pernah saya kerjakan.
        </p>

    </div>

    <!-- Main Card -->
    <div
        class="max-w-5xl mx-auto"
        data-aos="zoom-in"
    >

        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-10 shadow-2xl">

            <div class="grid md:grid-cols-2 gap-12 items-center">

                <!-- Profil -->
                <div
                    class="text-center md:text-left"
                    data-aos="fade-right"
                >

                    <img
                        src="{{ asset('images/profile.jpeg') }}"
                        alt="Profile"
                        class="w-44 h-44 rounded-full object-cover border-4 border-blue-500 shadow-[0_0_30px_rgba(59,130,246,0.4)] mx-auto md:mx-0 mb-6 hover:scale-105 transition duration-300"
                    >

                    <h2 class="text-4xl font-bold leading-tight">
                        Mochamad Zhielton Akbar
                    </h2>

                    <p class="text-slate-400 mt-3 text-lg">
                        Mahasiswa Teknologi Informasi
                    </p>

                    <p class="text-blue-400 font-medium">
                        Telkom University
                    </p>

                    <div class="mt-6 h-1 w-24 bg-blue-500 rounded-full mx-auto md:mx-0"></div>

                    <p class="text-slate-400 mt-6 leading-8">
                        Terbuka untuk kesempatan magang, kolaborasi proyek,
                        diskusi teknologi, maupun pengembangan solusi digital
                        berbasis Web Development, IoT, dan UI/UX Design.
                    </p>

                </div>

                <!-- Informasi Kontak -->
                <div class="space-y-5">

                    <div
                        class="bg-slate-800 rounded-2xl p-5 hover:bg-slate-700 transition"
                        data-aos="fade-left"
                        data-aos-delay="100"
                    >
                        <p class="text-slate-400 text-sm mb-2">
                            📧 Email
                        </p>

                        <p class="font-semibold text-lg">
                            zhielton.akbar@gmail.com
                        </p>
                    </div>

                    <div
                        class="bg-slate-800 rounded-2xl p-5 hover:bg-slate-700 transition"
                        data-aos="fade-left"
                        data-aos-delay="200"
                    >
                        <p class="text-slate-400 text-sm mb-2">
                            📱 Nomor Telepon
                        </p>

                        <p class="font-semibold text-lg">
                            +62 822-3585-3255
                        </p>
                    </div>

                    <div
                        class="bg-slate-800 rounded-2xl p-5 hover:bg-slate-700 transition"
                        data-aos="fade-left"
                        data-aos-delay="300"
                    >
                        <p class="text-slate-400 text-sm mb-2">
                            📍 Lokasi
                        </p>

                        <p class="font-semibold text-lg">
                            Bandung, Indonesia
                        </p>
                    </div>

                    <div
                        class="bg-slate-800 rounded-2xl p-5 hover:bg-slate-700 transition"
                        data-aos="fade-left"
                        data-aos-delay="400"
                    >
                        <p class="text-slate-400 text-sm mb-2">
                            💼 LinkedIn
                        </p>

                        <a
                            href="https://linkedin.com/in/mochamad-zhielton-akbar"
                            target="_blank"
                            class="font-semibold text-lg text-blue-400 hover:text-blue-300 transition"
                        >
                            linkedin.com/in/mochamad-zhielton-akbar
                        </a>
                    </div>

                    <div
                        class="bg-slate-800 rounded-2xl p-5 hover:bg-slate-700 transition"
                        data-aos="fade-left"
                        data-aos-delay="500"
                    >
                        <p class="text-slate-400 text-sm mb-2">
                            🚀 Bidang Minat
                        </p>

                        <p class="font-semibold text-lg">
                            Web Development • IoT • UI/UX Design
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection