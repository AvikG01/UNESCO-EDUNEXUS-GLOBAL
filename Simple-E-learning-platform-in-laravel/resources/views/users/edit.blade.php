@extends('layouts.index')

@section('content')
@guest
    <div class="glass-card rounded-3xl p-12 text-center max-w-md mx-auto my-12 space-y-4 border-rose-200">
        <div class="w-16 h-16 rounded-3xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto shadow-inner">
            <i data-lucide="shield-alert" class="w-8 h-8"></i>
        </div>
        <h2 class="text-xl font-extrabold text-slate-900">Restricted Profile Access</h2>
        <p class="text-xs text-slate-500">
            Authentication credentials required to access account settings. Steering to login...
        </p>
        <script>
            setTimeout(() => {
                window.location.href = "{{ route('login') }}";
            }, 600);
        </script>
    </div>
@else
    <div class="max-w-2xl mx-auto space-y-6">

        <nav class="flex items-center space-x-2 text-xs font-semibold text-slate-500">
            @if(optional(Auth::user()->role->first())->name == 'Admin')
                <a href="{{ route('user.index') }}" class="hover:text-un-blue transition">Governance Directory</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-300"></i>
            @else
                <a href="{{ route('dashboard') }}" class="hover:text-un-blue transition">Student Hub</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-300"></i>
            @endif
            <span class="text-slate-800">Account Security: {{ $user->name }}</span>
        </nav>

        <div class="glass-panel p-6 sm:p-8 rounded-3xl space-y-2">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-un-blue/10 text-un-blue text-xs font-bold uppercase tracking-wider">
                <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                <span>Identity Governance</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Modify Account & Credentials
            </h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Reassign authorization roles, update contact email, or rotate security passphrase.
            </p>
        </div>

        <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-xl shadow-un-blue/5">
            {!! Form::model($user, ['method' => 'PATCH', 'action' => ['UserController@update', $user->id], 'id' => 'user_edit_form']) !!}
            @include('users.form')
        </div>
    </div>
@endguest
@endsection