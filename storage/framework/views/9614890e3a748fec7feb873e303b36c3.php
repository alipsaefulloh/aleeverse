<!DOCTYPE html>
<html lang="en" class="scroll-smooth" x-data="{ activeCategory: 'all', selectedProject: null }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>all projects</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="selection:bg-accent selection:text-white bg-surface text-text-main antialiased pb-20">

    <!-- Main Content: All Projects -->
    <main class="max-w-[1200px] mx-auto px-6 pt-10 pb-24">
        <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-white/70 pb-8">
            <div>
                <a href="<?php echo e(route('home')); ?>" class="text-[14px] text-accent hover:text-text-main font-mono mb-3 inline-flex items-center gap-2 transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Back to Home
                </a>
                <h1 class="text-[40px] font-semibold text-text-main">All Projects</h1>
                <p class="text-[16px] text-text-muted">Browse through all completed web apps, landing pages, and educational tools.</p>
            </div>

            <!-- Categories Filter -->
            <div class="flex flex-wrap gap-3">
                <button @click="activeCategory = 'all'" :class="activeCategory === 'all' ? 'bg-accent text-white neu-btn-accent' : 'neu-btn text-text-muted hover:text-accent'" class="px-4 py-2 rounded-full text-[13px] font-medium transition-all">All</button>
                <button @click="activeCategory = 'web-app'" :class="activeCategory === 'web-app' ? 'bg-accent text-white neu-btn-accent' : 'neu-btn text-text-muted hover:text-accent'" class="px-4 py-2 rounded-full text-[13px] font-medium transition-all">Web App</button>
                <button @click="activeCategory = 'landing-page'" :class="activeCategory === 'landing-page' ? 'bg-accent text-white neu-btn-accent' : 'neu-btn text-text-muted hover:text-accent'" class="px-4 py-2 rounded-full text-[13px] font-medium transition-all">Landing Page</button>
                <button @click="activeCategory = 'education-web'" :class="activeCategory === 'education-web' ? 'bg-accent text-white neu-btn-accent' : 'neu-btn text-text-muted hover:text-accent'" class="px-4 py-2 rounded-full text-[13px] font-medium transition-all">Education Web</button>
            </div>
        </div>

        <!-- Full Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- Project 1 -->
            <div x-show="activeCategory === 'all' || activeCategory === 'web-app'" class="neu-card overflow-hidden group transition-all flex flex-col justify-between">
                <!-- Frame Atas (Browser Mockup) -->
                <div class="bg-surface border-b border-white/70 p-3 flex items-center gap-2">
                    <div class="flex gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#f43f5e]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#eab308]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#10b981]"></div>
                    </div>
                    <div class="mx-auto neu-inset rounded-md px-4 py-0.5 text-[11px] font-mono text-text-light w-1/2 text-center truncate">
                        https://ai-character-studio-v1.vercel.app
                    </div>
                </div>
                
                <!-- Bagian Preview Gambar -->
                <div class="w-full aspect-video bg-surface relative overflow-hidden">
                    <div class="absolute inset-0 bg-accent/10 opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none"></div>
                    <img src="<?php echo e(asset('assets/images/ai-character-studio.png')); ?>" alt="Ai Character Studio Preview" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                </div>

                <div class="p-8 flex flex-col justify-between flex-grow">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="neu-inset text-accent text-[12px] px-3 py-1 rounded-full font-mono">Web App</span>
                            <span class="text-text-light text-[12px] font-mono">2026</span>
                        </div>
                        <h3 class="text-[24px] font-medium text-text-main mb-3 group-hover:text-accent transition-colors">Ai Character Studio</h3>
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
                        <button @click="selectedProject = { title: 'Ai Character Studio', category: 'Web App', year: '2026', desc: 'Interactive AI roleplay web application with dynamic persona customization, LocalStorage multi-slot state management, and URL/JSON character sharing. Powered by Groq Cloud API via Vercel Serverless Functions and Server-Sent Events (SSE) for real-time token streaming.', tech: ['React.js', 'TypeScript', 'Tailwind CSS', 'Groq API'], link: 'https://ai-character-studio-v1.vercel.app/' }" 
                                class="w-full neu-btn rounded-xl text-text-main hover:text-accent py-2.5 text-[14px] font-medium transition-all flex items-center justify-center gap-2">
                            View Project Details <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>        
            
            <!-- Project 2 -->
            <div x-show="activeCategory === 'all' || activeCategory === 'web-app'" class="neu-card overflow-hidden group transition-all flex flex-col justify-between">
                <!-- Frame Atas (Browser Mockup) -->
                <div class="bg-surface border-b border-white/70 p-3 flex items-center gap-2">
                    <div class="flex gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#f43f5e]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#eab308]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#10b981]"></div>
                    </div>
                    <div class="mx-auto neu-inset rounded-md px-4 py-0.5 text-[11px] font-mono text-text-light w-1/2 text-center truncate">
                        https://duoweb.xo.je
                    </div>
                </div>
                
                <!-- Bagian Preview Gambar -->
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
            
            <!-- Project 3 -->
            <div x-show="activeCategory === 'all' || activeCategory === 'landing-page'" class="neu-card overflow-hidden group transition-all flex flex-col justify-between">
                <!-- Frame Atas (Browser Mockup) -->
                <div class="bg-surface border-b border-white/70 p-3 flex items-center gap-2">
                    <div class="flex gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#f43f5e]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#eab308]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#10b981]"></div>
                    </div>
                    <div class="mx-auto neu-inset rounded-md px-4 py-0.5 text-[11px] font-mono text-text-light w-1/2 text-center truncate">
                        https://benarrr-finance.app
                    </div>
                </div>
                
                <!-- Bagian Preview Gambar -->
                <div class="w-full aspect-video bg-surface relative overflow-hidden">
                    <div class="absolute inset-0 bg-accent/10 opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none"></div>
                    <img src="<?php echo e(asset('assets/images/benarrr.png')); ?>" alt="Benarrr Finance Preview" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                </div>

                <div class="p-8 flex flex-col justify-between flex-grow">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="neu-inset text-accent text-[12px] px-3 py-1 rounded-full font-mono">Landing Page</span>
                            <span class="text-text-light text-[12px] font-mono">2025</span>
                        </div>
                        <h3 class="text-[24px] font-medium text-text-main mb-3 group-hover:text-accent transition-colors">Benarrr Finance</h3>
                        <p class="text-[15px] text-text-muted leading-relaxed mb-6">
                            SaaS landing page designed for freelance client financial tracking with clean responsive layout patterns.
                        </p>
                    </div>
                    <div>
                        <div class="flex gap-2 flex-wrap mb-6">
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">HTML5</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Tailwind CSS</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">JavaScript</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Responsive</span>
                        </div>
                        <button @click="selectedProject = { title: 'Benarrr Finance', category: 'Landing Page', year: '2025', desc: 'Comprehensive SaaS landing page created for freelance managers. Built based on BuildWithAngga curriculum with high responsiveness and clean UI design.', tech: ['Tailwind CSS', 'JavaScript', 'HTML5'], link: 'https://benarrrfinance.netlify.app/' }" 
                                class="w-full neu-btn rounded-xl text-text-main hover:text-accent py-2.5 text-[14px] font-medium transition-all flex items-center justify-center gap-2">
                            View Project Details <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Project 4 -->
            <div x-show="activeCategory === 'all' || activeCategory === 'web-app'" class="neu-card overflow-hidden group transition-all flex flex-col justify-between">
                <!-- Frame Atas (Browser Mockup) -->
                <div class="bg-surface border-b border-white/70 p-3 flex items-center gap-2">
                    <div class="flex gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#f43f5e]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#eab308]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#10b981]"></div>
                    </div>
                    <div class="mx-auto neu-inset rounded-md px-4 py-0.5 text-[11px] font-mono text-text-light w-1/2 text-center truncate">
                        https://desasukamulih.page.gd
                    </div>
                </div>
                
                <!-- Bagian Preview Gambar -->
                <div class="w-full aspect-video bg-surface relative overflow-hidden">
                    <div class="absolute inset-0 bg-accent/10 opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none"></div>
                    <img src="<?php echo e(asset('assets/images/desasukamulih.png')); ?>" alt="Desa Sukamulih Profile Website Preview" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                </div>

                <div class="p-8 flex flex-col justify-between flex-grow">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="neu-inset text-accent text-[12px] px-3 py-1 rounded-full font-mono">Web App</span>
                            <span class="text-text-light text-[12px] font-mono">2026</span>
                        </div>
                        <h3 class="text-[24px] font-medium text-text-main mb-3 group-hover:text-accent transition-colors">Desa Sukamulih Profile Website</h3>
                        <p class="text-[15px] text-text-muted leading-relaxed mb-6">
                            Official government profile website for Desa Sukamulih featuring organizational structure, resident information, and municipal services.
                        </p>
                    </div>
                    <div>
                        <div class="flex gap-2 flex-wrap mb-6">
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">PHP</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">MySQL</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Tailwind CSS</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Admin Panel</span>
                        </div>
                        <button @click="selectedProject = { title: 'Desa Sukamulih Profile Website', category: 'Web App', year: '2026', desc: 'Official government profile website for Desa Sukamulih featuring organizational structure, resident information, and municipal services. Built with clean PHP architecture and army green design system.', tech: ['PHP', 'MySQL', 'Tailwind CSS', 'Admin Panel'], link: 'https://desasukamulih.page.gd/' }" 
                                class="w-full neu-btn rounded-xl text-text-main hover:text-accent py-2.5 text-[14px] font-medium transition-all flex items-center justify-center gap-2">
                            View Project Details <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Project 5 -->
            <div x-show="activeCategory === 'all' || activeCategory === 'education-web'" class="neu-card overflow-hidden group transition-all flex flex-col justify-between">
                <!-- Frame Atas (Browser Mockup) -->
                <div class="bg-surface border-b border-white/70 p-3 flex items-center gap-2">
                    <div class="flex gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#f43f5e]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#eab308]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#10b981]"></div>
                    </div>
                    <div class="mx-auto neu-inset rounded-md px-4 py-0.5 text-[11px] font-mono text-text-light w-1/2 text-center truncate">
                        https://3x3linearsolver.netlify.app
                    </div>
                </div>
                
                <!-- Bagian Preview Gambar -->
                <div class="w-full aspect-video bg-surface relative overflow-hidden">
                    <div class="absolute inset-0 bg-accent/10 opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none"></div>
                    <img src="<?php echo e(asset('assets/images/3x3linearsolver.png')); ?>" alt="3x3 Linear Solver Preview" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                </div>

                <div class="p-8 flex flex-col justify-between flex-grow">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="neu-inset text-accent text-[12px] px-3 py-1 rounded-full font-mono">Education Web</span>
                            <span class="text-text-light text-[12px] font-mono">2025</span>
                        </div>
                        <h3 class="text-[24px] font-medium text-text-main mb-3 group-hover:text-accent transition-colors">3x3 Linear Solver</h3>
                        <p class="text-[15px] text-text-muted leading-relaxed mb-6">
                            Interactive web app to solve 3x3 systems of linear equations using Gauss-Jordan Elimination and Inverse Matrix methods.
                        </p>
                    </div>
                    <div>
                        <div class="flex gap-2 flex-wrap mb-6">
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">HTML5</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Tailwind CSS</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">JavaScript</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Math.js</span>
                        </div>
                        <button @click="selectedProject = { title: '3x3 Linear Solver', category: 'Education Web', year: '2025', desc: 'Interactive web app to solve 3x3 systems of linear equations using Gauss-Jordan Elimination and Inverse Matrix methods. Built with Tailwind CSS and Math.js as a Numerical Methods course project.', tech: ['HTML5', 'Tailwind CSS', 'JavaScript', 'Math.js'], link: 'https://3x3linearsolver.netlify.app/' }" 
                                class="w-full neu-btn rounded-xl text-text-main hover:text-accent py-2.5 text-[14px] font-medium transition-all flex items-center justify-center gap-2">
                            View Project Details <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Project 6 -->
            <div x-show="activeCategory === 'all' || activeCategory === 'web-app'" class="neu-card overflow-hidden group transition-all flex flex-col justify-between">
                <!-- Frame Atas (Browser Mockup) -->
                <div class="bg-surface border-b border-white/70 p-3 flex items-center gap-2">
                    <div class="flex gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#f43f5e]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#eab308]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#10b981]"></div>
                    </div>
                    <div class="mx-auto neu-inset rounded-md px-4 py-0.5 text-[11px] font-mono text-text-light w-1/2 text-center truncate">
                        https://undangan-resi-piki.loveslife.biz/
                    </div>
                </div>
                
                <!-- Bagian Preview Gambar -->
                <div class="w-full aspect-video bg-surface relative overflow-hidden">
                    <div class="absolute inset-0 bg-accent/10 opacity-0 group-hover:opacity-100 transition-opacity z-10 pointer-events-none"></div>
                    <img src="<?php echo e(asset('assets/images/resi&piki.png')); ?>" alt="Wedding Digital Invitation Preview" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                </div>

                <div class="p-8 flex flex-col justify-between flex-grow">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="neu-inset text-accent text-[12px] px-3 py-1 rounded-full font-mono">Web App</span>
                            <span class="text-text-light text-[12px] font-mono">2026</span>
                        </div>
                        <h3 class="text-[24px] font-medium text-text-main mb-3 group-hover:text-accent transition-colors">Wedding Digital Invitation</h3>
                        <p class="text-[15px] text-text-muted leading-relaxed mb-6">
                            Elegant digital wedding invitation web app. Features interactive guest RSVP system, dynamic comments section powered by REST API, and admin panel.
                        </p>
                    </div>
                    <div>
                        <div class="flex gap-2 flex-wrap mb-6">
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Tailwind CSS</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">JavaScript</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">PHP</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">REST API</span>
                            <span class="text-[12px] text-text-muted neu-inset px-2.5 py-1 rounded-md">Admin Panel</span>
                        </div>
                        <button @click="selectedProject = { title: 'Wedding Digital Invitation', category: 'Web App', year: '2026', desc: 'Elegant digital wedding invitation web app with premium dark theme and gold accents. Features interactive guest RSVP system, dynamic comments section powered by REST API, admin panel for managing invitations, and fully responsive design.', tech: ['HTML5', 'Tailwind CSS', 'JavaScript', 'PHP', 'REST API', 'Admin Panel'], link: 'https://undangan-resi-piki.loveslife.biz/' }" 
                                class="w-full neu-btn rounded-xl text-text-main hover:text-accent py-2.5 text-[14px] font-medium transition-all flex items-center justify-center gap-2">
                            View Project Details <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </main>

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
                <a :href="selectedProject?.link" target="_blank" rel="noopener noreferrer" class="flex-1 bg-accent text-white text-center font-medium py-3 rounded-xl hover:bg-text-main transition-colors neu-btn-accent">
                    Visit Live Demo <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-xs"></i>
                </a>
                <button @click="selectedProject = null" class="px-6 neu-btn rounded-xl text-text-muted hover:text-text-main py-3 transition-all">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="border-t border-white/70 py-8 text-center bg-surface">
        <p class="text-[14px] text-text-light">© 2026 aleeverse</p>
    </footer>

</body>
</html><?php /**PATH C:\laragon\www\aleeverse\resources\views/projects.blade.php ENDPATH**/ ?>