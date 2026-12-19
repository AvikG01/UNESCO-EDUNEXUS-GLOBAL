@section('header')
<header class="fixed top-3 left-0 right-0 z-40 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto transition-all duration-300">
    <nav class="glass-panel rounded-3xl px-5 py-3 flex items-center justify-between border border-white/80 shadow-lg shadow-un-blue/5">
        
        <!-- Brand Identity / UNESCO SDG-4 Logo -->
        <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-un-blue to-un-cyan flex items-center justify-center text-white shadow-md shadow-un-blue/30 group-hover:scale-105 transition transform">
                <i data-lucide="globe-2" class="w-5 h-5"></i>
            </div>
            <div class="flex flex-col">
                <div class="flex items-center space-x-2">
                    <span class="font-extrabold text-base tracking-tight text-slate-900 group-hover:text-un-blue transition">UNESCO EDUNEXUS</span>
                    <span class="hidden sm:inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-un-cyan/15 text-un-blue border border-un-cyan/30">
                        SDG 4
                    </span>
                </div>
                <span class="text-[10px] font-medium tracking-wide text-slate-500 uppercase">Global Learning Commons</span>
            </div>
        </a>

        <!-- Main Navigation Links with Dynamic Role Steering -->
        <div class="hidden md:flex items-center space-x-1 lg:space-x-2">
            <a href="{{ route('home') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('home') ? 'bg-un-blue text-white shadow-md shadow-un-blue/20' : 'text-slate-600 hover:text-un-blue hover:bg-un-blue/5' }} transition flex items-center space-x-1.5">
                <i data-lucide="book-open" class="w-4 h-4"></i>
                <span>All Courses</span>
            </a>

            @if(Auth::check())
                @php
                    $userRole = optional(Auth::user()->role->first())->name ?? 'Student';
                @endphp

                <!-- Student Workspace Link -->
                @if($userRole == 'Student')
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-un-blue text-white shadow-md shadow-un-blue/20' : 'text-slate-600 hover:text-un-blue hover:bg-un-blue/5' }} transition flex items-center space-x-1.5">
                        <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                        <span>My Learning Hub</span>
                    </a>
                @endif

                <!-- Author Studio Link -->
                @if($userRole == 'Author')
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-un-blue text-white shadow-md shadow-un-blue/20' : 'text-slate-600 hover:text-un-blue hover:bg-un-blue/5' }} transition flex items-center space-x-1.5">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Instructor Studio</span>
                    </a>
                    <a href="{{ route('course.create') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('course.create') ? 'bg-un-blue text-white shadow-md shadow-un-blue/20' : 'text-slate-600 hover:text-un-blue hover:bg-un-blue/5' }} transition flex items-center space-x-1.5">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Publish Course</span>
                    </a>
                @endif

                <!-- Admin Governance Link -->
                @if($userRole == 'Admin')
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-un-blue text-white shadow-md shadow-un-blue/20' : 'text-slate-600 hover:text-un-blue hover:bg-un-blue/5' }} transition flex items-center space-x-1.5">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Review Console</span>
                    </a>
                    <a href="{{ route('user.index') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('user.index') ? 'bg-un-blue text-white shadow-md shadow-un-blue/20' : 'text-slate-600 hover:text-un-blue hover:bg-un-blue/5' }} transition flex items-center space-x-1.5">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                        <span>Governance</span>
                    </a>
                @endif
            @endif
        </div>

        <!-- Right Action Center -->
        <div class="flex items-center space-x-3">
            @guest
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:text-un-blue hover:bg-slate-100/70 transition">
                    Sign In
                </a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl text-sm font-bold bg-gradient-to-r from-un-blue to-un-dark text-white shadow-md shadow-un-blue/25 hover:shadow-lg hover:shadow-un-blue/35 hover:-translate-y-0.5 transition flex items-center space-x-1.5">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    <span>Join Initiative</span>
                </a>
            @else
                <!-- Active User Capsule with Role Indicator -->
                <div class="flex items-center space-x-2 pl-2 border-l border-slate-200">
                    <a href="{{ route('user.account', [Auth::id()]) }}" class="flex items-center space-x-2.5 p-1.5 rounded-2xl hover:bg-slate-100/80 transition group" title="Account Security & Identity">
                        <div class="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold text-xs ring-2 ring-un-blue/20">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden xl:flex flex-col text-left">
                            <span class="text-xs font-bold text-slate-800 leading-tight group-hover:text-un-blue transition">{{ Auth::user()->name }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-un-blue">
                                {{ optional(Auth::user()->role->first())->name ?? 'Student' }}
                            </span>
                        </div>
                    </a>

                    <button onclick="event.preventDefault(); document.getElementById('global-logout-form').submit();" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Secure Logout">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                    <form id="global-logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>
            @endguest
        </div>
    </nav>
</header>