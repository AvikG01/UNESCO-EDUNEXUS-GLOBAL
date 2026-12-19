@extends('layouts.index')

@section('content')
<div class="max-w-md mx-auto my-8 space-y-6">

    <!-- Brand Header -->
    <div class="text-center space-y-2">
        <div class="w-14 h-14 rounded-3xl bg-gradient-to-tr from-un-blue to-emerald-500 text-white flex items-center justify-center mx-auto shadow-xl shadow-un-blue/20">
            <i data-lucide="shield-check" class="w-7 h-7"></i>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Establish New Key
        </h1>
        <p class="text-xs text-slate-500">
            Configure a replacement passphrase for your universal UNESCO academic account.
        </p>
    </div>

    <!-- Glass Form Card -->
    <div class="glass-card rounded-3xl p-8 shadow-2xl shadow-un-blue/10">
        <form method="POST" action="{{ route('password.request') }}" class="space-y-4">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <!-- Email Address -->
            <div class="space-y-1.5">
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Institutional Email Address <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input 
                        id="email" 
                        type="email" 
                        class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-white border {{ (isset($errors) && $errors->has('email')) ? 'border-rose-400 ring-2 ring-rose-100' : 'border-slate-200' }} focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm font-semibold text-slate-800 transition outline-none" 
                        name="email" 
                        value="{{ $email ?? old('email') }}" 
                        required 
                        autofocus
                    >
                </div>
                @if (isset($errors) && $errors->has('email'))
                    <span class="text-[11px] font-semibold text-rose-600 block mt-1">
                        {{ $errors->first('email') }}
                    </span>
                @endif
            </div>

            <!-- New Password -->
            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    New Passphrase <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i data-lucide="key" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input 
                        id="password" 
                        type="password" 
                        class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-white border {{ (isset($errors) && $errors->has('password')) ? 'border-rose-400 ring-2 ring-rose-100' : 'border-slate-200' }} focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm font-semibold text-slate-800 transition outline-none" 
                        name="password" 
                        required
                        placeholder="••••••••"
                    >
                </div>
                @if (isset($errors) && $errors->has('password'))
                    <span class="text-[11px] font-semibold text-rose-600 block mt-1">
                        {{ $errors->first('password') }}
                    </span>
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
                    <span>Update Passphrase</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
