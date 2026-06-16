@extends('layouts.app')

@section('title', 'Skills')

@section('content')

<section class="container mx-auto px-6 py-16">

    <!-- Header -->
    <div
        class="text-center mb-20"
        data-aos="fade-down"
    >

        <span class="uppercase tracking-[4px] text-blue-400 text-sm">
            Expertise
        </span>

        <h1 class="text-5xl md:text-6xl font-bold mt-4">
            Skills & Technologies
        </h1>

        <div class="w-32 h-1 bg-blue-500 mx-auto rounded-full mt-5"></div>

        <p class="text-slate-400 mt-6 max-w-2xl mx-auto">
            Berbagai teknologi, bahasa pemrograman, framework,
            dan tools yang saya gunakan.
        </p>

    </div>

    <!-- Statistik -->
    <div class="grid md:grid-cols-4 gap-6 mb-20">

        <div class="bg-white/5 border border-white/10 rounded-3xl p-8 text-center"
            data-aos="zoom-in" data-aos-delay="100">
            <h3 class="text-4xl font-bold text-blue-400">6+</h3>
            <p class="text-slate-400 mt-2">Bahasa Pemrograman</p>
        </div>

        <div class="bg-white/5 border border-white/10 rounded-3xl p-8 text-center"
            data-aos="zoom-in" data-aos-delay="200">
            <h3 class="text-4xl font-bold text-purple-400">8+</h3>
            <p class="text-slate-400 mt-2">Framework & Teknologi</p>
        </div>

        <div class="bg-white/5 border border-white/10 rounded-3xl p-8 text-center"
            data-aos="zoom-in" data-aos-delay="300">
            <h3 class="text-4xl font-bold text-cyan-400">8+</h3>
            <p class="text-slate-400 mt-2">Tools</p>
        </div>

        <div class="bg-white/5 border border-white/10 rounded-3xl p-8 text-center"
            data-aos="zoom-in" data-aos-delay="400">
            <h3 class="text-4xl font-bold text-green-400">4+</h3>
            <p class="text-slate-400 mt-2">Projects</p>
        </div>

    </div>

    <!-- Programming Languages -->
    <div class="mb-20">

        <h2 class="text-3xl font-bold mb-8 text-blue-400" data-aos="fade-right">
            Bahasa Pemrograman
        </h2>

        <div class="grid md:grid-cols-3 gap-6">

            @foreach([
                ['PHP','90%'],
                ['JavaScript','85%'],
                ['Python','80%'],
                ['Java','75%'],
                ['C++','70%'],
                ['Dart','80%']
            ] as $index => $skill)

            <div
                class="bg-slate-900 rounded-3xl p-6 hover:-translate-y-2 transition"
                data-aos="fade-up"
                data-aos-delay="{{ ($index+1)*100 }}"
            >

                <h3 class="font-bold text-xl mb-4">
                    {{ $skill[0] }}
                </h3>

                <div class="w-full bg-slate-700 rounded-full h-3">

                    <div
                        class="bg-blue-500 h-3 rounded-full"
                        style="width: {{ $skill[1] }}">
                    </div>

                </div>

                <p class="mt-3 text-slate-400">
                    {{ $skill[1] }}
                </p>

            </div>

            @endforeach

        </div>

    </div>

    <!-- Framework -->
    <div class="mb-20" data-aos="fade-left">

        <h2 class="text-3xl font-bold mb-8 text-purple-400">
            Framework & Teknologi
        </h2>

        <div class="flex flex-wrap gap-4">

            @foreach([
                'Laravel',
                'Flutter',
                'Node.js',
                'MySQL',
                'REST API',
                'IoT',
                'Cloud Computing',
                'Tailwind CSS'
            ] as $item)

            <span class="bg-purple-500/20 text-purple-300 px-5 py-3 rounded-full">
                {{ $item }}
            </span>

            @endforeach

        </div>

    </div>

    <!-- Tools -->
    <div class="mb-20">

        <h2 class="text-3xl font-bold mb-8 text-green-400">
            Tools & Platform
        </h2>

        <div class="grid md:grid-cols-4 gap-6">

            @foreach([
                'GitHub',
                'VS Code',
                'Figma',
                'Linux',
                'Wireshark',
                'Arduino IDE',
                'Postman',
                'MySQL Workbench'
            ] as $index => $tool)

            <div
                class="bg-slate-900 rounded-3xl p-6 text-center hover:-translate-y-2 transition"
                data-aos="zoom-in"
                data-aos-delay="{{ ($index+1)*100 }}"
            >
                {{ $tool }}
            </div>

            @endforeach

        </div>

    </div>

</section>

@endsection