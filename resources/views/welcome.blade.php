<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LAMP Hosting — Server NVMe cepat, SSL gratis, backup harian, dan support 24/7. Hosting Indonesia terpercaya.">
    <title>LAMP Hosting — Cepat. Aman. Tanpa Ribet.</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="relative min-h-screen bg-[#070A12] overflow-x-hidden">

    {{-- Noise Overlay --}}
    <div class="noise-overlay"></div>

    {{-- Background Gradients --}}
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-0 right-0 w-[60vw] h-[60vh] opacity-30" style="background:radial-gradient(ellipse at 70% 20%,rgba(0,240,255,.15) 0%,transparent 50%)"></div>
        <div class="absolute bottom-0 left-0 w-[50vw] h-[50vh] opacity-20" style="background:radial-gradient(ellipse at 20% 80%,rgba(184,41,247,.12) 0%,transparent 50%)"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[80vw] h-[80vh] opacity-10" style="background:radial-gradient(ellipse at center,rgba(41,121,255,.1) 0%,transparent 60%)"></div>
    </div>

    {{-- ===== NAVBAR ===== --}}
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-transparent py-5">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between">
                {{-- Logo --}}
                <a href="#" id="logo-link" class="flex items-center gap-2 group">
                    <div class="relative w-9 h-9 rounded-xl bg-gradient-to-br from-[#00F0FF] to-[#2979FF] flex items-center justify-center group-hover:shadow-lg group-hover:shadow-[#00F0FF]/30 transition-shadow duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[#070A12]"><path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/></svg>
                    </div>
                    <span class="text-xl font-bold text-[#F4F7FF] tracking-tight">LAMP</span>
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center gap-8">
                    <button data-scroll="#features" class="nav-link text-sm font-medium text-[#A7B1C8] hover:text-[#00F0FF] transition-colors duration-300 relative group">Produk<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-[#00F0FF] to-[#2979FF] group-hover:w-full transition-all duration-300"></span></button>
                    <button data-scroll="#techspecs" class="nav-link text-sm font-medium text-[#A7B1C8] hover:text-[#00F0FF] transition-colors duration-300 relative group">Fitur<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-[#00F0FF] to-[#2979FF] group-hover:w-full transition-all duration-300"></span></button>
                    <button data-scroll="#pricing" class="nav-link text-sm font-medium text-[#A7B1C8] hover:text-[#00F0FF] transition-colors duration-300 relative group">Harga<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-[#00F0FF] to-[#2979FF] group-hover:w-full transition-all duration-300"></span></button>
                    <button data-scroll="#footer" class="nav-link text-sm font-medium text-[#A7B1C8] hover:text-[#00F0FF] transition-colors duration-300 relative group">Dukungan<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-[#00F0FF] to-[#2979FF] group-hover:w-full transition-all duration-300"></span></button>
                </div>

                {{-- Desktop CTA --}}
                <div class="hidden md:block">
                    <button data-scroll="#" class="btn-gradient px-5 py-2.5 text-sm"><span>Create a new Website!</span></button>
                </div>

                {{-- Mobile Hamburger --}}
                <button id="hamburger" class="md:hidden p-2 text-[#F4F7FF]">
                    <svg id="icon-menu" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/></svg>
                    <svg id="icon-close" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 hidden"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>

            {{-- Mobile Menu --}}
            <div id="mobile-menu" class="md:hidden overflow-hidden transition-all duration-300 max-h-0">
                <div class="glass rounded-2xl p-4 space-y-3 mt-4">
                    <button data-scroll="#features" class="nav-link block w-full text-left px-4 py-3 text-[#A7B1C8] hover:text-[#00F0FF] hover:bg-white/5 rounded-xl transition-all duration-300">Produk</button>
                    <button data-scroll="#techspecs" class="nav-link block w-full text-left px-4 py-3 text-[#A7B1C8] hover:text-[#00F0FF] hover:bg-white/5 rounded-xl transition-all duration-300">Fitur</button>
                    <button data-scroll="#pricing" class="nav-link block w-full text-left px-4 py-3 text-[#A7B1C8] hover:text-[#00F0FF] hover:bg-white/5 rounded-xl transition-all duration-300">Harga</button>
                    <button data-scroll="#footer" class="nav-link block w-full text-left px-4 py-3 text-[#A7B1C8] hover:text-[#00F0FF] hover:bg-white/5 rounded-xl transition-all duration-300">Dukungan</button>
                    <button data-scroll="#" class="nav-link w-full btn-gradient px-5 py-3 text-sm mt-2"><span>Create a new Website!</span></button>
                </div>
            </div>
        </div>
    </nav>

    <main class="relative z-10">

        {{-- ===== HERO ===== --}}
        <section class="relative min-h-screen flex items-center pt-20 pb-16 overflow-hidden">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] opacity-40 animate-pulse-glow" style="background:radial-gradient(circle,rgba(0,240,255,.2) 0%,transparent 60%)"></div>
            <div class="max-w-7xl mx-auto px-6 lg:px-8 w-full">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-8 items-center">
                    <div class="space-y-8 reveal">
                        <div class="space-y-2">
                            <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-bold leading-[0.95] tracking-tight">
                                <span class="text-[#F4F7FF]">Hosting</span><br>
                                <span class="gradient-text">Cepat. Aman.</span><br>
                                <span class="text-[#F4F7FF]">Tanpa Ribet.</span>
                            </h1>
                        </div>
                        <p class="text-lg text-[#A7B1C8] max-w-lg leading-relaxed reveal" data-delay="200">Server NVMe, SSL gratis, backup harian, dan support 24/7—siap online dalam menit.</p>
                        <div class="flex flex-wrap gap-4 reveal" data-delay="300">
                            <button data-scroll="#pricing" class="btn-gradient px-8 py-4 text-base flex items-center gap-2 group">
                                <span>Mulai Gratis</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 group-hover:translate-x-1 transition-transform"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </button>
                            <button data-scroll="#pricing" class="btn-outline px-8 py-4 text-base">Lihat Paket</button>
                        </div>
                        <div class="flex items-center gap-4 text-sm text-[#A7B1C8] reveal" data-delay="400">
                            <span class="flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 text-[#00FF9D]"><path d="M20 6 9 17l-5-5"/></svg>
                                Tidak perlu kartu kredit
                            </span>
                            <span class="w-1 h-1 rounded-full bg-[#A7B1C8]"></span>
                            <span class="flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 text-[#00FF9D]"><path d="M20 6 9 17l-5-5"/></svg>
                                Setup instan
                            </span>
                        </div>
                    </div>

                    {{-- Hero Image & Floating Cards --}}
                    <div class="relative h-[500px] lg:h-[600px]">
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[90%] max-w-[500px]">
                            <div class="reveal" data-delay="200">
                                <img src="{{ asset('images/server-cluster.png') }}" alt="Server Cluster" class="w-full h-auto animate-float drop-shadow-2xl" style="filter:drop-shadow(0 0 60px rgba(0,240,255,.2))">
                            </div>
                        </div>
                        {{-- Floating info cards --}}
                        <div class="absolute top-[5%] right-[0%] w-44 reveal" data-delay="500" style="animation:float 4s ease-in-out infinite">
                            <div class="neon-card p-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#00F0FF]/20 to-[#2979FF]/20 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[#00F0FF]"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-semibold text-[#F4F7FF]">Uptime 99.9%</h4>
                                        <p class="text-xs text-[#A7B1C8] mt-0.5">Monitoring real-time</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-[40%] right-[-5%] w-44 reveal" data-delay="700" style="animation:float 5s ease-in-out infinite .5s">
                            <div class="neon-card p-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#00F0FF]/20 to-[#2979FF]/20 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[#00F0FF]"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-semibold text-[#F4F7FF]">Backup Otomatis</h4>
                                        <p class="text-xs text-[#A7B1C8] mt-0.5">Harian + mingguan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="absolute bottom-[10%] right-[5%] w-44 reveal" data-delay="900" style="animation:float 6s ease-in-out infinite 1s">
                            <div class="neon-card p-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#00F0FF]/20 to-[#2979FF]/20 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[#00F0FF]"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-semibold text-[#F4F7FF]">Support 24/7</h4>
                                        <p class="text-xs text-[#A7B1C8] mt-0.5">Chat & tiket</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Floating dots --}}
                        <div class="absolute top-[20%] left-[10%] w-3 h-3 rounded-full bg-[#00F0FF] opacity-60" style="animation:float 3s ease-in-out infinite"></div>
                        <div class="absolute bottom-[25%] left-[15%] w-2 h-2 rounded-full bg-[#B829F7] opacity-50" style="animation:float 4s ease-in-out infinite 1s"></div>
                        <div class="absolute top-[60%] right-[20%] w-2.5 h-2.5 rounded-full bg-[#2979FF] opacity-40" style="animation:float 3.5s ease-in-out infinite .5s"></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== FEATURES ===== --}}
        <section id="features" class="relative py-24 lg:py-32">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] opacity-20" style="background:radial-gradient(circle,rgba(41,121,255,.15) 0%,transparent 50%)"></div>
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative">
                <div class="text-center max-w-2xl mx-auto mb-16 reveal">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#F4F7FF] mb-4">Semua yang kamu butuhkan—<span class="gradient-text">dalam satu dasbor</span>.</h2>
                    <p class="text-lg text-[#A7B1C8]">Dari SSL hingga staging, semua sudah termasuk.</p>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @php
                    $features = [
                        ['icon' => 'lock', 'title' => 'SSL Gratis', 'desc' => 'Auto-install & renewal untuk semua domain.', 'gradient' => 'from-[#00F0FF] to-[#2979FF]'],
                        ['icon' => 'hard-drive', 'title' => 'NVMe Storage', 'desc' => 'I/O tinggi, load cepat, performa maksimal.', 'gradient' => 'from-[#2979FF] to-[#B829F7]'],
                        ['icon' => 'git-branch', 'title' => 'Staging 1-Klik', 'desc' => 'Uji perubahan tanpa ganggu produksi.', 'gradient' => 'from-[#B829F7] to-[#FF2BD6]'],
                        ['icon' => 'database-backup', 'title' => 'Backup Harian', 'desc' => 'Restore data dalam hitungan menit.', 'gradient' => 'from-[#00FF9D] to-[#00F0FF]'],
                        ['icon' => 'shield', 'title' => 'Firewall & WAF', 'desc' => 'Proteksi dari ancaman umum & DDoS.', 'gradient' => 'from-[#FF2BD6] to-[#B829F7]'],
                        ['icon' => 'headphones', 'title' => 'Support 24/7', 'desc' => 'Chat & tiket responsif kapan saja.', 'gradient' => 'from-[#2979FF] to-[#00F0FF]'],
                    ];
                    @endphp
                    @foreach($features as $i => $f)
                    <div class="group reveal" data-delay="{{ $i * 100 + 200 }}">
                        <div class="neon-card p-6 h-full hover:scale-[1.02] hover:shadow-xl hover:shadow-[#00F0FF]/10 transition-all duration-300">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br {{ $f['gradient'] }} bg-opacity-20 flex items-center justify-center mb-5 group-hover:scale-110 transition-transform duration-300">
                                <div class="w-12 h-12 rounded-xl bg-[#0B0F1C] flex items-center justify-center">
                                    @switch($f['icon'])
                                        @case('lock')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#00F0FF]"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                            @break
                                        @case('hard-drive')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#00F0FF]"><line x1="22" x2="2" y1="12" y2="12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/><line x1="6" x2="6.01" y1="16" y2="16"/><line x1="10" x2="10.01" y1="16" y2="16"/></svg>
                                            @break
                                        @case('git-branch')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#00F0FF]"><line x1="6" x2="6" y1="3" y2="15"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M18 9a9 9 0 0 1-9 9"/></svg>
                                            @break
                                        @case('database-backup')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#00F0FF]"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>
                                            @break
                                        @case('shield')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#00F0FF]"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
                                            @break
                                        @case('headphones')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#00F0FF]"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></svg>
                                            @break
                                    @endswitch
                                </div>
                            </div>
                            <h3 class="text-xl font-semibold text-[#F4F7FF] mb-2 group-hover:text-[#00F0FF] transition-colors duration-300">{{ $f['title'] }}</h3>
                            <p class="text-[#A7B1C8] leading-relaxed">{{ $f['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== TECH SPECS ===== --}}
        <section id="techspecs" class="relative py-24 lg:py-32 overflow-hidden">
            <div class="absolute inset-0" style="background:radial-gradient(ellipse at center,transparent 0%,rgba(7,10,18,.8) 100%)"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] opacity-30" style="background:radial-gradient(circle,rgba(0,240,255,.1) 0%,transparent 60%)"></div>
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative">
                <div class="grid lg:grid-cols-2 gap-16 items-start">
                    <div class="space-y-6 reveal">
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#F4F7FF] leading-tight">Dibangun untuk <span class="gradient-text">kecepatan</span> & <span class="gradient-text">keandalan</span>.</h2>
                        <p class="text-lg text-[#A7B1C8] leading-relaxed max-w-lg">Stack modern, caching cerdas, dan jaringan global—agar situsmu selalu responsif.</p>
                    </div>
                    <div class="space-y-4 reveal" data-delay="200">
                        @php
                        $techSpecs = [
                            'PHP 8.2 / 8.3 (pilih versi)',
                            'Redis & OPcache siap pakai',
                            'HTTP/3 + Brotli compression',
                            'CDN included (regional edge)',
                            'DDoS protection & WAF',
                            'Git & WP-CLI via terminal',
                        ];
                        @endphp
                        @foreach($techSpecs as $i => $spec)
                        <div class="flex items-center gap-4 p-4 rounded-xl bg-white/[0.02] border border-white/[0.05] hover:border-[#00F0FF]/30 hover:bg-white/[0.04] transition-all duration-300 reveal" data-delay="{{ $i * 80 + 300 }}">
                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-[#00F0FF]/20 to-[#2979FF]/20 flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 text-[#00F0FF]"><path d="M20 6 9 17l-5-5"/></svg>
                            </div>
                            <span class="text-[#F4F7FF]">{{ $spec }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="grid sm:grid-cols-3 gap-6 mt-16">
                    @php
                    $stats = [
                        ['icon' => 'rocket', 'value' => '< 30 detik', 'label' => 'Deploy pertama'],
                        ['icon' => 'trending-up', 'value' => '99.9%', 'label' => 'Uptime SLA'],
                        ['icon' => 'globe', 'value' => 'Global', 'label' => 'Jaringan edge'],
                    ];
                    @endphp
                    @foreach($stats as $i => $stat)
                    <div class="neon-card p-6 text-center reveal" data-delay="{{ $i * 100 + 600 }}">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[#00F0FF]/20 to-[#2979FF]/20 flex items-center justify-center mx-auto mb-4">
                            @if($stat['icon'] === 'rocket')
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#00F0FF]"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/></svg>
                            @elseif($stat['icon'] === 'trending-up')
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#00F0FF]"><path d="M16 7h6v6"/><path d="m22 7-8.5 8.5-5-5L2 17"/></svg>
                            @else
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#00F0FF]"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                            @endif
                        </div>
                        <div class="text-3xl lg:text-4xl font-bold gradient-text mb-1">{{ $stat['value'] }}</div>
                        <div class="text-sm text-[#A7B1C8]">{{ $stat['label'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== PRICING ===== --}}
        <section id="pricing" class="relative py-24 lg:py-32">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] opacity-20" style="background:radial-gradient(circle,rgba(184,41,247,.15) 0%,transparent 50%)"></div>
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative">
                <div class="text-center max-w-2xl mx-auto mb-12 reveal">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#F4F7FF] mb-4">Pilih paket yang <span class="gradient-text">cocok</span>.</h2>
                    <p class="text-lg text-[#A7B1C8]">Bisa upgrade/downgrade kapan saja—tanpa biaya tersembunyi.</p>
                </div>
                {{-- Toggle --}}
                <div class="flex items-center justify-center gap-4 mb-12 reveal" data-delay="100">
                    <span id="label-monthly" class="text-sm font-medium text-[#F4F7FF]">Bulanan</span>
                    <button id="pricing-toggle" class="relative w-14 h-7 rounded-full bg-white/10 p-1 transition-colors duration-300">
                        <div id="toggle-knob" class="w-5 h-5 rounded-full bg-gradient-to-r from-[#00F0FF] to-[#2979FF] transition-transform duration-300 translate-x-0"></div>
                    </button>
                    <span id="label-yearly" class="text-sm font-medium text-[#A7B1C8]">Tahunan</span>
                    <span id="yearly-badge" class="text-xs px-2 py-1 rounded-full bg-[#00FF9D]/20 text-[#00FF9D] font-medium hidden">Hemat 2 bulan</span>
                </div>
                {{-- Cards --}}
                <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                    @php
                    $plans = [
                        ['name'=>'Starter','desc'=>'Untuk personal & project kecil','monthly'=>35000,'yearly'=>350000,'features'=>['1 website','10 GB NVMe SSD','Unlimited bandwidth','SSL Gratis','Support email'],'cta'=>'Pilih Starter','popular'=>false],
                        ['name'=>'Pro','desc'=>'Untuk professional & bisnis','monthly'=>89000,'yearly'=>890000,'features'=>['10 website','50 GB NVMe SSD','Unlimited bandwidth','SSL Gratis','Staging 1-klik','Backup harian','Support prioritas'],'cta'=>'Pilih Pro','popular'=>true],
                        ['name'=>'Bisnis','desc'=>'Untuk enterprise & agency','monthly'=>179000,'yearly'=>1790000,'features'=>['Unlimited website','100 GB NVMe SSD','Unlimited bandwidth','SSL Gratis','Staging 1-klik','Backup harian','Support prioritas','WAF+ & DDoS Pro'],'cta'=>'Pilih Bisnis','popular'=>false],
                    ];
                    @endphp
                    @foreach($plans as $i => $plan)
                    <div class="reveal" data-delay="{{ $i * 150 + 200 }}">
                        <div class="relative h-full rounded-3xl p-6 lg:p-8 {{ $plan['popular'] ? 'pricing-card-popular' : 'bg-white/[0.02] border border-white/[0.06]' }} hover:scale-[1.02] hover:shadow-xl transition-all duration-300">
                            @if($plan['popular'])
                            <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                                <div class="flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-gradient-to-r from-[#00F0FF] to-[#2979FF] text-[#070A12] text-xs font-semibold">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5"><path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"/><path d="M20 2v4"/><path d="M22 4h-4"/><circle cx="4" cy="20" r="2"/></svg>
                                    Paling Populer
                                </div>
                            </div>
                            @endif
                            <div class="mb-6">
                                <h3 class="text-xl font-semibold text-[#F4F7FF] mb-1">{{ $plan['name'] }}</h3>
                                <p class="text-sm text-[#A7B1C8]">{{ $plan['desc'] }}</p>
                            </div>
                            <div class="mb-6">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-4xl lg:text-5xl font-bold gradient-text pricing-amount" data-monthly="{{ $plan['monthly'] }}" data-yearly="{{ $plan['yearly'] }}">Rp{{ number_format($plan['monthly'], 0, ',', '.') }}</span>
                                    <span class="text-[#A7B1C8]">/bln</span>
                                </div>
                                <p class="text-sm text-[#00FF9D] mt-1 yearly-total hidden">Rp{{ number_format($plan['yearly'], 0, ',', '.') }}/tahun</p>
                            </div>
                            <ul class="space-y-3 mb-8">
                                @foreach($plan['features'] as $feat)
                                <li class="flex items-start gap-3">
                                    <div class="w-5 h-5 rounded-full bg-[#00F0FF]/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3 text-[#00F0FF]"><path d="M20 6 9 17l-5-5"/></svg>
                                    </div>
                                    <span class="text-sm text-[#A7B1C8]">{{ $feat }}</span>
                                </li>
                                @endforeach
                            </ul>
                            <button class="w-full py-3.5 rounded-xl font-semibold text-sm transition-all duration-300 {{ $plan['popular'] ? 'btn-gradient' : 'btn-outline' }}">
                                @if($plan['popular'])<span>{{ $plan['cta'] }}</span>@else{{ $plan['cta'] }}@endif
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== COMPARISON ===== --}}
        <section class="relative py-24 lg:py-32">
            <div class="absolute top-1/2 right-0 w-[500px] h-[500px] opacity-15" style="background:radial-gradient(circle,rgba(41,121,255,.15) 0%,transparent 60%)"></div>
            <div class="max-w-5xl mx-auto px-6 lg:px-8 relative">
                <div class="text-center max-w-xl mx-auto mb-12 reveal">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#F4F7FF] mb-4">Bandingkan <span class="gradient-text">fitur</span>.</h2>
                    <p class="text-lg text-[#A7B1C8]">Pilih paket yang sesuai kebutuhanmu.</p>
                </div>
                <div class="overflow-x-auto reveal" data-delay="200">
                    <table class="w-full min-w-[600px]">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="text-left py-4 px-4 text-[#A7B1C8] font-medium">Fitur</th>
                                <th class="text-center py-4 px-4 text-[#F4F7FF] font-semibold">Starter</th>
                                <th class="text-center py-4 px-4"><span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gradient-to-r from-[#00F0FF]/20 to-[#2979FF]/20 text-[#00F0FF] text-sm font-semibold">Pro</span></th>
                                <th class="text-center py-4 px-4 text-[#F4F7FF] font-semibold">Bisnis</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $comparisons = [
                                ['name'=>'Website','s'=>'1','p'=>'10','b'=>'Unlimited'],
                                ['name'=>'Storage NVMe','s'=>'10 GB','p'=>'50 GB','b'=>'100 GB'],
                                ['name'=>'Bandwidth','s'=>'Unlimited','p'=>'Unlimited','b'=>'Unlimited'],
                                ['name'=>'SSL Gratis','s'=>true,'p'=>true,'b'=>true],
                                ['name'=>'Staging','s'=>false,'p'=>true,'b'=>true],
                                ['name'=>'Backup Harian','s'=>false,'p'=>true,'b'=>true],
                                ['name'=>'Prioritas Support','s'=>false,'p'=>false,'b'=>true],
                                ['name'=>'WAF+','s'=>false,'p'=>false,'b'=>true],
                                ['name'=>'DDoS Protection','s'=>'Basic','p'=>'Standard','b'=>'Advanced'],
                                ['name'=>'Git & WP-CLI','s'=>true,'p'=>true,'b'=>true],
                                ['name'=>'Redis & OPcache','s'=>false,'p'=>true,'b'=>true],
                                ['name'=>'CDN Included','s'=>false,'p'=>true,'b'=>true],
                            ];
                            @endphp
                            @foreach($comparisons as $i => $row)
                            <tr class="border-b border-white/5 hover:bg-white/[0.02] transition-colors duration-300 reveal" data-delay="{{ $i * 50 + 300 }}">
                                <td class="py-4 px-4 text-[#A7B1C8]">{{ $row['name'] }}</td>
                                @foreach(['s','p','b'] as $col)
                                <td class="text-center py-4 px-4 {{ $col === 'p' ? 'bg-gradient-to-b from-[#00F0FF]/5 to-transparent' : '' }}">
                                    @if(is_bool($row[$col]))
                                        @if($row[$col])
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[#00FF9D] mx-auto"><path d="M20 6 9 17l-5-5"/></svg>
                                        @else
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[#A7B1C8]/50 mx-auto"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                        @endif
                                    @else
                                    <span class="text-[#F4F7FF]">{{ $row[$col] }}</span>
                                    @endif
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- ===== TESTIMONIALS ===== --}}
        <section class="relative py-24 lg:py-32 overflow-hidden">
            <div class="absolute top-1/3 left-1/4 w-[500px] h-[500px] opacity-20" style="background:radial-gradient(circle,rgba(0,240,255,.1) 0%,transparent 60%)"></div>
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative">
                <div class="max-w-xl mb-16 reveal">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#F4F7FF] mb-4">Diterbangkan oleh <span class="gradient-text">developer</span> & <span class="gradient-text">pemilik bisnis</span>.</h2>
                    <p class="text-lg text-[#A7B1C8]">Dari landing page hingga e-commerce.</p>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @php
                    $testimonials = [
                        ['q'=>'Migrasi seamless—downtime hampir nol. Tim support sangat membantu.','n'=>'Andi Wijaya','r'=>'Web Developer','a'=>'AW'],
                        ['q'=>'Staging-nya bikin deploy jadi tenang. Tidak perlu khawatir error di production.','n'=>'Dewi Kusuma','r'=>'Freelancer','a'=>'DK'],
                        ['q'=>'Supportnya ngerti teknis, bukan template. Problem solve dalam hitungan menit.','n'=>'Budi Santoso','r'=>'Tech Lead','a'=>'BS'],
                        ['q'=>'Harganya jujur, performanya konsisten. Tidak ada biaya tersembunyi.','n'=>'Siti Rahayu','r'=>'Startup Founder','a'=>'SR'],
                        ['q'=>'Backup harian itu penyelamat. Pernah restore data dalam 5 menit.','n'=>'Rudi Hartono','r'=>'E-commerce Owner','a'=>'RH'],
                        ['q'=>'Dashboard-nya bersih & cepat. Semua fitur mudah diakses.','n'=>'Maya Sari','r'=>'UI/UX Designer','a'=>'MS'],
                        ['q'=>'SSL & cache otomatis—satu klik. Hemat waktu banget.','n'=>'Fajar Pratama','r'=>'Full Stack Dev','a'=>'FP'],
                        ['q'=>'Rekomendasi buat tim kecil yang butuh hosting andal dan terjangkau.','n'=>'Lina Tan','r'=>'Agency Owner','a'=>'LT'],
                    ];
                    @endphp
                    @foreach($testimonials as $i => $t)
                    <div class="reveal" data-delay="{{ $i * 80 + 200 }}">
                        <div class="neon-card p-5 h-full hover:scale-[1.02] hover:shadow-lg hover:shadow-[#00F0FF]/5 transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#00F0FF]/40 mb-3"><path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/></svg>
                            <p class="text-sm text-[#A7B1C8] leading-relaxed mb-4">"{{ $t['q'] }}"</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#00F0FF]/30 to-[#B829F7]/30 flex items-center justify-center text-sm font-semibold text-[#F4F7FF]">{{ $t['a'] }}</div>
                                <div>
                                    <div class="text-sm font-medium text-[#F4F7FF]">{{ $t['n'] }}</div>
                                    <div class="text-xs text-[#A7B1C8]">{{ $t['r'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== MIGRATION ===== --}}
        <section class="relative py-24 lg:py-32 overflow-hidden">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] opacity-30" style="background:radial-gradient(circle,rgba(0,240,255,.12) 0%,transparent 60%)"></div>
            <div class="max-w-4xl mx-auto px-6 lg:px-8 relative">
                <div class="reveal">
                    <div class="neon-card p-8 lg:p-12">
                        <div class="grid lg:grid-cols-[auto,1fr] gap-8 lg:gap-12 items-center">
                            <div class="flex justify-center reveal" data-delay="200">
                                <div class="w-28 h-28 lg:w-36 lg:h-36 rounded-3xl bg-gradient-to-br from-[#00F0FF]/20 to-[#2979FF]/20 flex items-center justify-center">
                                    <div class="w-20 h-20 lg:w-28 lg:h-28 rounded-2xl bg-[#0B0F1C] flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-10 h-10 lg:w-14 lg:h-14 text-[#00F0FF]"><path d="M21 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v3"/><path d="M21 16v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3"/><path d="m7 11 5 5 5-5"/><path d="M12 4v12"/></svg>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-6">
                                <div class="reveal" data-delay="300">
                                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#F4F7FF] mb-3">Pindah ke LAMP—<span class="gradient-text">gratis</span>.</h2>
                                    <p class="text-[#A7B1C8] leading-relaxed max-w-lg">Tim kami bantu migrasi dari host lama: file, database, email, dan DNS—tanpa downtime.</p>
                                </div>
                                <div class="flex flex-wrap gap-3 reveal" data-delay="400">
                                    @foreach(['File & Database','Email','DNS'] as $badge)
                                    <div class="flex items-center gap-2 px-4 py-2 rounded-full bg-white/[0.03] border border-white/[0.06]">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 text-[#00F0FF]">
                                            @if($badge === 'File & Database')<rect width="20" height="8" x="2" y="2" rx="2" ry="2"/><rect width="20" height="8" x="2" y="14" rx="2" ry="2"/><line x1="6" x2="6.01" y1="6" y2="6"/><line x1="6" x2="6.01" y1="18" y2="18"/>
                                            @elseif($badge === 'Email')<path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/>
                                            @else<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>
                                            @endif
                                        </svg>
                                        <span class="text-sm text-[#A7B1C8]">{{ $badge }}</span>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="flex flex-wrap items-center gap-4 reveal" data-delay="500">
                                    <button class="btn-gradient px-8 py-3.5 text-base flex items-center gap-2 group">
                                        <span>Mulai Migrasi</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 group-hover:translate-x-1 transition-transform"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                    </button>
                                    <span class="text-sm text-[#A7B1C8]">Estimasi selesai: 1×24 jam</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== FINAL CTA ===== --}}
        <section class="relative py-24 lg:py-32 overflow-hidden">
            <div class="absolute inset-0" style="background:radial-gradient(ellipse at center,rgba(0,240,255,.08) 0%,transparent 60%)"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] opacity-40 animate-pulse-glow" style="background:radial-gradient(circle,rgba(0,240,255,.15) 0%,transparent 60%)"></div>
            <div class="max-w-3xl mx-auto px-6 lg:px-8 relative text-center">
                <div class="space-y-8 reveal">
                    <h2 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-[#F4F7FF]">Siap untuk <span class="gradient-text">online</span>?</h2>
                    <p class="text-xl text-[#A7B1C8] reveal" data-delay="100">Mulai gratis, upgrade kapan saja.</p>
                    <div class="flex flex-wrap items-center justify-center gap-4 reveal" data-delay="200">
                        <button class="btn-gradient px-10 py-4 text-lg flex items-center gap-2 group">
                            <span>Daftar Gratis</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 group-hover:translate-x-1 transition-transform"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </button>
                    </div>
                    <div class="reveal" data-delay="300">
                        <button class="inline-flex items-center gap-2 text-[#A7B1C8] hover:text-[#00F0FF] transition-colors duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4"><path d="M2.992 16.342a2 2 0 0 1 .094 1.167l-1.065 3.29a1 1 0 0 0 1.236 1.168l3.413-.998a2 2 0 0 1 1.099.092 10 10 0 1 0-4.777-4.719"/></svg>
                            <span>atau hubungi tim sales</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== FOOTER ===== --}}
        <footer id="footer" class="relative pt-24 pb-8">
            <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-[#00F0FF]/30 to-transparent"></div>
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                {{-- Contact + Form --}}
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 mb-16">
                    <div class="space-y-8 reveal">
                        <div>
                            <h3 class="text-2xl sm:text-3xl font-bold text-[#F4F7FF] mb-4">Hubungi <span class="gradient-text">kami</span></h3>
                            <p class="text-[#A7B1C8]">Punya pertanyaan? Tim kami siap membantu.</p>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-[#00F0FF]/10 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[#00F0FF]"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg>
                                </div>
                                <div>
                                    <div class="text-sm text-[#A7B1C8]">Email</div>
                                    <a href="mailto:hello@lamp.my.id" class="text-[#F4F7FF] hover:text-[#00F0FF] transition-colors">hello@lamp.my.id</a>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-[#00F0FF]/10 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[#00F0FF]"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                </div>
                                <div>
                                    <div class="text-sm text-[#A7B1C8]">Jam Operasional</div>
                                    <div class="text-[#F4F7FF]">Senin–Jumat: 08.00–20.00 WIB</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-[#00F0FF]/10 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[#00F0FF]"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                                </div>
                                <div>
                                    <div class="text-sm text-[#A7B1C8]">Lokasi</div>
                                    <div class="text-[#F4F7FF]">Jakarta, Indonesia</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Contact Form --}}
                    <div class="reveal" data-delay="200">
                        <div class="neon-card p-6 lg:p-8">
                            <div id="form-success" class="text-center py-8 hidden">
                                <div class="w-16 h-16 rounded-full bg-[#00FF9D]/20 flex items-center justify-center mx-auto mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8 text-[#00FF9D]"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/><path d="m21.854 2.147-10.94 10.939"/></svg>
                                </div>
                                <h4 class="text-xl font-semibold text-[#F4F7FF] mb-2">Pesan Terkirim!</h4>
                                <p class="text-[#A7B1C8]">Kami akan menghubungi Anda segera.</p>
                            </div>
                            <form id="contact-form" class="space-y-4">
                                <div>
                                    <label class="block text-sm text-[#A7B1C8] mb-2">Nama</label>
                                    <input type="text" name="name" required class="w-full px-4 py-3 rounded-xl bg-white/[0.03] border border-white/[0.08] text-[#F4F7FF] placeholder-[#A7B1C8]/50 focus:outline-none focus:border-[#00F0FF]/50 focus:ring-1 focus:ring-[#00F0FF]/30 transition-all" placeholder="Nama Anda">
                                </div>
                                <div>
                                    <label class="block text-sm text-[#A7B1C8] mb-2">Email</label>
                                    <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl bg-white/[0.03] border border-white/[0.08] text-[#F4F7FF] placeholder-[#A7B1C8]/50 focus:outline-none focus:border-[#00F0FF]/50 focus:ring-1 focus:ring-[#00F0FF]/30 transition-all" placeholder="email@anda.com">
                                </div>
                                <div>
                                    <label class="block text-sm text-[#A7B1C8] mb-2">Pesan</label>
                                    <textarea name="message" required rows="4" class="w-full px-4 py-3 rounded-xl bg-white/[0.03] border border-white/[0.08] text-[#F4F7FF] placeholder-[#A7B1C8]/50 focus:outline-none focus:border-[#00F0FF]/50 focus:ring-1 focus:ring-[#00F0FF]/30 transition-all resize-none" placeholder="Bagaimana kami bisa membantu?"></textarea>
                                </div>
                                <button type="submit" id="contact-submit" class="w-full btn-gradient py-3.5 flex items-center justify-center gap-2 disabled:opacity-70">
                                    <span class="submit-text">Kirim Pesan</span>
                                    <span class="sending-text hidden">Mengirim...</span>
                                    <svg class="submit-icon w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/><path d="m21.854 2.147-10.94 10.939"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                {{-- Footer Links --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 py-12 border-t border-white/[0.06] reveal" data-delay="300">
                    @php
                    $footerLinks = [
                        'Produk' => ['Shared Hosting','WordPress Hosting','Cloud Hosting','Email Hosting'],
                        'Perusahaan' => ['Tentang Kami','Karir','Blog','Partner'],
                        'Dukungan' => ['Pusat Bantuan','Status Server','Dokumentasi','Kontak'],
                        'Legal' => ['Kebijakan Privasi','Syarat Layanan','SLA'],
                    ];
                    @endphp
                    @foreach($footerLinks as $title => $links)
                    <div>
                        <h4 class="text-sm font-semibold text-[#F4F7FF] mb-4">{{ $title }}</h4>
                        <ul class="space-y-3">
                            @foreach($links as $link)
                            <li><a href="#" class="text-sm text-[#A7B1C8] hover:text-[#00F0FF] transition-colors">{{ $link }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    @endforeach
                </div>
                {{-- Bottom Bar --}}
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t border-white/[0.06] reveal" data-delay="400">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#00F0FF] to-[#2979FF] flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 text-[#070A12]"><path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/></svg>
                        </div>
                        <span class="text-lg font-bold text-[#F4F7FF]">LAMP</span>
                    </div>
                    <p class="text-sm text-[#A7B1C8]">&copy; 2026 LAMP Hosting. All rights reserved.</p>
                    <div class="flex items-center gap-3">
                        @php
                        $socials = [
                            ['label'=>'Twitter','path'=>'M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z'],
                            ['label'=>'GitHub','path'=>'M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4'],
                            ['label'=>'LinkedIn','path'=>'M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z'],
                            ['label'=>'Instagram','path'=>'M2 2h20v20H2z'],
                        ];
                        @endphp
                        @foreach($socials as $social)
                        <a href="#" aria-label="{{ $social['label'] }}" class="w-9 h-9 rounded-lg bg-white/[0.03] border border-white/[0.06] flex items-center justify-center text-[#A7B1C8] hover:text-[#00F0FF] hover:border-[#00F0FF]/30 transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4"><path d="{{ $social['path'] }}"/>
                            @if($social['label'] === 'GitHub')<path d="M9 18c-4.51 2-5-2-7-2"/>
                            @elseif($social['label'] === 'LinkedIn')<rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>
                            @elseif($social['label'] === 'Instagram')<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
                            @endif
                            </svg>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </footer>

    </main>
</div>
</body>
</html>
