@extends('layouts.index')

@php if (!isset($errors)) { $errors = new \Illuminate\Support\ViewErrorBag(); } @endphp

@section('content')
<div class="max-w-md mx-auto my-6 space-y-6">

    <!-- Auth Header Brand -->
    <div class="text-center space-y-2">
        <div class="w-14 h-14 rounded-3xl bg-gradient-to-tr from-un-blue to-un-cyan text-white flex items-center justify-center mx-auto shadow-xl shadow-un-blue/25">
            <i data-lucide="lock" class="w-7 h-7"></i>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            UNESCO Identity Gateway
        </h1>
        <p class="text-xs text-slate-500">
            Sign in to access your verified curriculum workspace and credentials.
        </p>
    </div>

    <!-- Quick-Fill Demo Account Capsule -->
    <div class="p-3.5 rounded-2xl bg-white/80 border border-slate-200/80 shadow-sm space-y-2">
        <div class="flex items-center justify-between text-xs font-bold text-slate-700">
            <span class="flex items-center space-x-1.5">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-un-blue"></i>
                <span>Instant Demo Personas</span>
            </span>
            <span class="text-[10px] text-slate-400 font-mono">Key: 123456</span>
        </div>
        <div class="grid grid-cols-3 gap-2">
            <button 
                type="button" 
                onclick="document.getElementById('email').value='sunny.ramrakhiani@wisdmlabs.com'; document.getElementById('password').value='123456'; window.showEduToast('Admin credentials loaded', 'info');"
                class="px-2 py-1.5 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200 text-[11px] font-bold transition flex items-center justify-center space-x-1"
            >
                <i data-lucide="shield" class="w-3 h-3"></i>
                <span>Admin</span>
            </button>
            <button 
                type="button" 
                onclick="document.getElementById('email').value='author@edunexus.unesco.org'; document.getElementById('password').value='123456'; window.showEduToast('Author credentials loaded', 'info');"
                class="px-2 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-un-blue border border-blue-200 text-[11px] font-bold transition flex items-center justify-center space-x-1"
            >
                <i data-lucide="pen-tool" class="w-3 h-3"></i>
                <span>Author</span>
            </button>
            <button 
                type="button" 
                onclick="document.getElementById('email').value='student@edunexus.unesco.org'; document.getElementById('password').value='123456'; window.showEduToast('Student credentials loaded', 'info');"
                class="px-2 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-bold transition flex items-center justify-center space-x-1"
            >
                <i data-lucide="graduation-cap" class="w-3 h-3"></i>
                <span>Student</span>
            </button>
        </div>
    </div>

    <!-- Form Glass Card -->
    <div class="glass-card rounded-3xl p-8 shadow-2xl shadow-un-blue/10">
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div class="space-y-1.5">
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Institutional Email <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input 
                        id="email" 
                        type="email" 
                        class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-white border {{ $errors->has('email') ? 'border-rose-400 ring-2 ring-rose-100' : 'border-slate-200' }} focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm font-semibold text-slate-800 transition outline-none" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus
                        placeholder="scholar@unesco.org"
                    >
                </div>
                @if ($errors->has('email'))
                    <span class="text-[11px] font-semibold text-rose-600 block mt-1">
                        {{ $errors->first('email') }}
                    </span>
                @endif
            </div>

            <!-- Password -->
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Password <span class="text-rose-500">*</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-[11px] font-bold text-un-blue hover:underline">
                        Forgot Key?
                    </a>
                </div>
                <div class="relative">
                    <i data-lucide="key-round" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input 
                        id="password" 
                        type="password" 
                        class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-white border {{ $errors->has('password') ? 'border-rose-400 ring-2 ring-rose-100' : 'border-slate-200' }} focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm font-semibold text-slate-800 transition outline-none" 
                        name="password" 
                        required
                        placeholder="••••••••"
                    >
                </div>
                @if ($errors->has('password'))
                    <span class="text-[11px] font-semibold text-rose-600 block mt-1">
                        {{ $errors->first('password') }}
                    </span>
                @endif
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3 rounded-2xl bg-gradient-to-r from-un-blue to-un-dark hover:from-un-dark hover:to-un-deep text-white text-sm font-bold shadow-lg shadow-un-blue/25 hover:shadow-xl transition flex items-center justify-center space-x-2">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Authenticate & Access Workspace</span>
                </button>
            </div>
        </form>

        <div class="mt-6 pt-6 border-t border-slate-100 text-center">
            <p class="text-xs text-slate-500">
                New scholar or prospective educator? 
                <a href="{{ route('register') }}" class="font-bold text-un-blue hover:underline">
                    Create Global Identity
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
