<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mochamad Zhielton Akbar')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white min-h-screen">

    <!-- Navbar -->
    <nav class="fixed top-0 w-full bg-slate-950/90 backdrop-blur-md border-b border-slate-800 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">

            <!-- Logo -->
            <a href="/"
               class="font-bold text-xl text-blue-400 hover:text-blue-300 transition duration-300">
                asalwayszilooo
            </a>

            <!-- Menu -->
            <div class="space-x-8 hidden md:flex items-center text-sm font-medium">

                <a href="/"
                   class="{{ Request::is('/') ? 'text-blue-400 border-b-2 border-blue-400 pb-1' : 'text-slate-300 hover:text-blue-400' }} transition duration-300">
                    Home
                </a>

                <a href="/about"
                   class="{{ Request::is('about') ? 'text-blue-400 border-b-2 border-blue-400 pb-1' : 'text-slate-300 hover:text-blue-400' }} transition duration-300">
                    About
                </a>

                <a href="/education"
                   class="{{ Request::is('education') ? 'text-blue-400 border-b-2 border-blue-400 pb-1' : 'text-slate-300 hover:text-blue-400' }} transition duration-300">
                    Education
                </a>

                <a href="/organization"
                   class="{{ Request::is('organization') ? 'text-blue-400 border-b-2 border-blue-400 pb-1' : 'text-slate-300 hover:text-blue-400' }} transition duration-300">
                    Organization
                </a>

                <a href="/skills"
                   class="{{ Request::is('skills') ? 'text-blue-400 border-b-2 border-blue-400 pb-1' : 'text-slate-300 hover:text-blue-400' }} transition duration-300">
                    Skills
                </a>

                <a href="/projects"
                   class="{{ Request::is('projects') ? 'text-blue-400 border-b-2 border-blue-400 pb-1' : 'text-slate-300 hover:text-blue-400' }} transition duration-300">
                    Projects
                </a>

                <a href="/contact"
                   class="{{ Request::is('contact') ? 'text-blue-400 border-b-2 border-blue-400 pb-1' : 'text-slate-300 hover:text-blue-400' }} transition duration-300">
                    Contact
                </a>

            </div>

        </div>
    </nav>

    <!-- Content -->
    <main class="pt-28">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 py-8 text-center text-slate-500 mt-20">
        <p>
            © 2026 Mochamad Zhielton Akbar. All Rights Reserved.
        </p>
    </footer>

</body>
</html>