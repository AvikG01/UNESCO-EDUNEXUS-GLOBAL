@extends('layouts.index')

@section('content')
@if(!Auth::check() || (optional(Auth::user()->role->first())->name != 'Author' && optional(Auth::user()->role->first())->name != 'Admin'))
    <div class="glass-card rounded-3xl p-12 text-center max-w-md mx-auto my-12 space-y-4 border-rose-200">
        <div class="w-16 h-16 rounded-3xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto shadow-inner">
            <i data-lucide="shield-alert" class="w-8 h-8"></i>
        </div>
        <h2 class="text-xl font-extrabold text-slate-900">Author Accreditation Required</h2>
        <p class="text-xs text-slate-500">
            Publishing educational curricula requires certified Author privileges. Steering to your authorized portal...
        </p>
        <script>
            setTimeout(() => {
                window.location.href = "{{ route('home') }}";
            }, 600);
        </script>
    </div>
@else
    <div class="max-w-3xl mx-auto space-y-6">

        <!-- Breadcrumb Header -->
        <nav class="flex items-center space-x-2 text-xs font-semibold text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-un-blue transition">All Courses</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-300"></i>
            <span class="text-slate-800">Author New Curriculum</span>
        </nav>

        <!-- Header Panel -->
        <div class="glass-panel p-6 sm:p-8 rounded-3xl space-y-2">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-un-blue/10 text-un-blue text-xs font-bold uppercase tracking-wider">
                <i data-lucide="pen-tool" class="w-3.5 h-3.5"></i>
                <span>Curriculum Studio</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Publish New Academic Curriculum
            </h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Author and deploy certified modular open learning resources to the global student commons.
            </p>
        </div>

        <!-- Form Container -->
        <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-xl shadow-un-blue/5">
            {!! Form::open(['method' => 'POST', 'action' => 'CourseController@store', 'id' => 'course_create_form', 'files' => 'true']) !!}
            @include('courses.form')
        </div>
    </div>
@endif
@endsection