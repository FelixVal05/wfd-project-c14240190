@extends('admin.base')
@section('title', 'About Blokees')

@section('content')
@section('subtitle')
About Blokees
@endsection

<div class="max-w-6xl mx-auto px-4 pb-20">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <div class="lg:col-span-2 space-y-10">
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-emerald-500 rounded-3xl blur opacity-25 group-hover:opacity-50 transition duration-1000"></div>
                <div class="relative bg-slate-900 rounded-2xl overflow-hidden shadow-2xl border border-white/10">
                    <video class="w-full aspect-video object-cover" autoplay loop playsinline controls>
                        <source src="{{ asset('video/video1.mp4') }}" type="video/mp4">
                    </video>
                </div>
            </div>
            <h2 class="text-3xl font-black text-slate-900 mb-6 text-center">"The Story of Blokees"</h2>

            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-100 overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                    <div>
                        <div class="text-slate-600 leading-relaxed space-y-4">
                            <p>
                                <strong class="text-slate-900">Blokees (布鲁可 Bùlǔkě)</strong>, also known as <strong class="text-heading">Bloks</strong>, is a revolutionary Chinese toy company that has taken the collector world by storm.
                            </p>
                            <p class="pt-7">Collectors praise them for <span class="text-blue-600 font-bold">Solid Quality</span> and poseability.</p>
                        </div>
                    </div>
                    
                    <div class="relative group">
                        <div class="absolute -inset-2 bg-blue-100 rounded-[2rem] rotate-3 group-hover:rotate-0 transition duration-500"></div>
                        <img src="{{ asset('photo/photo1.jpeg') }}" class="relative rounded-2xl shadow-lg object-cover w-full h-64 border-4 border-white">
                    </div>
                </div>

                <div class="pt-8 border-t border-slate-100">
                    <p class="text-slate-600 leading-relaxed text-justify">
                        Their effort within the franchise launched in mid-2023 with the Galaxy Version and Classic Class lines of buildable figures. This product range has expanded rapidly ever since with numerous new waves, different sublines, and the introduction of kits based around vehicles as well, with new releases for all of these dropping every few months. Known for their solid quality, high poseability and, especially; for being astonishingly cheap, Blokees' figures have been broadly well-received by collectors.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @php
                    $stats = [
                        ['label' => 'Launched', 'val' => '2023', 'color' => 'from-blue-500 to-blue-700'],
                        ['label' => 'Material', 'val' => 'ABS', 'color' => 'from-emerald-500 to-emerald-700'],
                        ['label' => 'Distribution', 'val' => 'Global', 'color' => 'from-purple-500 to-purple-700'],
                        ['label' => 'Partners', 'val' => 'Official', 'color' => 'from-rose-500 to-rose-700'],
                    ];
                @endphp
                @foreach($stats as $stat)
                <div class="group p-6 bg-slate-900 rounded-3xl border border-white/5 hover:border-white/20 transition-all duration-300">
                    <p class="text-slate-500 text-[10px] uppercase tracking-[0.2em] font-black mb-1">{{ $stat['label'] }}</p>
                    <p class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-br {{ $stat['color'] }}">{{ $stat['val'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

       <div class="space-y-8">
            <div class="bg-slate-900 border border-white/10 p-8 rounded-[2.5rem] shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-600/10 blur-3xl rounded-full"></div>
                
                <h3 class="text-xl font-bold text-white mb-8 flex items-center gap-3">
                    <span class="w-1.5 h-6 bg-blue-600 rounded-full"></span>
                    Connect With Us
                </h3>
                
                <div class="space-y-4 relative z-10">
                    <a href="https://www.blokees.com" target="_blank" class="flex items-center p-4 bg-white/5 hover:bg-white/10 border border-white/5 rounded-2xl transition-all group">
                        <div class="w-12 h-12 bg-blue-600/20 text-blue-400 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                        </div>
                        <div class="ms-4">
                            <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Official Site</p>
                            <p class="text-white font-bold">blokees.com</p>
                        </div>
                    </a>

                    <a href="https://www.instagram.com/blokees_official" target="_blank" class="flex items-center p-4 bg-white/5 hover:bg-gradient-to-tr hover:from-purple-600 hover:to-pink-500 border border-white/5 rounded-2xl transition-all group">
                        <div class="w-12 h-12 bg-pink-600/20 text-pink-400 group-hover:text-white rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm10.5 4.5a1 1 0 100 2 1 1 0 000-2zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"></path></svg>
                        </div>
                        <div class="ms-4">
                            <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider group-hover:text-white/70">Instagram</p>
                            <p class="text-white font-bold">@blokees_official</p>
                        </div>
                    </a>

                    <a href="mailto:cs@blokees.com" class="flex items-center p-4 bg-white/5 hover:bg-emerald-600 border border-white/5 rounded-2xl transition-all group">
                        <div class="w-12 h-12 bg-emerald-600/20 text-emerald-400 group-hover:text-white rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="ms-4">
                            <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider group-hover:text-white/70">Email Support</p>
                            <p class="text-white font-bold">Get Assistance</p>
                        </div>
                    </a>
                </div>

                <p class="mt-8 text-[10px] text-slate-500 text-center uppercase tracking-[0.2em] font-bold">
                    Join the Community
                </p>
            </div>

            <div class="bg-gradient-to-br from-blue-600 to-blue-800 p-8 rounded-[2.5rem] text-white shadow-xl relative overflow-hidden">
                <svg class="absolute -right-4 -bottom-4 w-32 h-32 text-white/10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"></path></svg>
                <h4 class="font-black text-sm uppercase tracking-widest mb-4 flex items-center gap-2">
                    Global Reach
                </h4>
                <p class="text-blue-100 text-sm leading-relaxed relative z-10">
                    Distributed across Southeast Asia, South Korea, UK, USA, and worldwide via premium e-commerce channels.
                </p>
            </div>

            <div class="bg-white border border-slate-200 p-8 rounded-[2.5rem] shadow-sm relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-slate-50 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                
                <div class="relative">
                    <h4 class="text-slate-900 font-black text-sm uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
                        <span class="p-1.5 bg-amber-100 text-amber-600 rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </span>
                        Build Standards
                    </h4>

                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="mt-1 w-1.5 h-1.5 rounded-full bg-blue-600"></div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">Non-Toxic ABS Plastic</p>
                                <p class="text-[10px] text-slate-500">Safe for collectors of all ages.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="mt-1 w-1.5 h-1.5 rounded-full bg-blue-600"></div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">Precision Snap-Fit</p>
                                <p class="text-[10px] text-slate-500">No glue or painting required for assembly.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="mt-1 w-1.5 h-1.5 rounded-full bg-blue-600"></div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">Hidden Sprue Marks</p>
                                <p class="text-[10px] text-slate-500">Under-gate tech for a cleaner look.</p>
                            </div>
                        </li>
                    </ul>

                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <div class="flex items-center justify-between bg-slate-50 p-3 rounded-2xl">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Ages</span>
                            <span class="text-xs font-bold text-slate-800">12+ RECOMMENDED</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection