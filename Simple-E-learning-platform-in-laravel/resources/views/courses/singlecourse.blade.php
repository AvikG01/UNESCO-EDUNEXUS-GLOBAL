@extends('layouts.index')

@section('content')
<div class="space-y-8 max-w-5xl mx-auto">

    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center space-x-2 text-xs font-semibold text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-un-blue transition flex items-center space-x-1">
            <i data-lucide="home" class="w-3.5 h-3.5"></i>
            <span>All Courses</span>
        </a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-300"></i>
        <span class="text-slate-800 truncate max-w-xs">{{ $course->title }}</span>
    </nav>

    <!-- Author Management Bar (Visible only to Course Owner) -->
    @if (Auth::check() && Auth::id() == $author->id)
        <div class="glass-panel p-4 rounded-2xl flex flex-wrap items-center justify-between gap-3 border-amber-200/60 bg-amber-50/40">
            <div class="flex items-center space-x-2 text-xs font-bold text-amber-800">
                <i data-lucide="shield-alert" class="w-4 h-4 text-amber-600"></i>
                <span>Author Management Rights: You own and maintain this curriculum.</span>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('course.edit', [$course->id]) }}" class="px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700 hover:text-un-blue hover:border-un-blue text-xs font-bold shadow-sm transition flex items-center space-x-1.5">
                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                    <span>Edit Curriculum</span>
                </a>

                <form action="{{ route('course.destroy', [$course->id]) }}" method="POST" onsubmit="return confirm('Confirm deletion of this course? This action cannot be reversed.');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-600 hover:bg-rose-600 hover:text-white text-xs font-bold shadow-sm transition flex items-center space-x-1.5">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        <span>Delete</span>
                    </button>
                </form>
            </div>
        </div>
    @endif

    @php
        $isAuthor = Auth::check() && Auth::id() == $course->user_id;
        $userRole = Auth::check() ? optional(Auth::user()->role->first())->name : null;
        $isAdmin = Auth::check() && $userRole === 'Admin';
        $isPending = Auth::check() && \App\Enrollments::where('user_id', Auth::id())->where('course_id', $course->id)->exists();
        $isEnrolled = $enroll == true && $userRole === 'Student';
        $hasFullAccess = $isEnrolled || $isAuthor || $isAdmin;
    @endphp

    <!-- Main Course Header & Media Showcase -->
    <div class="glass-panel rounded-3xl overflow-hidden border border-white/90 shadow-2xl shadow-un-blue/10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
            
            <!-- Thumbnail & Visual Node -->
            <div class="lg:col-span-5 relative h-64 lg:h-auto min-h-[280px] bg-slate-900 overflow-hidden flex items-center justify-center">
                @if(!empty($course->thumbnail))
                    <img 
                        src="/storage/{{ $course->thumbnail }}" 
                        alt="{{ $course->title }}"
                        class="w-full h-full object-cover opacity-90"
                        onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'w-full h-full bg-gradient-to-tr from-un-blue to-un-dark flex items-center justify-center text-white\'><i data-lucide=\'graduation-cap\' class=\'w-20 h-20\'></i></div>'; lucide.createIcons();"
                    >
                @else
                    <div class="w-full h-full bg-gradient-to-tr from-un-blue to-un-dark flex items-center justify-center text-white">
                        <i data-lucide="book-open" class="w-20 h-20"></i>
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent"></div>

                <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-white text-xs font-medium">
                    <span class="px-2.5 py-1 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-[10px] font-bold uppercase tracking-wider">
                        UN SDG-4 Open Course
                    </span>
                    <span class="flex items-center space-x-1 text-slate-200">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        <span>Self-Paced</span>
                    </span>
                </div>
            </div>

            <!-- Course Intelligence Details -->
            <div class="lg:col-span-7 p-8 sm:p-10 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-un-blue/10 text-un-blue border border-un-blue/20">
                            Verified Syllabus
                        </span>
                        @if($complete)
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 flex items-center space-x-1">
                                <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                                <span>Completed</span>
                            </span>
                        @elseif($isEnrolled)
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200 flex items-center space-x-1">
                                <i data-lucide="book-open" class="w-3.5 h-3.5"></i>
                                <span>Active Enrollment</span>
                            </span>
                        @elseif($isAuthor)
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 flex items-center space-x-1">
                                <i data-lucide="pen-tool" class="w-3.5 h-3.5"></i>
                                <span>Curriculum Author</span>
                            </span>
                        @elseif($isAdmin)
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 border border-indigo-200 flex items-center space-x-1">
                                <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                                <span>Platform Governance</span>
                            </span>
                        @elseif($isPending)
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 flex items-center space-x-1">
                                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                <span>Application Pending</span>
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        {{ $course->title }}
                    </h1>

                    <!-- Author Badge Card -->
                    <div class="flex items-center space-x-3 p-3 rounded-2xl bg-slate-50/80 border border-slate-200/80 max-w-sm">
                        <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold text-sm">
                            {{ strtoupper(substr($author->name, 0, 1)) }}
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-slate-500">Curriculum Instructor</span>
                            <span class="block text-sm font-bold text-slate-900">{{ $author->name }}</span>
                        </div>
                        <span class="ml-auto text-xs text-slate-400 font-mono">
                            {{ optional($course->created_at)->toFormattedDateString() }}
                        </span>
                    </div>
                </div>

                <!-- Interactive Action Console -->
                <div class="pt-4 border-t border-slate-200/80 flex flex-wrap items-center gap-3">
                    @if ($isAuthor)
                        <div class="px-4 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold flex items-center space-x-1.5">
                            <i data-lucide="pen-tool" class="w-4 h-4 text-amber-600"></i>
                            <span>Curriculum Instructor Mode</span>
                        </div>
                        <a href="{{ route('course.edit', [$course->id]) }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-un-blue text-white text-xs font-bold transition flex items-center space-x-1.5">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                            <span>Edit Syllabus</span>
                        </a>
                    @elseif ($isAdmin)
                        <div class="px-4 py-2 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-800 text-xs font-bold flex items-center space-x-1.5">
                            <i data-lucide="shield-check" class="w-4 h-4 text-indigo-600"></i>
                            <span>Platform Governance Mode (Full Access)</span>
                        </div>
                        <a href="{{ route('course.edit', [$course->id]) }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center space-x-1.5">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                            <span>Modify Module</span>
                        </a>
                    @elseif ($isEnrolled)
                        @if (!$complete)
                            <button type="button" data-action="complete" data-course-id="{{ $course->id }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-sm font-bold shadow-md shadow-emerald-500/20 hover:shadow-lg transition flex items-center space-x-2 cursor-pointer">
                                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                <span>Mark as Completed</span>
                            </button>
                        @else
                            <div class="px-4 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center space-x-1.5">
                                <i data-lucide="award" class="w-4 h-4 text-emerald-600"></i>
                                <span>Curriculum Requirement Fulfilled (SDG-4)</span>
                            </div>
                        @endif

                        <button type="button" data-action="unenroll" data-course-id="{{ $course->id }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 text-sm font-bold border border-slate-200 hover:border-rose-200 transition flex items-center space-x-1.5 cursor-pointer">
                            <i data-lucide="user-minus" class="w-4 h-4"></i>
                            <span>Unenroll</span>
                        </button>
                    @elseif ($isPending)
                        <div class="px-4 py-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold flex items-center space-x-1.5 shadow-sm">
                            <i data-lucide="clock" class="w-4 h-4 text-amber-600"></i>
                            <span>Application Pending Instructor Review</span>
                        </div>
                    @else
                        @guest
                            <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-gradient-to-r from-un-blue to-un-dark hover:from-un-dark hover:to-un-deep text-white text-sm font-bold shadow-lg shadow-un-blue/25 hover:shadow-xl transition flex items-center space-x-2">
                                <i data-lucide="log-in" class="w-4 h-4"></i>
                                <span>Sign in to Apply</span>
                            </a>
                        @else
                            <button type="button" data-action="enroll" data-course-id="{{ $course->id }}" class="px-6 py-3 rounded-xl bg-gradient-to-r from-un-blue to-un-dark hover:from-un-dark hover:to-un-deep text-white text-sm font-bold shadow-lg shadow-un-blue/25 hover:shadow-xl hover:shadow-un-blue/35 hover:-translate-y-0.5 transition flex items-center space-x-2 cursor-pointer">
                                <i data-lucide="send" class="w-4 h-4"></i>
                                <span>Submit Enrollment Request</span>
                            </button>
                        @endguest
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Curriculum Content & Learning Studio Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Syllabus Outline & Progress -->
        <div class="lg:col-span-1 space-y-4">
            <div class="glass-card rounded-3xl p-6 space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800 flex items-center space-x-2">
                    <i data-lucide="list" class="w-4 h-4 text-un-blue"></i>
                    <span>Course Modules</span>
                </h3>

                <ul class="space-y-2 text-xs font-semibold">
                    <li class="p-3 rounded-2xl bg-un-blue/10 border border-un-blue/20 text-un-blue flex items-center justify-between">
                        <span class="flex items-center space-x-2">
                            <i data-lucide="play-circle" class="w-4 h-4"></i>
                            <span>01. Core Orientation</span>
                        </span>
                        <span class="text-[10px] font-mono">15m</span>
                    </li>
                    <li class="p-3 rounded-2xl bg-white/70 border border-slate-200/80 text-slate-600 flex items-center justify-between">
                        <span class="flex items-center space-x-2">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                            <span>02. Theoretical Foundational Study</span>
                        </span>
                        <span class="text-[10px] font-mono">45m</span>
                    </li>
                    <li class="p-3 rounded-2xl bg-white/70 border border-slate-200/80 text-slate-600 flex items-center justify-between">
                        <span class="flex items-center space-x-2">
                            <i data-lucide="award" class="w-4 h-4"></i>
                            <span>03. Capstone Assessment</span>
                        </span>
                        <span class="text-[10px] font-mono">30m</span>
                    </li>
                </ul>

                <div class="pt-4 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                    <span>Accreditation:</span>
                    <span class="font-bold text-slate-700">UNESCO OER Standards</span>
                </div>
            </div>
        </div>

        <!-- Center: Verified Content Body -->
        <div class="lg:col-span-2 space-y-6">
            <div class="glass-card rounded-3xl p-8 space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h2 class="text-lg font-extrabold text-slate-900 flex items-center space-x-2">
                        <i data-lucide="book-open-check" class="w-5 h-5 text-un-blue"></i>
                        <span>Curriculum Body & Lesson Syllabus</span>
                    </h2>
                    <span class="text-xs font-medium text-slate-400">Section 1.0</span>
                </div>

                @if ($hasFullAccess)
                    <!-- Unlocked Verified Content -->
                    <div class="prose prose-slate max-w-none text-sm text-slate-700 leading-relaxed space-y-4">
                        <div class="p-4 rounded-2xl {{ $isAuthor ? 'bg-amber-50/70 border-amber-200/80 text-amber-900' : ($isAdmin ? 'bg-indigo-50/70 border-indigo-200/80 text-indigo-900' : 'bg-emerald-50/70 border-emerald-200/80 text-emerald-900') }} border flex items-start space-x-3">
                            <i data-lucide="{{ $isAuthor ? 'pen-tool' : ($isAdmin ? 'shield-check' : 'check-circle') }}" class="w-5 h-5 {{ $isAuthor ? 'text-amber-600' : ($isAdmin ? 'text-indigo-600' : 'text-emerald-600') }} flex-shrink-0 mt-0.5"></i>
                            <div>
                                <h4 class="text-xs font-bold uppercase">
                                    {{ $isAuthor ? 'Instructor Verified Access' : ($isAdmin ? 'Governance Oversight Access' : 'Access Authorized') }}
                                </h4>
                                <p class="text-xs opacity-90 mt-0.5">
                                    {{ $isAuthor ? 'You are the certified author and primary educator for this course.' : ($isAdmin ? 'Administrative privileges permit curriculum oversight.' : 'You have active student enrollment credentials for this curriculum module.') }}
                                </p>
                            </div>
                        </div>

                        <div class="whitespace-pre-line bg-slate-50/80 p-6 rounded-2xl border border-slate-200/80 font-sans text-slate-800 text-sm leading-relaxed">
                            {{ $course->description }}
                        </div>
                    </div>
                @else
                    <!-- Locked / Prospective Preview -->
                    <div class="space-y-6 text-center py-8">
                        <div class="w-16 h-16 rounded-3xl bg-un-blue/10 text-un-blue flex items-center justify-center mx-auto shadow-inner">
                            <i data-lucide="{{ $isPending ? 'clock' : 'lock' }}" class="w-8 h-8"></i>
                        </div>
                        <div class="max-w-md mx-auto space-y-2">
                            <h3 class="text-base font-bold text-slate-900">
                                {{ $isPending ? 'Enrollment Application Pending' : 'Curriculum Content Restricted' }}
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                {{ $isPending ? 'Your dossier has been transmitted to the curriculum instructor. Full syllabus access will unlock as soon as your application is approved.' : 'Complete course materials and interactive lectures are accessible following enrollment approval by the certified course author.' }}
                            </p>
                        </div>
                        <div>
                            @guest
                                <a href="{{ route('login') }}" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-un-blue text-white text-xs font-bold shadow-md hover:bg-un-dark transition">
                                    <i data-lucide="log-in" class="w-4 h-4"></i>
                                    <span>Sign in to Apply</span>
                                </a>
                            @elseif (!$isPending)
                                <button type="button" data-action="enroll" data-course-id="{{ $course->id }}" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-un-blue to-un-dark text-white text-xs font-bold shadow-md hover:shadow-lg transition">
                                    <i data-lucide="send" class="w-4 h-4"></i>
                                    <span>Submit Enrollment Request</span>
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection