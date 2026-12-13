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
<body class="selection:bg-accent selection:text-white bg-canvas text-text-main antialiased pb-20 md:pb-0">

<!-- Navigation Section -->
    <div x-data="{ mobileMenuOpen: false }" class="fixed top-4 md:top-6 left-1/2 -translate-x-1/2 w-[92%] md:w-auto z-50">
        
        <!-- Main Navbar (Liquid Glass Effect) -->
        <nav class="w-full bg-white/70 backdrop-blur-md border border-border-light rounded-full px-4 py-3 md:px-5 flex items-center justify-between gap-6 shadow-sm">
            
            <!-- Kiri: Tombol Hire Me -->
            <a href="#contact" class="bg-accent text-white font-medium px-5 py-2 md:py-1.5 rounded-full text-[13px] md:text-[14px] hover:bg-text-main transition-colors shadow-sm whitespace-nowrap">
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
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden flex items-center justify-center w-9 h-9 rounded-full bg-white/50 border border-border-light text-accent hover:bg-white transition-colors focus:outline-none shadow-sm">
                <i class="fa-solid text-lg" :class="mobileMenuOpen ? 'fa-xmark' : 'fa-bars'"></i>
            </button>
            
        </nav>

        <!-- Mobile Menu Dropdown (Liquid Glass Effect) -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             x-cloak
             @click.away="mobileMenuOpen = false"
             class="md:hidden absolute top-[115%] left-0 w-full bg-white/70 backdrop-blur-md border border-border-light rounded-2xl shadow-sm p-5 flex flex-col gap-4">
             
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
            
            <div class="inline-flex items-center gap-2 border border-border-light shadow-sm rounded-full px-4 py-1.5 mb-8 pointer-events-auto">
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
                <a href="#projects" class="bg-accent text-white font-medium px-6 py-3 rounded-md text-[16px] hover:bg-text-main transition-colors flex items-center gap-2 group shadow-sm">
                    Explore Projects <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </a>
                
                <div class="flex items-center gap-3 border-l border-border-light pl-4 ml-2">
                    <a href="https://github.com/alipsaefulloh" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-md bg-surface border border-border-light flex items-center justify-center text-text-muted hover:text-accent hover:border-accent hover:-translate-y-1 transition-all shadow-sm">
                        <i class="fa-brands fa-github text-xl"></i>
                    </a>
                    <a href="https://linkedin.com/in/alipsaefulloh" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-md bg-surface border border-border-light flex items-center justify-center text-text-muted hover:text-accent hover:border-accent hover:-translate-y-1 transition-all shadow-sm">
                        <i class="fa-brands fa-linkedin-in text-xl"></i>
                    </a>
                    <a href="https://instagram.com/aleef.sa" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-md bg-surface border border-border-light flex items-center justify-center text-text-muted hover:text-accent hover:border-accent hover:-translate-y-1 transition-all shadow-sm">
                        <i class="fa-brands fa-instagram text-xl"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Interactive ID Card Container (z-10 di bawah teks) -->
        <div class="relative w-[260px] md:w-[280px] flex flex-col items-center justify-start flex-shrink-0 z-10" id="id-card-container">
            
            <!-- SVG Lanyard (Tali) -->
            <svg class="absolute top-0 left-0 w-full h-full pointer-events-none z-[-1] overflow-visible">
                <line id="tali-lanyard" x1="50%" y1="-1200" x2="50%" y2="50" stroke="#1F2937" stroke-width="12" stroke-linecap="round" />
                <rect id="klip-besi" x="46%" y="40" width="8%" height="25" rx="3" fill="#D1E0E8" stroke="#96C2DB" stroke-width="2" />
            </svg>

            <!-- Elemen ID Card -->
            <div id="id-card-element" class="relative mt-[65px] w-full bg-white border border-border-light rounded-[20px] p-4 shadow-2xl cursor-grab touch-none origin-top flex flex-col group overflow-hidden select-none">
                
                <div class="absolute top-0 left-0 w-full h-1/2 bg-gradient-to-b from-white/60 to-transparent z-20 pointer-events-none transform -skew-y-6 -translate-y-10"></div>
                <div class="absolute top-3 left-1/2 -translate-x-1/2 w-14 h-3 bg-canvas rounded-full shadow-inner z-10 border border-border-light/50"></div>

                <div class="text-center mt-6 mb-3">
                    <p class="text-[10px] font-bold tracking-[0.2em] text-accent uppercase">Developer Pass</p>
                </div>

                <!-- Wrapper Foto (aspect-square agar kotak presisi) -->
                <div class="relative w-full aspect-square rounded-xl bg-canvas border border-border-light overflow-hidden mb-4 shadow-sm">
                    <img src="<?php echo e(asset('assets/images/alip-profile.jpeg')); ?>" alt="Alip Saefulloh" class="w-full h-full object-cover grayscale-[20%] group-hover:grayscale-0 transition-all duration-500 pointer-events-none" draggable="false">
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
    <div class="w-full border-y py-4 overflow-hidden whitespace-nowrap relative flex shadow-sm">
        <div class="flex animate-marquee gap-12 items-center min-w-full">
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-html5 text-lg text-accent"></i> HTML5 & Semantic</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-css3-alt text-lg text-accent"></i> CSS3 & Responsive</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-js text-lg text-accent"></i> JavaScript (ES6+)</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-code text-lg text-accent"></i> TypeScript</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-react text-lg text-accent"></i> React.js & Vite</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-wind text-lg text-accent"></i> Tailwind CSS</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-laravel text-lg text-accent"></i> PHP & Laravel</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-database text-lg text-accent"></i> MySQL & Laragon</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-bolt text-lg text-accent"></i> RESTful API & SSE</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-microchip text-lg text-accent"></i> Groq LLM API</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-cloud-arrow-up text-lg text-accent"></i> Vercel Serverless</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-git-alt text-lg text-accent"></i> Git & GitHub</span>
            <!-- Duplicate for infinite loop -->
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-html5 text-lg text-accent"></i> HTML5 & Semantic</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-css3-alt text-lg text-accent"></i> CSS3 & Responsive</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-js text-lg text-accent"></i> JavaScript (ES6+)</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-code text-lg text-accent"></i> TypeScript</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-react text-lg text-accent"></i> React.js & Vite</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-wind text-lg text-accent"></i> Tailwind CSS</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-laravel text-lg text-accent"></i> PHP & Laravel</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-database text-lg text-accent"></i> MySQL & Laragon</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-bolt text-lg text-accent"></i> RESTful API & SSE</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-microchip text-lg text-accent"></i> Groq LLM API</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-solid fa-cloud-arrow-up text-lg text-accent"></i> Vercel Serverless</span>
            <span class="text-text-muted font-mono text-sm flex items-center gap-2"><i class="fa-brands fa-git-alt text-lg text-accent"></i> Git & GitHub</span>
        </div>
    </div>

    <!-- About Section -->
    <section id="about" class="max-w-[1200px] mx-auto px-6 py-10 scroll-mt-28">
        <h2 class="text-[36px] font-semibold text-text-main mb-8">About Me</h2>
        
        <div class="border rounded-2xl p-6 md:p-12 relative overflow-hidden shadow-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-accent/20 rounded-full blur-3xl pointer-events-none"></div>
            <p class="text-[16px] md:text-[18px] text-text-muted leading-relaxed mb-8">
                I am a <strong class="text-text-main font-medium">Full-Stack Web Developer</strong> currently pursuing a degree in Informatics Engineering at Universitas Perjuangan Tasikmalaya. I specialize in building end-to-end web applications—combining responsive, type-safe frontends using <strong class="text-text-main font-medium">React.js, TypeScript, and Tailwind CSS</strong> with reliable backend systems powered by <strong class="text-text-main font-medium">Laravel, PHP, MySQL, and Serverless APIs</strong>. My focus is on engineering digital solutions that are visually clean, high-performing, and maintainable.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-canvas border border-border-light flex items-center justify-center text-accent">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <p class="text-[12px] text-text-light">Location</p>
                        <p class="text-[14px] text-text-main">Tasikmalaya, Indonesia</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-canvas border border-border-light flex items-center justify-center text-accent">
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

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Frontend -->
            <div class="border rounded-2xl p-8 hover:border-accent transition-all shadow-sm">
                <h3 class="text-[20px] font-medium text-text-main mb-6 flex items-center gap-3">
                    <i class="fa-solid fa-layer-group text-accent"></i> Frontend
                </h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-[14px] mb-1"><span class="text-text-muted">HTML5 & CSS3</span><span class="text-accent font-mono">90%</span></div>
                        <div class="w-full bg-canvas border border-border-light h-2 rounded-full overflow-hidden"><div class="bg-accent h-2 rounded-full w-[90%]"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-[14px] mb-1"><span class="text-text-muted">Tailwind CSS</span><span class="text-accent font-mono">90%</span></div>
                        <div class="w-full bg-canvas border border-border-light h-2 rounded-full overflow-hidden"><div class="bg-accent h-2 rounded-full w-[90%]"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-[14px] mb-1"><span class="text-text-muted">JavaScript (ES6+)</span><span class="text-accent font-mono">85%</span></div>
                        <div class="w-full bg-canvas border border-border-light h-2 rounded-full overflow-hidden"><div class="bg-accent h-2 rounded-full w-[85%]"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-[14px] mb-1"><span class="text-text-muted">React.js</span><span class="text-accent font-mono">80%</span></div>
                        <div class="w-full bg-canvas border border-border-light h-2 rounded-full overflow-hidden"><div class="bg-accent h-2 rounded-full w-[80%]"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-[14px] mb-1"><span class="text-text-muted">TypeScript</span><span class="text-accent font-mono">75%</span></div>
                        <div class="w-full bg-canvas border border-border-light h-2 rounded-full overflow-hidden"><div class="bg-accent h-2 rounded-full w-[75%]"></div></div>
                    </div>
                </div>
            </div>

            <!-- Backend, API & DB -->
            <div class="border rounded-2xl p-8 hover:border-accent transition-all shadow-sm">
                <h3 class="text-[20px] font-medium text-text-main mb-6 flex items-center gap-3">
                    <i class="fa-solid fa-server text-accent"></i> Backend & API
                </h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-[14px] mb-1"><span class="text-text-muted">PHP</span><span class="text-accent font-mono">80%</span></div>
                        <div class="w-full bg-canvas border border-border-light h-2 rounded-full overflow-hidden"><div class="bg-accent h-2 rounded-full w-[80%]"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-[14px] mb-1"><span class="text-text-muted">Laravel</span><span class="text-accent font-mono">75%</span></div>
                        <div class="w-full bg-canvas border border-border-light h-2 rounded-full overflow-hidden"><div class="bg-accent h-2 rounded-full w-[75%]"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-[14px] mb-1"><span class="text-text-muted">MySQL</span><span class="text-accent font-mono">75%</span></div>
                        <div class="w-full bg-canvas border border-border-light h-2 rounded-full overflow-hidden"><div class="bg-accent h-2 rounded-full w-[75%]"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-[14px] mb-1"><span class="text-text-muted">RESTful API & SSE</span><span class="text-accent font-mono">80%</span></div>
                        <div class="w-full bg-canvas border border-border-light h-2 rounded-full overflow-hidden"><div class="bg-accent h-2 rounded-full w-[80%]"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-[14px] mb-1"><span class="text-text-muted">Serverless & LLM API</span><span class="text-accent font-mono">75%</span></div>
                        <div class="w-full bg-canvas border border-border-light h-2 rounded-full overflow-hidden"><div class="bg-accent h-2 rounded-full w-[75%]"></div></div>
                    </div>
                </div>
            </div>

            <!-- Tools & Ecosystem -->
            <div class="border rounded-2xl p-8 hover:border-accent transition-all shadow-sm">
                <h3 class="text-[20px] font-medium text-text-main mb-6 flex items-center gap-3">
                    <i class="fa-solid fa-wrench text-accent"></i> Tools & Ecosystem
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-canvas border border-border-light rounded-xl p-3 flex flex-col items-center justify-center gap-2 text-text-muted hover:border-accent hover:text-accent transition-colors">
                        <i class="fa-brands fa-git-alt text-xl"></i><span class="text-[12px]">Git</span>
                    </div>
                    <div class="bg-canvas border border-border-light rounded-xl p-3 flex flex-col items-center justify-center gap-2 text-text-muted hover:border-accent hover:text-accent transition-colors">
                        <i class="fa-brands fa-github text-xl"></i><span class="text-[12px]">GitHub</span>
                    </div>
                    <div class="bg-canvas border border-border-light rounded-xl p-3 flex flex-col items-center justify-center gap-2 text-text-muted hover:border-accent hover:text-accent transition-colors">
                        <i class="fa-solid fa-cloud-arrow-up text-xl"></i><span class="text-[12px]">Vercel</span>
                    </div>
                    <div class="bg-canvas border border-border-light rounded-xl p-3 flex flex-col items-center justify-center gap-2 text-text-muted hover:border-accent hover:text-accent transition-colors">
                        <i class="fa-solid fa-bolt text-xl"></i><span class="text-[12px]">Vite</span>
                    </div>
                    <div class="bg-canvas border border-border-light rounded-xl p-3 flex flex-col items-center justify-center gap-2 text-text-muted hover:border-accent hover:text-accent transition-colors">
                        <i class="fa-solid fa-code text-xl"></i><span class="text-[12px]">VS Code</span>
                    </div>
                    <div class="bg-canvas border border-border-light rounded-xl p-3 flex flex-col items-center justify-center gap-2 text-text-muted hover:border-accent hover:text-accent transition-colors">
                        <i class="fa-solid fa-database text-xl"></i><span class="text-[12px]">Laragon</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Education Section -->
    <section id="education" class="max-w-[1200px] mx-auto px-6 py-10 scroll-mt-28">
        <h2 class="text-[36px] font-semibold text-text-main mb-12">Education</h2>

        <div class="border rounded-2xl overflow-hidden shadow-sm">
            <div class="bg-canvas border-b border-border-light px-4 py-3 flex items-center gap-2">
                <div class="w-3 h-3 rounded-full bg-[#f43f5e]"></div>
                <div class="w-3 h-3 rounded-full bg-[#eab308]"></div>
                <div class="w-3 h-3 rounded-full bg-[#10b981]"></div>
                <span class="text-[12px] text-text-light font-mono ml-2">aleeverse@macbook:~ /education</span>
            </div>
            <div class="p-6 md:p-8 font-mono text-[14px] overflow-x-auto text-text-main">
                <p class="mb-6"><span class="text-accent font-semibold">guest@aleeverse.dev</span><span class="text-text-muted">:</span><span class="text-text-main">~</span>$ cat education_history.json</p>
                
                <div class="">
                    <div>
                        <p class="text-text-muted mb-1">"2023 - Present"</p>
                        <p class="text-text-main font-sans font-medium text-[18px]">B.S. in Informatics Engineering</p>
                        <p class="text-accent font-sans">Universitas Perjuangan Tasikmalaya</p>
                        <p class="text-text-muted mt-2">> Focused on software engineering, web architectures, and frontend UI patterns.</p>
                    </div>
                    
                    <div>
                        <p class="text-text-muted mb-1">"2020 - 2023"</p>
                        <p class="text-text-main font-sans font-medium text-[18px]">Computer & Network Engineering</p>
                        <p class="text-accent font-sans">SMK Singaparna</p>
                        <p class="text-text-muted mt-2">> Built foundational knowledge in computer hardware, networking, and base coding.</p>
                    </div>
                </div>
                
                <p class="mt-6 flex items-center gap-2">
                    <span class="text-accent font-semibold">guest@aleeverse.dev</span><span class="text-text-muted">:</span><span class="text-text-main">~</span>$ <span class="w-2 h-4 bg-text-muted animate-pulse block"></span>
                </p>
            </div>
        </div>
    </section>

    <!-- Featured Projects Section -->
    <section id="projects" class="max-w-[1200px] mx-auto px-6 py-10 scroll-mt-28">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div>
                <h2 class="text-[36px] font-semibold text-text-main">Featured Projects</h2>
            </div>
            <a href="<?php echo e(route('projects.index')); ?>" class="bg-surface border border-border-light hover:border-accent text-text-main px-6 py-2.5 rounded-full text-[14px] font-medium transition-colors flex items-center gap-2 self-start md:self-auto shadow-sm">
                View All Projects <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Project: AI Character Studio -->
            <div class="bg-surface border border-border-light rounded-2xl overflow-hidden group hover:border-accent transition-all flex flex-col justify-between shadow-sm">
                <div class="bg-canvas border-b border-border-light p-3 flex items-center gap-2">
                    <div class="flex gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#f43f5e]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#eab308]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#10b981]"></div>
                    </div>
                    <div class="mx-auto bg-surface border border-border-light rounded px-4 py-0.5 text-[11px] font-mono text-text-light w-1/2 text-center truncate">
                        https://ai-character-studio-v1.vercel.app
                    </div>
                </div>
                
                <div class="w-full aspect-video bg-canvas relative overflow-hidden">
                    <div class="absolute inset-0 bg-accent/10 opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none"></div>
                    <img src="<?php echo e(asset('assets/images/ai-character-studio.png')); ?>" alt="AI Character Studio Preview" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                </div>

                <div class="p-8 flex flex-col justify-between flex-grow">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="bg-canvas border border-border-light text-accent text-[12px] px-3 py-1 rounded-full font-mono">Web App</span>
                            <span class="text-text-light text-[12px] font-mono">2026</span>
                        </div>
                        <h3 class="text-[24px] font-medium text-text-main mb-3 group-hover:text-accent transition-colors">AI Character Studio</h3>
                        <p class="text-[15px] text-text-muted leading-relaxed mb-6">
                            Interactive AI roleplay web application featuring custom persona creation and low-latency real-time response streaming.
                        </p>
                    </div>
                    <div>
                        <div class="flex gap-2 flex-wrap mb-6">
                            <span class="text-[12px] text-text-muted bg-canvas border border-border-light px-2.5 py-1 rounded">React.js</span>
                            <span class="text-[12px] text-text-muted bg-canvas border border-border-light px-2.5 py-1 rounded">TypeScript</span>
                            <span class="text-[12px] text-text-muted bg-canvas border border-border-light px-2.5 py-1 rounded">Tailwind CSS</span>
                            <span class="text-[12px] text-text-muted bg-canvas border border-border-light px-2.5 py-1 rounded">Groq API</span>
                        </div>
                        <button @click="selectedProject = { title: 'AI Character Studio', category: 'Web App', year: '2026', desc: 'Interactive AI roleplay web application with dynamic persona customization, LocalStorage multi-slot state management, and URL/JSON character sharing. Powered by Groq Cloud API via Vercel Serverless Functions and Server-Sent Events (SSE) for real-time token streaming.', tech: ['React.js', 'TypeScript', 'Tailwind CSS', 'Groq API'], link: 'https://ai-character-studio-v1.vercel.app/' }" 
                                class="w-full bg-canvas border border-border-light hover:border-accent text-text-main py-2.5 rounded-lg text-[14px] font-medium transition-colors flex items-center justify-center gap-2">
                            View Project Details <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="bg-surface border border-border-light rounded-2xl overflow-hidden group hover:border-accent transition-all flex flex-col justify-between shadow-sm">
                <div class="bg-canvas border-b border-border-light p-3 flex items-center gap-2">
                    <div class="flex gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#f43f5e]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#eab308]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#10b981]"></div>
                    </div>
                    <div class="mx-auto bg-surface border border-border-light rounded px-4 py-0.5 text-[11px] font-mono text-text-light w-1/2 text-center truncate">
                        https://duoweb.xo.je
                    </div>
                </div>
                
                <div class="w-full aspect-video bg-canvas relative overflow-hidden">
                    <div class="absolute inset-0 bg-accent/10 opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none"></div>
                    <img src="<?php echo e(asset('assets/images/duoweb.png')); ?>" alt="DuoWeb Preview" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                </div>

                <div class="p-8 flex flex-col justify-between flex-grow">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="bg-canvas border border-border-light text-accent text-[12px] px-3 py-1 rounded-full font-mono">Web App</span>
                            <span class="text-text-light text-[12px] font-mono">2026</span>
                        </div>
                        <h3 class="text-[24px] font-medium text-text-main mb-3 group-hover:text-accent transition-colors">DuoWeb</h3>
                        <p class="text-[15px] text-text-muted leading-relaxed mb-6">
                            Full-stack freelance service platform and digital template marketplace built with Laravel, featuring streamlined client checkout and consultation flows.
                        </p>
                    </div>
                    <div>
                        <div class="flex gap-2 flex-wrap mb-6">
                            <span class="text-[12px] text-text-muted bg-canvas border border-border-light px-2.5 py-1 rounded">Laravel</span>
                            <span class="text-[12px] text-text-muted bg-canvas border border-border-light px-2.5 py-1 rounded">Tailwind CSS</span>
                            <span class="text-[12px] text-text-muted bg-canvas border border-border-light px-2.5 py-1 rounded">JavaScript</span>
                            <span class="text-[12px] text-text-muted bg-canvas border border-border-light px-2.5 py-1 rounded">Admin Panel</span>
                        </div>
                        <button @click="selectedProject = { title: 'DuoWeb', category: 'Web App', year: '2026', desc: 'Full-stack freelance service platform and digital template marketplace built with Laravel, featuring streamlined client checkout and consultation flows.', tech: ['Laravel', 'Tailwind CSS', 'JavaScript', 'Admin Panel'], link: 'https://duoweb.xo.je/' }" 
                                class="w-full bg-canvas border border-border-light hover:border-accent text-text-main py-2.5 rounded-lg text-[14px] font-medium transition-colors flex items-center justify-center gap-2">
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
             class="bg-surface border border-border-light rounded-2xl max-w-lg w-full p-8 relative shadow-2xl">
            <button @click="selectedProject = null" class="absolute top-6 right-6 text-text-light hover:text-text-main text-xl">
                <i class="fa-solid fa-xmark"></i>
            </button>
            
            <div class="flex items-center gap-2 mb-4">
                <span class="bg-canvas border border-border-light text-accent text-[12px] px-3 py-1 rounded-full font-mono" x-text="selectedProject?.category"></span>
                <span class="text-text-light text-[12px] font-mono" x-text="selectedProject?.year"></span>
            </div>

            <h3 class="text-[28px] font-semibold text-text-main mb-4" x-text="selectedProject?.title"></h3>
            <p class="text-[15px] text-text-muted leading-relaxed mb-6" x-text="selectedProject?.desc"></p>

            <div class="mb-8">
                <div class="flex gap-2 flex-wrap">
                    <template x-for="tech in selectedProject?.tech">
                        <span class="text-[12px] text-text-main bg-canvas border border-border-light px-3 py-1 rounded-full" x-text="tech"></span>
                    </template>
                </div>
            </div>

            <div class="flex gap-4">
                <a :href="selectedProject?.link" target="_blank" rel="noopener noreferrer" class="flex-1 bg-accent text-white text-center font-medium py-3 rounded-lg hover:bg-text-main transition-colors shadow-sm">
                    Visit Live Demo <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-xs"></i>
                </a>
                <button @click="selectedProject = null" class="px-6 bg-canvas border border-border-light text-text-muted hover:text-text-main py-3 rounded-lg transition-colors">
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
                 class="bg-surface border border-border-light rounded-2xl max-w-sm w-full p-8 relative shadow-2xl flex flex-col items-center text-center">
                
                <!-- Close Icon Top Right -->
                <button @click="showSuccess = false" class="absolute top-5 right-5 text-text-light hover:text-text-main text-xl transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                
                <!-- Animated Icon Container -->
                <div class="w-20 h-20 bg-canvas border border-border-light rounded-full flex items-center justify-center mb-6 shadow-sm">
                    <!-- Animasi Bounce Tailwind -->
                    <i class="fa-solid fa-paper-plane text-3xl text-accent animate-bounce mt-2"></i>
                </div>
                
                <!-- Text Content -->
                <h3 class="text-[24px] font-semibold text-text-main mb-2">Message Sent!</h3>
                <p class="text-[15px] text-text-muted mb-8 flex items-center justify-center gap-2">
                    Thank you, I will reply shortly. <i class="fa-regular fa-face-smile-wink text-accent text-lg"></i>
                </p>
                
                <!-- Action Button -->
                <button @click="showSuccess = false" class="w-full bg-accent text-white font-medium py-3 rounded-lg hover:bg-text-main transition-colors shadow-sm">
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
        }()" class="border p-6 md:p-8 rounded-2xl space-y-6 shadow-sm">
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
                 class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-[14px]">
                <i class="fa-solid fa-circle-exclamation flex-shrink-0"></i>
                <span x-text="errorMessage"></span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[13px] text-text-muted mb-2">Your Name</label>
                    <input type="text" name="name" placeholder="John Doe" required class="w-full bg-canvas border border-border-light rounded-lg px-4 py-3.5 text-[14px] text-text-main focus:outline-none focus:border-accent transition-colors placeholder:text-text-light">
                </div>
                <div>
                    <label class="block text-[13px] text-text-muted mb-2">Email Address</label>
                    <input type="email" name="email" placeholder="john@example.com" required class="w-full bg-canvas border border-border-light rounded-lg px-4 py-3.5 text-[14px] text-text-main focus:outline-none focus:border-accent transition-colors placeholder:text-text-light">
                </div>
            </div>

            <div>
                <label class="block text-[13px] text-text-muted mb-2">Subject</label>
                <input type="text" name="subject" placeholder="Project Inquiry" required class="w-full bg-canvas border border-border-light rounded-lg px-4 py-3.5 text-[14px] text-text-main focus:outline-none focus:border-accent transition-colors placeholder:text-text-light">
            </div>

            <div>
                <label class="block text-[13px] text-text-muted mb-2">Message</label>
                <textarea name="message" rows="4" placeholder="Write your message here..." required class="w-full bg-canvas border border-border-light rounded-lg px-4 py-3.5 text-[14px] text-text-main focus:outline-none focus:border-accent transition-colors placeholder:text-text-light resize-none"></textarea>
            </div>

            <button type="submit" :disabled="isSubmitting" :class="isSubmitting ? 'opacity-60 cursor-not-allowed' : 'hover:bg-text-main'" class="w-full bg-accent text-white font-medium py-3.5 rounded-lg transition-colors flex justify-center items-center gap-2 shadow-sm">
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
    <footer class="border-t border-border-light py-8 text-center bg-canvas">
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

            let isDragging = false;
            
            // Titik awal jatuhnya ID Card (Jauh di atas layar)
            let x = 0, y = -1200;       
            let vx = 0, vy = 0;         // Momentum kecepatan x, y
            let r = 0, vr = 0;          // Rotasi dan kecepatan putaran
            
            let dragStartX = 0, dragStartY = 0;
            let lastX = 0, lastY = 0;   // Lacak gerakan sebelumnya untuk menghitung lemparan
            let time = 0;               // Untuk efek angin acak

            function updateLanyard() {
                const containerWidth = container.offsetWidth;
                const anchorX = containerWidth / 2;
                const anchorY = -1200; 
                
                const targetX = anchorX + x;
                const targetY = 65 + y + 15; 

                tali.setAttribute('x1', anchorX);
                tali.setAttribute('y1', anchorY);
                tali.setAttribute('x2', targetX);
                tali.setAttribute('y2', targetY);

                klip.setAttribute('x', targetX - (klip.getAttribute('width').replace('%', '') / 2 * containerWidth / 100) - 10);
                klip.setAttribute('y', targetY - 20);
                
                const angle = Math.atan2(targetY - anchorY, targetX - anchorX) * (180 / Math.PI) - 90;
                klip.setAttribute('transform', `rotate(${angle} ${targetX} ${targetY})`);
            }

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
</html><?php /**PATH /home/vol15_6/infinityfree.com/if0_41827478/aleeverse.ct.ws/htdocs/resources/views/welcome.blade.php ENDPATH**/ ?>