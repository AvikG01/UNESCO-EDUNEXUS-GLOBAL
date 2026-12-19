@extends('layouts.index')

@php if (!isset($errors)) { $errors = new \Illuminate\Support\ViewErrorBag(); } @endphp

@section('content')
<div class="max-w-lg mx-auto my-6 space-y-6">

    <!-- Auth Header Brand -->
    <div class="text-center space-y-2">
        <div class="w-14 h-14 rounded-3xl bg-gradient-to-tr from-un-blue to-emerald-500 text-white flex items-center justify-center mx-auto shadow-xl shadow-un-blue/20">
            <i data-lucide="user-plus" class="w-7 h-7"></i>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Join UNESCO EDUNEXUS
        </h1>
        <p class="text-xs text-slate-500">
            Create your universal academic identity to participate in the global SDG-4 learning initiative.
        </p>
    </div>

    <!-- Registration Glass Card -->
    <div class="glass-card rounded-3xl p-8 shadow-2xl shadow-un-blue/10">
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Name Input -->
            <div class="space-y-1.5">
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Full Name <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i data-lucide="user" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input 
                        id="name" 
                        type="text" 
                        class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-white border {{ $errors->has('name') ? 'border-rose-400 ring-2 ring-rose-100' : 'border-slate-200' }} focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm font-semibold text-slate-800 transition outline-none" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        autofocus
                        placeholder="e.g. Alex Mercer"
                    >
                </div>
                @if ($errors->has('name'))
                    <span class="text-[11px] font-semibold text-rose-600 block mt-1">{{ $errors->first('name') }}</span>
                @endif
            </div>

            <!-- Email Address -->
            <div class="space-y-1.5">
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Email Address <span class="text-rose-500">*</span>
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
                        placeholder="scholar@unesco.org"
                    >
                </div>
                @if ($errors->has('email'))
                    <span class="text-[11px] font-semibold text-rose-600 block mt-1">{{ $errors->first('email') }}</span>
                @endif
            </div>

            <!-- Role Selection -->
            <div class="space-y-1.5">
                <label for="selectrole" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Primary Academic Pathway <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i data-lucide="graduation-cap" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <select 
                        name="role" 
                        id="selectrole"
                        class="w-full pl-10 pr-10 py-2.5 rounded-2xl bg-white border border-slate-200 focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm font-semibold text-slate-800 transition outline-none cursor-pointer appearance-none"
                    >
                        <option value="3" selected>Student Scholar (Apply & Study Curricula)</option>
                        <option value="2">Course Author (Publish & Teach Modules)</option>
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <!-- Password -->
            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Passphrase <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i data-lucide="key" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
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
                    <span class="text-[11px] font-semibold text-rose-600 block mt-1">{{ $errors->first('password') }}</span>
                @endif
            </div>

            <!-- Confirm Password -->
            <div class="space-y-1.5">
                <label for="password-confirm" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Verify Passphrase <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i data-lucide="shield-check" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input 
                        id="password-confirm" 
                        type="password" 
                        class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-white border border-slate-200 focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm font-semibold text-slate-800 transition outline-none" 
                        name="password_confirmation" 
                        required
                        placeholder="••••••••"
                    >
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-3">
                <button type="submit" class="w-full py-3 rounded-2xl bg-gradient-to-r from-un-blue to-un-dark hover:from-un-dark hover:to-un-deep text-white text-sm font-bold shadow-lg shadow-un-blue/25 hover:shadow-xl transition flex items-center justify-center space-x-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Register Global Identity</span>
                </button>
            </div>
        </form>

        <div class="mt-6 pt-6 border-t border-slate-100 text-center">
            <p class="text-xs text-slate-500">
                Already registered with UNESCO EduNexus? 
                <a href="{{ route('login') }}" class="font-bold text-un-blue hover:underline">
                    Sign in to Identity Gateway
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
