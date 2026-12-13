<!DOCTYPE html>
<html lang="en" class="scroll-smooth" x-data="{ selectedProject: null }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aleeverse</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="selection:bg-accent selection:text-canvas bg-surface text-text-main antialiased pb-20 md:pb-0">

    <!-- Navigation Section -->
    <div x-data="{ mobileMenuOpen: false }" class="fixed top-4 md:top-6 left-1/2 -translate-x-1/2 w-[92%] md:w-auto z-50">
        
        <!-- Main Navbar -->
        <nav class="w-full bg-surface/90 backdrop-blur-md neu-pill px-4 py-3 md:px-5 flex items-center justify-between gap-6">
            
            <!-- Kiri: Tombol Hire Me -->
            <a href="#contact" class="bg-accent text-canvas font-medium px-5 py-2 md:py-1.5 rounded-full text-[13px] md:text-[14px] hover:bg-text-main transition-colors neu-btn-accent whitespace-nowrap">
                Hire Me
            </a>
            
            <!-- Kanan (Desktop): Menu Links -->
            <div class="hidden md:flex gap-6">
                <a href="#about" class="text-[14px] text-text-muted hover:text-accent transition-colors">About</a>
                <a href="#skills" class="text-[14px] text-text-muted hover:text-accent transition-colors">Skills</a>
                <a href="#education" class="text-[14px] text-text-muted hover:text-accent transition-colors">Education</a>
                <a href="#projects" class="text-[14px] text-text-muted hover:text-accent transition-colors">Projects</a>
            </div>

            <!-- Kanan (Mobile): Hamburger Button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden flex items-center justify-center w-9 h-9 rounded-full neu-btn text-accent focus:outline-none">
                <i class="fa-solid text-lg" :class="mobileMenuOpen ? 'fa-xmark' : 'fa-bars'"></i>
            </button>
            
        </nav>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             x-cloak
             @click.away="mobileMenuOpen = false"
             class="md:hidden absolute top-[115%] left-0 w-full bg-surface/95 backdrop-blur-md neu-card p-5 flex flex-col gap-4">
             
            <a href="#about" @click="mobileMenuOpen = false" class="flex items-center gap-3 text-[15px] font-medium text-text-main hover:text-accent transition-colors">
                <i class="fa-solid fa-user w-5 text-center text-accent"></i> About
            </a>
            <a href="#skills" @click="mobileMenuOpen = false" class="flex items-center gap-3 text-[15px] font-medium text-text-main hover:text-accent transition-colors">
                <i class="fa-solid fa-layer-group w-5 text-center text-accent"></i> Skills
            </a>
            <a href="#education" @click="mobileMenuOpen = false" class="flex items-center gap-3 text-[15px] font-medium text-text-main hover:text-accent transition-colors">
                <i class="fa-solid fa-graduation-cap w-5 text-center text-accent"></i> Education
            </a>
            <a href="#projects" @click="mobileMenuOpen = false" class="flex items-center gap-3 text-[15px] font-medium text-text-main hover:text-accent transition-colors">
                <i class="fa-solid fa-code w-5 text-center text-accent"></i> Projects
            </a>
        </div>
    </div>

    <!-- Hero Section -->
    <main class="max-w-[1200px] mx-auto px-6 pt-36 md:pt-40 pb-16 flex flex-col lg:flex-row items-center justify-between gap-12 relative overflow-visible">
        
        <!-- Bagian Teks (Diberi z-30 agar selalu di atas tali) -->
        <div class="max-w-[700px] relative z-30 pointer-events-none">
            
            <div class="inline-flex items-center gap-2 neu-pill px-4 py-1.5 mb-8 pointer-events-auto">
                <span class="text-[12px] text-text-muted font-mono">Available for freelance & full-time work</span>
            </div>
            
            <h1 class="text-[42px] sm:text-[56px] md:text-[72px] font-semibold tracking-tight leading-[1.1] mb-6 text-text-main pointer-events-auto">
                Full-Stack <br>
                <span class="text-accent">Web Developer.</span>
            </h1>
            
            <p class="text-[16px] md:text-[20px] text-text-muted leading-relaxed max-w-[600px] mb-10 pointer-events-auto">
                Architecting modern web applications from clean UI to reliable backend.
            </p>

            <div class="flex flex-wrap items-center gap-4 pointer-events-auto">
                <a href="#projects" class="bg-accent text-canvas font-medium px-6 py-3 rounded-xl text-[16px] hover:bg-text-main transition-colors flex items-center gap-2 group neu-btn-accent">
                    Explore Projects <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </a>
                
                <div class="flex items-center gap-3 border-l border-canvas/70 pl-4 ml-2">
                    <a href="https://github.com/alipsaefulloh" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-xl neu-btn flex items-center justify-center text-text-muted hover:text-accent hover:-translate-y-1 transition-all">
                        <i class="fa-brands fa-github text-xl"></i>
                    </a>
                    <a href="https://linkedin.com/in/alipsaefulloh" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-xl neu-btn flex items-center justify-center text-text-muted hover:text-accent hover:-translate-y-1 transition-all">
                        <i class="fa-brands fa-linkedin-in text-xl"></i>
                    </a>
                    <a href="https://instagram.com/aleef.sa" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-xl neu-btn flex items-center justify-center text-text-muted hover:text-accent hover:-translate-y-1 transition-all">
                        <i class="fa-brands fa-instagram text-xl"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Interactive ID Card Container (z-10 di bawah teks) -->
        <div class="relative w-[260px] md:w-[280px] mt-4 lg:mt-0 flex flex-col items-center justify-start flex-shrink-0 z-10" id="id-card-container">
            
            <!-- Paku Gantungan (Khusus Mobile & Tablet, di bawah ikon sosmed) -->
            <div class="lg:hidden absolute top-0 left-1/2 -translate-x-1/2 z-20 w-9 h-9 rounded-full neu-btn flex items-center justify-center pointer-events-none">
                <div class="w-3.5 h-3.5 rounded-full bg-text-main flex items-center justify-center shadow-sm">
                    <div class="w-1 h-1 rounded-full bg-canvas/70 -translate-x-[0.5px] -translate-y-[0.5px]"></div>
                </div>
            </div>

            <!-- SVG Lanyard (Tali) -->
            <svg class="absolute top-0 left-0 w-full h-full pointer-events-none z-[-1] overflow-visible">
                <line id="tali-lanyard" x1="50%" y1="18" x2="50%" y2="80" stroke="#1D4A35" stroke-width="12" stroke-linecap="round" />
                <rect id="klip-besi" x="46%" y="60" width="8%" height="25" rx="3" fill="#DCD9D2" stroke="#1D4A35" stroke-width="2" />
            </svg>

            <!-- Elemen ID Card -->
            <div id="id-card-element" class="relative mt-20 lg:mt-[65px] w-full neu-card rounded-[20px] p-4 cursor-grab touch-none origin-top flex flex-col group overflow-hidden select-none">
                
                <div class="absolute top-0 left-0 w-full h-1/2 bg-gradient-to-b from-canvas/50 to-transparent z-20 pointer-events-none transform -skew-y-6 -translate-y-10"></div>
                <div class="absolute top-3 left-1/2 -translate-x-1/2 w-14 h-3 neu-inset rounded-full z-10"></div>

                <div class="text-center mt-6 mb-3">
                    <p class="text-[10px] font-bold tracking-[0.2em] text-accent uppercase">Developer Pass</p>
                </div>

                <!-- Wrapper Foto (aspect-square agar kotak presisi) -->
                <div class="relative w-full aspect-square rounded-xl neu-inset p-1.5 overflow-hidden mb-4">
                    <img src="<?php echo e(asset('assets/images/alip-profile.jpeg')); ?>" alt="Alip Saefulloh" class="w-full h-full rounded-lg object-cover grayscale-[20%] group-hover:grayscale-0 transition-all duration-500 pointer-events-none" draggable="false">
                </div>

                <!-- Info ID Card -->
                <div class="flex flex-col items-center pb-2">
                    <h2 class="text-[20px] font-bold text-text-main leading-tight mb-1">Alip Saefulloh</h2>
                    <p class="text-[13px] font-medium text-accent">Full-Stack Web Developer</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Sliding Loop Marquee -->
    <div class="w-full neu-inset border-y border-canvas/60 py-4 overflow-hidden whitespace-nowrap relative flex">
        <div class="flex w-max shrink-0 animate-marquee gap-12 pr-12 items-center" style="animation-duration: 38s;">
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-html5 text-lg text-accent"></i> HTML5 & Semantic</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-css3-alt text-lg text-accent"></i> CSS3 & Responsive</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-js text-lg text-accent"></i> JavaScript (ES6+)</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-code text-lg text-accent"></i> TypeScript</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-react text-lg text-accent"></i> React.js & Next.js</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-wind text-lg text-accent"></i> Tailwind CSS</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-node-js text-lg text-accent"></i> Express.js & Prisma ORM</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-laravel text-lg text-accent"></i> PHP & Laravel</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-database text-lg text-accent"></i> PostgreSQL, MySQL & Redis</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-docker text-lg text-accent"></i> Docker & Compose</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-sitemap text-lg text-accent"></i> Clean Architecture & SaaS</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-bolt text-lg text-accent"></i> RESTful API, SSE & Queues</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-git-alt text-lg text-accent"></i> Git & GitHub</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-microchip text-lg text-accent"></i> Groq LLM API & Serverless</span>
            <!-- Duplicate for infinite loop -->
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-html5 text-lg text-accent"></i> HTML5 & Semantic</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-css3-alt text-lg text-accent"></i> CSS3 & Responsive</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-js text-lg text-accent"></i> JavaScript (ES6+)</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-code text-lg text-accent"></i> TypeScript</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-react text-lg text-accent"></i> React.js & Next.js</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-wind text-lg text-accent"></i> Tailwind CSS</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-node-js text-lg text-accent"></i> Express.js & Prisma ORM</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-laravel text-lg text-accent"></i> PHP & Laravel</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-database text-lg text-accent"></i> PostgreSQL, MySQL & Redis</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-docker text-lg text-accent"></i> Docker & Compose</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-sitemap text-lg text-accent"></i> Clean Architecture & SaaS</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-bolt text-lg text-accent"></i> RESTful API, SSE & Queues</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-git-alt text-lg text-accent"></i> Git & GitHub</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-microchip text-lg text-accent"></i> Groq LLM API & Serverless</span>
        </div>
    </div>

    <!-- About Section -->
    <section id="about" class="max-w-[1200px] mx-auto px-6 py-10 scroll-mt-28">
        <h2 class="text-[36px] font-semibold text-text-main mb-8">About Me</h2>
        
        <div class="neu-card p-6 md:p-12 relative overflow-hidden">
            <p class="text-[16px] md:text-[18px] text-text-muted leading-relaxed mb-8">
                I am a <strong class="text-text-main font-medium">Full-Stack Web Developer</strong> currently pursuing a degree in Informatics Engineering at Universitas Perjuangan Tasikmalaya. I build complete web applications from responsive frontends with <strong class="text-text-main font-medium">React.js, Next.js, TypeScript, and Tailwind CSS</strong> to scalable backends powered by <strong class="text-text-main font-medium">Express.js, Laravel, Prisma ORM, PostgreSQL, Redis, and Docker</strong>. My work focuses on <strong class="text-text-main font-medium">Clean Architecture, Multi-Tenant SaaS, and Serverless APIs</strong> to deliver fast and maintainable digital products.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl neu-btn flex items-center justify-center text-accent flex-shrink-0">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <p class="text-[12px] text-text-light">Location</p>
                        <p class="text-[14px] text-text-main">Tasikmalaya, Indonesia</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl neu-btn flex items-center justify-center text-accent flex-shrink-0">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div>
                        <p class="text-[12px] text-text-light">Education</p>
                        <p class="text-[14px] text-text-main">B.S. in Informatics Engineering</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="max-w-[1200px] mx-auto px-6 py-10 scroll-mt-28">
        <h2 class="text-[36px] font-semibold text-text-main mb-12">Tech & Skills</h2>

        <div class="neu-card p-6 md:p-10 divide-y divide-canvas/70">
            <!-- 1. Frontend -->
            <div class="pb-7 grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                <div class="md:col-span-4 flex items-center gap-3 pt-1">
                    <span class="w-9 h-9 rounded-xl neu-btn flex items-center justify-center text-accent text-sm flex-shrink-0">
                        <i class="fa-solid fa-layer-group"></i>
                    </span>
                    <h3 class="text-[18px] font-medium text-text-main">Frontend</h3>
                </div>
                <div class="md:col-span-8 flex flex-wrap gap-2.5">
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-brands fa-html5 text-accent"></i> HTML5</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-brands fa-css3-alt text-accent"></i> CSS3</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-wind text-accent"></i> Tailwind CSS</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-brands fa-js text-accent"></i> JavaScript (ES6+)</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-code text-accent"></i> TypeScript</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-brands fa-react text-accent"></i> React.js</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-n text-accent"></i> Next.js</span>
                </div>
            </div>

            <!-- 2. Backend & APIs -->
            <div class="py-7 grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                <div class="md:col-span-4 flex items-center gap-3 pt-1">
                    <span class="w-9 h-9 rounded-xl neu-btn flex items-center justify-center text-accent text-sm flex-shrink-0">
                        <i class="fa-solid fa-server"></i>
                    </span>
                    <h3 class="text-[18px] font-medium text-text-main">Backend & APIs</h3>
                </div>
                <div class="md:col-span-8 flex flex-wrap gap-2.5">
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-brands fa-node-js text-accent"></i> Express.js</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-brands fa-php text-accent"></i> PHP</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-brands fa-laravel text-accent"></i> Laravel</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-layer-group text-accent"></i> Prisma ORM</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-arrow-right-arrow-left text-accent"></i> REST API & SSE</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-gears text-accent"></i> Async Queue Worker</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-microchip text-accent"></i> Serverless & LLM API</span>
                </div>
            </div>

            <!-- 3. Database & DevOps -->
            <div class="py-7 grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                <div class="md:col-span-4 flex items-center gap-3 pt-1">
                    <span class="w-9 h-9 rounded-xl neu-btn flex items-center justify-center text-accent text-sm flex-shrink-0">
                        <i class="fa-solid fa-database"></i>
                    </span>
                    <h3 class="text-[18px] font-medium text-text-main">Database & DevOps</h3>
                </div>
                <div class="md:col-span-8 flex flex-wrap gap-2.5">
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-database text-accent"></i> PostgreSQL</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-database text-accent"></i> MySQL</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-bolt text-accent"></i> Redis</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-brands fa-docker text-accent"></i> Docker</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-cubes text-accent"></i> Docker Compose</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-server text-accent"></i> Laragon</span>
                </div>
            </div>

            <!-- 4. Architecture & Tools -->
            <div class="pt-7 grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                <div class="md:col-span-4 flex items-center gap-3 pt-1">
                    <span class="w-9 h-9 rounded-xl neu-btn flex items-center justify-center text-accent text-sm flex-shrink-0">
                        <i class="fa-solid fa-sitemap"></i>
                    </span>
                    <h3 class="text-[18px] font-medium text-text-main">Architecture & Tools</h3>
                </div>
                <div class="md:col-span-8 flex flex-wrap gap-2.5">
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-sitemap text-accent"></i> Clean Architecture</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-building text-accent"></i> Multi-Tenant SaaS</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-brands fa-git-alt text-accent"></i> Git</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-brands fa-github text-accent"></i> GitHub</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-cloud-arrow-up text-accent"></i> Vercel</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-bolt text-accent"></i> Vite</span>
                    <span class="bg-canvas/40 border border-canvas/80 px-3.5 py-1.5 rounded-xl text-[13px] text-text-main flex items-center gap-2"><i class="fa-solid fa-code text-accent"></i> VS Code</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Education Section -->
    <section id="education" class="max-w-[1200px] mx-auto px-6 py-10 scroll-mt-28">
        <h2 class="text-[36px] font-semibold text-text-main mb-12">Education</h2>

        <div class="neu-card p-6 md:p-10 divide-y divide-canvas/70">
            <!-- Row 1: Kuliah -->
            <div class="pb-7 grid grid-cols-1 md:grid-cols-12 gap-3 md:gap-8 items-start">
                <div class="md:col-span-4">
                    <p class="text-[14px] font-mono font-medium text-text-main">2023 - Present</p>
                    <p class="text-[12px] text-accent mt-1">Undergraduate · Active</p>
                </div>
                <div class="md:col-span-8">
                    <h3 class="text-[20px] font-semibold text-text-main">B.S. in Informatics Engineering</h3>
                    <p class="text-[15px] font-medium text-accent mt-0.5 mb-3">Universitas Perjuangan Tasikmalaya</p>
                    <p class="text-[15px] text-text-muted leading-relaxed">
                        Focusing on software engineering, database management systems, and modern full-stack web architectures.
                    </p>
                </div>
            </div>

            <!-- Row 2: SMK -->
            <div class="pt-7 grid grid-cols-1 md:grid-cols-12 gap-3 md:gap-8 items-start">
                <div class="md:col-span-4">
                    <p class="text-[14px] font-mono font-medium text-text-main">2020 - 2023</p>
                    <p class="text-[12px] text-text-light mt-1">Vocational High School · Graduated</p>
                </div>
                <div class="md:col-span-8">
                    <h3 class="text-[20px] font-semibold text-text-main">Computer & Network Engineering</h3>
                    <p class="text-[15px] font-medium text-accent mt-0.5 mb-3">SMK Singaparna</p>
                    <p class="text-[15px] text-text-muted leading-relaxed">
                        Built foundational expertise in computer hardware troubleshooting, network administration, and core programming logic.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Projects Section -->
    <section id="projects" class="max-w-[1200px] mx-auto px-6 py-10 scroll-mt-28">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div>
                <h2 class="text-[36px] font-semibold text-text-main">Featured Projects</h2>
            </div>
            <a href="<?php echo e(route('projects.index')); ?>" class="neu-btn rounded-full text-text-main hover:text-accent px-6 py-2.5 text-[14px] font-medium transition-all flex items-center gap-2 self-start md:self-auto">
                View All Projects <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Project: AI Character Studio -->
            <div class="neu-card overflow-hidden group transition-all flex flex-col justify-between">
                <div class="bg-surface border-b border-canvas/70 p-3 flex items-center gap-2">
                    <div class="flex gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#f43f5e]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#eab308]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#10b981]"></div>
                    </div>
                    <div class="mx-auto neu-inset rounded-md px-4 py-0.5 text-[11px] font-mono text-text-light w-1/2 text-center truncate">
                        https://ai-character-studio-v1.vercel.app
                    </div>
                </div>
                
                <div class="w-full aspect-video bg-surface relative overflow-hidden">
                    <div class="absolute inset-0 bg-accent/10 opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none"></div>
                    <img src="<?php echo e(asset('assets/images/ai-character-studio.png')); ?>" alt="AI Character Studio Preview" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                </div>

                <div class="p-8 flex flex-col justify-between flex-grow">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="neu-inset text-accent text-[12px] px-3 py-1 rounded-full font-mono">Web App</span>
                            <span class="text-text-light text-[12px] font-mono">2026</span>
                        </div>
                        <h3 class="text-[24px] font-medium text-text-main mb-3 group-hover:text-accent transition-colors">AI Character Studio</h3>
                        <p class="text-[15px] text-text-muted leading-relaxed mb-6">
                            Interactive AI roleplay web application featuring custom persona creation and low-latency real-time response streaming.
                        </p>
                    </div>
                    <div>
                        <div class="flex gap-2 flex-wrap mb-6">
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">React.js</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">TypeScript</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Tailwind CSS</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Groq API</span>
                        </div>
                        <button @click="selectedProject = { title: 'AI Character Studio', category: 'Web App', year: '2026', desc: 'Interactive AI roleplay web application with dynamic persona customization, LocalStorage multi-slot state management, and URL/JSON character sharing. Powered by Groq Cloud API via Vercel Serverless Functions and Server-Sent Events (SSE) for real-time token streaming.', tech: ['React.js', 'TypeScript', 'Tailwind CSS', 'Groq API'], link: 'https://ai-character-studio-v1.vercel.app/' }" 
                                class="w-full neu-btn rounded-xl text-text-main hover:text-accent py-2.5 text-[14px] font-medium transition-all flex items-center justify-center gap-2">
                            View Project Details <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="neu-card overflow-hidden group transition-all flex flex-col justify-between">
                <div class="bg-surface border-b border-canvas/70 p-3 flex items-center gap-2">
                    <div class="flex gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#f43f5e]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#eab308]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#10b981]"></div>
                    </div>
                    <div class="mx-auto neu-inset rounded-md px-4 py-0.5 text-[11px] font-mono text-text-light w-1/2 text-center truncate">
                        https://duoweb.xo.je
                    </div>
                </div>
                
                <div class="w-full aspect-video bg-surface relative overflow-hidden">
                    <div class="absolute inset-0 bg-accent/10 opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none"></div>
                    <img src="<?php echo e(asset('assets/images/duoweb.png')); ?>" alt="DuoWeb Preview" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                </div>

                <div class="p-8 flex flex-col justify-between flex-grow">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="neu-inset text-accent text-[12px] px-3 py-1 rounded-full font-mono">Web App</span>
                            <span class="text-text-light text-[12px] font-mono">2026</span>
                        </div>
                        <h3 class="text-[24px] font-medium text-text-main mb-3 group-hover:text-accent transition-colors">DuoWeb</h3>
                        <p class="text-[15px] text-text-muted leading-relaxed mb-6">
                            Full-stack freelance service platform and digital template marketplace built with Laravel, featuring streamlined client checkout and consultation flows.
                        </p>
                    </div>
                    <div>
                        <div class="flex gap-2 flex-wrap mb-6">
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Laravel</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Tailwind CSS</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">JavaScript</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Admin Panel</span>
                        </div>
                        <button @click="selectedProject = { title: 'DuoWeb', category: 'Web App', year: '2026', desc: 'Full-stack freelance service platform and digital template marketplace built with Laravel, featuring streamlined client checkout and consultation flows.', tech: ['Laravel', 'Tailwind CSS', 'JavaScript', 'Admin Panel'], link: 'https://duoweb.xo.je/' }" 
                                class="w-full neu-btn rounded-xl text-text-main hover:text-accent py-2.5 text-[14px] font-medium transition-all flex items-center justify-center gap-2">
                            View Project Details <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Project Detail Modal -->
    <div x-show="selectedProject !== null" 
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-text-main/60 backdrop-blur-sm px-4">
        <div @click.away="selectedProject = null" 
             class="neu-card max-w-lg w-full p-8 relative">
            <button @click="selectedProject = null" class="absolute top-6 right-6 text-text-light hover:text-text-main text-xl">
                <i class="fa-solid fa-xmark"></i>
            </button>
            
            <div class="flex items-center gap-2 mb-4">
                <span class="neu-inset text-accent text-[12px] px-3 py-1 rounded-full font-mono" x-text="selectedProject?.category"></span>
                <span class="text-text-light text-[12px] font-mono" x-text="selectedProject?.year"></span>
            </div>

            <h3 class="text-[28px] font-semibold text-text-main mb-4" x-text="selectedProject?.title"></h3>
            <p class="text-[15px] text-text-muted leading-relaxed mb-6" x-text="selectedProject?.desc"></p>

            <div class="mb-8">
                <div class="flex gap-2 flex-wrap">
                    <template x-for="tech in selectedProject?.tech">
                        <span class="text-[12px] text-text-main neu-inset px-3 py-1 rounded-full" x-text="tech"></span>
                    </template>
                </div>
            </div>

            <div class="flex gap-4">
                <a :href="selectedProject?.link" target="_blank" rel="noopener noreferrer" class="flex-1 bg-accent text-canvas text-center font-medium py-3 rounded-xl hover:bg-text-main transition-colors neu-btn-accent">
                    Visit Live Demo <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-xs"></i>
                </a>
                <button @click="selectedProject = null" class="px-6 neu-btn rounded-xl text-text-muted hover:text-text-main py-3 transition-all">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <section id="contact" class="max-w-[800px] mx-auto px-6 py-10 mb-10 scroll-mt-28" x-data="{ showSuccess: false, showError: false, isSubmitting: false, errorMessage: '' }">
        <div class="text-center mb-12">
            <h2 class="text-[32px] md:text-[40px] font-semibold text-text-main mb-4">Let's connect.</h2>
            <p class="text-text-muted text-[16px] md:text-[18px]">Interested in collaborating or discussing web development?</p>
        </div>

        <!-- Success Modal Notification -->
        <div x-show="showSuccess" 
             x-cloak
             class="fixed inset-0 z-[60] flex items-center justify-center bg-text-main/60 backdrop-blur-sm px-4"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
             
            <!-- Modal Box with Pop Animation -->
            <div @click.away="showSuccess = false" 
                 x-show="showSuccess"
                 x-transition:enter="transition ease-out duration-300 delay-75"
                 x-transition:enter-start="opacity-0 scale-75 translate-y-8"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-75 translate-y-8"
                 class="neu-card max-w-sm w-full p-8 relative flex flex-col items-center text-center">
                
                <!-- Close Icon Top Right -->
                <button @click="showSuccess = false" class="absolute top-5 right-5 text-text-light hover:text-text-main text-xl transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                
                <!-- Animated Icon Container -->
                <div class="w-20 h-20 neu-card rounded-full flex items-center justify-center mb-6">
                    <!-- Animasi Bounce Tailwind -->
                    <i class="fa-solid fa-paper-plane text-3xl text-accent animate-bounce mt-2"></i>
                </div>
                
                <!-- Text Content -->
                <h3 class="text-[24px] font-semibold text-text-main mb-2">Message Sent!</h3>
                <p class="text-[15px] text-text-muted mb-8 flex items-center justify-center gap-2">
                    Thank you, I will reply shortly. <i class="fa-regular fa-face-smile-wink text-accent text-lg"></i>
                </p>
                
                <!-- Action Button -->
                <button @click="showSuccess = false" class="w-full bg-accent text-canvas font-medium py-3 rounded-xl hover:bg-text-main transition-colors neu-btn-accent">
                    Close
                </button>
            </div>
        </div>

        <!-- Form -->
        <form action="<?php echo e(route('contact.send')); ?>" method="POST" @submit.prevent="async function() {
            isSubmitting = true;
            showError = false;
            const form = $el;
            const formData = new FormData(form);
            try {
                const response = await fetch('<?php echo e(route('contact.send')); ?>', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    form.reset();
                    showSuccess = true;
                    setTimeout(() => { showSuccess = false; }, 4000);
                } else {
                    errorMessage = data.message || 'Failed to send message. Please try again.';
                    showError = true;
                    setTimeout(() => { showError = false; }, 5000);
                }
            } catch (error) {
                errorMessage = 'Network error. Please check your connection and try again.';
                showError = true;
                setTimeout(() => { showError = false; }, 5000);
            } finally {
                isSubmitting = false;
            }
        }()" class="neu-card p-6 md:p-8 space-y-6">
            <?php echo csrf_field(); ?>

            <!-- Error Inline Notification -->
            <div x-show="showError"
                 x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-[14px]">
                <i class="fa-solid fa-circle-exclamation flex-shrink-0"></i>
                <span x-text="errorMessage"></span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[13px] text-text-muted mb-2">Your Name</label>
                    <input type="text" name="name" placeholder="John Doe" required class="w-full neu-inset rounded-xl px-4 py-3.5 text-[14px] text-text-main focus:outline-none focus:ring-2 focus:ring-accent/50 transition-all placeholder:text-text-light">
                </div>
                <div>
                    <label class="block text-[13px] text-text-muted mb-2">Email Address</label>
                    <input type="email" name="email" placeholder="john@example.com" required class="w-full neu-inset rounded-xl px-4 py-3.5 text-[14px] text-text-main focus:outline-none focus:ring-2 focus:ring-accent/50 transition-all placeholder:text-text-light">
                </div>
            </div>

            <div>
                <label class="block text-[13px] text-text-muted mb-2">Subject</label>
                <input type="text" name="subject" placeholder="Project Inquiry" required class="w-full neu-inset rounded-xl px-4 py-3.5 text-[14px] text-text-main focus:outline-none focus:ring-2 focus:ring-accent/50 transition-all placeholder:text-text-light">
            </div>

            <div>
                <label class="block text-[13px] text-text-muted mb-2">Message</label>
                <textarea name="message" rows="4" placeholder="Write your message here..." required class="w-full neu-inset rounded-xl px-4 py-3.5 text-[14px] text-text-main focus:outline-none focus:ring-2 focus:ring-accent/50 transition-all placeholder:text-text-light resize-none"></textarea>
            </div>

            <button type="submit" :disabled="isSubmitting" :class="isSubmitting ? 'opacity-60 cursor-not-allowed' : 'hover:bg-text-main'" class="w-full bg-accent text-canvas font-medium py-3.5 rounded-xl transition-all flex justify-center items-center gap-2 neu-btn-accent">
                <template x-if="!isSubmitting">
                    <span class="flex items-center gap-2">Send Message <i class="fa-solid fa-paper-plane"></i></span>
                </template>
                <template x-if="isSubmitting">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-circle-notch fa-spin"></i> Sending...</span>
                </template>
            </button>
        </form>
    </section>

    <!-- Footer -->
    <footer class="border-t border-canvas/70 py-8 text-center bg-surface">
        <p class="text-[14px] text-text-light">© 2026 aleeverse</p>
    </footer>

     <!-- Script Real ID Card Momentum Physics -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const card = document.getElementById('id-card-element');
            const tali = document.getElementById('tali-lanyard');
            const klip = document.getElementById('klip-besi');
            const container = document.getElementById('id-card-container');

            if (!card || !tali || !klip || !container) return;

            // --- BAGIAN YANG DIUBAH MULAI DARI SINI ---
            const isDesktop = () => window.innerWidth >= 1024;
            let isDragging = false;
            
            // Desktop: jatuh dari atas layar | Mobile: langsung menggantung di paku dengan ayunan halus
            let x = 0;
            let y = isDesktop() ? -1200 : -20;       
            let vx = isDesktop() ? 0 : 2.5;
            let vy = 0;
            let r = 0, vr = 0;
            
            let dragStartX = 0, dragStartY = 0;
            let lastX = 0, lastY = 0;
            let time = 0;

            function updateLanyard() {
                const desktop = isDesktop();
                const containerWidth = container.offsetWidth;
                const anchorX = containerWidth / 2;
                const anchorY = desktop ? -1200 : 18;
                const cardTopOffset = desktop ? 65 : 80;
                
                const targetX = anchorX + x;
                const targetY = cardTopOffset + y + 15; 

                tali.setAttribute('x1', anchorX);
                tali.setAttribute('y1', anchorY);
                tali.setAttribute('x2', targetX);
                tali.setAttribute('y2', targetY);

                klip.setAttribute('x', targetX - (klip.getAttribute('width').replace('%', '') / 2 * containerWidth / 100) - 10);
                klip.setAttribute('y', targetY - 20);
                
                const angle = Math.atan2(targetY - anchorY, targetX - anchorX) * (180 / Math.PI) - 90;
                klip.setAttribute('transform', `rotate(${angle} ${targetX} ${targetY})`);
            }
            // --- BATAS BAGIAN YANG DIUBAH ---

            // Saat dipegang
            card.addEventListener('pointerdown', (e) => {
                isDragging = true;
                card.style.cursor = 'grabbing';
                dragStartX = e.clientX - x;
                dragStartY = e.clientY - y;
                
                lastX = x;
                lastY = y;
                
                card.setPointerCapture(e.pointerId);
            });

            // Saat ditarik
            card.addEventListener('pointermove', (e) => {
                if (!isDragging) return;
                
                // Simpan posisi lama untuk menghitung seberapa cepat ditarik (velocity)
                lastX = x;
                lastY = y;

                x = e.clientX - dragStartX;
                y = e.clientY - dragStartY;
            });

            // Saat dilepas (Throw/Flick)
            card.addEventListener('pointerup', () => {
                isDragging = false;
                card.style.cursor = 'grab';

                // Momentum transfer: Kecepatan awal saat dilepas berdasarkan kecepatan tarikan terakhir
                vx = (x - lastX) * 0.8;
                vy = (y - lastY) * 0.8;
                
                // Putaran awal saat dilepas
                vr = vx * 0.15;
            });
            
            // Mencegah scroll di layar sentuh saat memainkan kartu
            card.addEventListener('touchstart', (e) => {
                if(e.target === card || card.contains(e.target)) {
                    e.preventDefault();
                }
            }, { passive: false });

            // Physics Animation Loop
            function animate() {
                if (!isDragging) {
                    time += 0.02;

                    // 1. Gaya Pegas/Bandul (Sangat lembut)
                    let forceX = -x * 0.012; 
                    let forceY = -y * 0.025; 

                    // 2. Gaya Angin Alami (Random wobble)
                    forceX += Math.sin(time * 0.8) * 0.3;
                    forceX += Math.cos(time * 1.5) * 0.15;
                    
                    vx += forceX;
                    vy += forceY;

                    // 3. Redaman Udara / Gesekan (Mendekati 1 = Sangat licin/berayun lama)
                    vx *= 0.97;
                    vy *= 0.95;

                    x += vx;
                    y += vy;

                    // 4. Fisika Rotasi
                    let forceR = -r * 0.015; // Usaha untuk kembali lurus
                    forceR += vx * 0.08;     // Miring otomatis saat bergerak menyamping

                    vr += forceR;
                    vr *= 0.96;              // Gesekan putaran
                    r += vr;
                } else {
                    // Redam rotasi saat sedang dipegang
                    vr *= 0.8;
                    r += vr;
                }
                
                card.style.transform = `translate3d(${x}px, ${y}px, 0) rotate(${r}deg)`;
                updateLanyard();

                requestAnimationFrame(animate);
            }

            updateLanyard();
            animate();
        });
    </script>

</body>
</html><?php /**PATH C:\laragon\www\aleeverse\resources\views/welcome.blade.php ENDPATH**/ ?>