@extends('layouts.app')

@section('title', 'Education')

@section('content')

<section
    class="relative min-h-screen overflow-hidden">

    <!-- Background -->
    <img
        src="{{ asset('images/telkom-bg.jpg') }}"
        alt="Telkom University"
        class="absolute inset-0 w-full h-full object-cover"
    >

    <!-- Overlay -->
    <div class="absolute inset-0 bg-slate-950/40"></div>

    <!-- Content -->
    <div class="relative z-10 container mx-auto px-6 py-16">

        <!-- Header -->
        <div
            class="text-center mb-16"
            data-aos="fade-down"
        >

            <h1 class="text-5xl md:text-6xl font-bold mb-4">
                Education
            </h1>

            <div class="w-32 h-1 bg-blue-500 mx-auto rounded-full"></div>

        </div>

        <!-- Card -->
        <div
            class="max-w-5xl mx-auto"
            data-aos="zoom-in"
        >

            <div class="bg-slate-900/75 backdrop-blur-md rounded-3xl overflow-hidden shadow-2xl border border-white/10">

                <div class="h-2 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500"></div>

                <div class="p-10">

                    <div class="flex flex-col md:flex-row justify-between items-center gap-8">

                        <div data-aos="fade-right">

                            <h2 class="text-4xl font-bold text-blue-400">
                                Telkom University
                            </h2>

                            <p class="text-slate-300 text-xl mt-3">
                                Sarjana Teknologi Informasi
                            </p>

                            <p class="text-slate-400 mt-2">
                                2023 - 2027
                            </p>

                        </div>

                        <div
                            class="bg-blue-500/20 border border-blue-500 px-8 py-5 rounded-2xl text-center"
                            data-aos="fade-left"
                        >

                            <h3 class="text-4xl font-bold text-blue-400">
                                3.41
                            </h3>

                            <p class="text-slate-300">
                                IPK
                            </p>

                        </div>

                    </div>

                    <div
                        class="mt-12"
                        data-aos="fade-up"
                        data-aos-delay="200"
                    >

                        <h3 class="text-xl font-semibold mb-5">
                            Bidang Minat
                        </h3>

                        <div class="flex flex-wrap gap-3">

                            <span class="bg-blue-500/20 text-blue-300 px-4 py-2 rounded-full">
                                Web Development
                            </span>

                            <span class="bg-purple-500/20 text-purple-300 px-4 py-2 rounded-full">
                                Cloud Computing
                            </span>

                            <span class="bg-cyan-500/20 text-cyan-300 px-4 py-2 rounded-full">
                                Internet of Things
                            </span>

                            <span class="bg-pink-500/20 text-pink-300 px-4 py-2 rounded-full">
                                UI/UX Design
                            </span>

                        </div>

                    </div>

                    <div
                        class="mt-10"
                        data-aos="fade-up"
                        data-aos-delay="300"
                    >

                        <p class="text-slate-300 leading-8">
                            Saat ini menempuh pendidikan di Program Studi
                            Teknologi Informasi Universitas Telkom dengan fokus
                            pada pengembangan perangkat lunak, pengembangan web,
                            Internet of Things (IoT), Cloud Computing,
                            serta desain antarmuka dan pengalaman pengguna.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection