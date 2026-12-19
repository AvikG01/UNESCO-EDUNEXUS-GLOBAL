@extends('layouts.index')

@section('content')
<div class="max-w-2xl mx-auto my-12 text-center space-y-6">
    <div class="w-16 h-16 rounded-3xl bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto shadow-inner">
        <i data-lucide="check-circle" class="w-8 h-8"></i>
    </div>
    <div class="space-y-2">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Authentication Verified
        </h1>
        <p class="text-xs sm:text-sm text-slate-500">
            Your global session is active. Steering directly to your personalized workspace...
        </p>
    </div>
    <div>
        <a href="{{ route('home') }}" class="inline-flex items-center space-x-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-un-blue to-un-dark text-white text-xs font-bold shadow-lg shadow-un-blue/20 hover:shadow-xl transition">
            <i data-lucide="compass" class="w-4 h-4"></i>
            <span>Enter Global Learning Commons</span>
        </a>
    </div>
    <script>
        setTimeout(() => {
            window.location.href = "{{ route('home') }}";
        }, 1200);
    </script>
</div>
@endsection
