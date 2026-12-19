@extends('layouts.index')

@section('content')
<div class="max-w-md mx-auto my-8 space-y-6">

    <!-- Brand Header -->
    <div class="text-center space-y-2">
        <div class="w-14 h-14 rounded-3xl bg-gradient-to-tr from-un-blue to-un-cyan text-white flex items-center justify-center mx-auto shadow-xl shadow-un-blue/20">
            <i data-lucide="key" class="w-7 h-7"></i>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Key Recovery & Reset
        </h1>
        <p class="text-xs text-slate-500">
            Submit your registered email address to receive an authorized security recovery link.
        </p>
    </div>

    <!-- Glass Form Card -->
    <div class="glass-card rounded-3xl p-8 shadow-2xl shadow-un-blue/10">
        @if (session('status'))
            <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-800 flex items-center space-x-2">
                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 flex-shrink-0"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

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
                        value="{{ old('email') }}" 
                        required 
                        autofocus
                        placeholder="scholar@unesco.org"
                    >
                </div>
                @if (isset($errors) && $errors->has('email'))
                    <span class="text-[11px] font-semibold text-rose-600 block mt-1">
                        {{ $errors->first('email') }}
                    </span>
                @endif
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3 rounded-2xl bg-gradient-to-r from-un-blue to-un-dark hover:from-un-dark hover:to-un-deep text-white text-sm font-bold shadow-lg shadow-un-blue/25 hover:shadow-xl transition flex items-center justify-center space-x-2">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Transmit Recovery Link</span>
                </button>
            </div>
        </form>

        <div class="mt-6 pt-6 border-t border-slate-100 text-center">
            <a href="{{ route('login') }}" class="text-xs font-bold text-un-blue hover:underline flex items-center justify-center space-x-1.5">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Return to Identity Gateway</span>
            </a>
        </div>
    </div>
</div>
@endsection
