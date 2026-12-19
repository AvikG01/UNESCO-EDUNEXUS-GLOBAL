@extends('layouts.index')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Breadcrumb Header -->
    <nav class="flex items-center space-x-2 text-xs font-semibold text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-un-blue transition">All Courses</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-300"></i>
        <a href="{{ route('course.show', [$course->id]) }}" class="hover:text-un-blue transition">{{ $course->title }}</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-300"></i>
        <span class="text-slate-800">Edit Curriculum</span>
    </nav>

    <!-- Header Panel -->
    <div class="glass-panel p-6 sm:p-8 rounded-3xl space-y-2">
        <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold uppercase tracking-wider">
            <i data-lucide="edit-3" class="w-3.5 h-3.5 text-amber-600"></i>
            <span>Curriculum Revision Mode</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Modify Course: {{ $course->title }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-500">
            Update lesson syllabi, upload revised thumbnail artifacts, or reconfigure curriculum metadata.
        </p>
    </div>

    <!-- Form Container -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-xl shadow-un-blue/5">
        {!! Form::model($course, ['method' => 'PATCH', 'files' => 'true', 'action' => ['CourseController@update', $course->id], 'id' => 'course_create_form']) !!}
        @include('courses.form')
    </div>
</div>
@endsection