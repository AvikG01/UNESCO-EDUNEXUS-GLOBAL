@extends('layouts.index')

@section('content')
@guest
    <!-- Aggressive Security Barrier for Unauthorized Visitors -->
    <div class="glass-card rounded-3xl p-12 text-center max-w-md mx-auto my-12 space-y-4 border-rose-200">
        <div class="w-16 h-16 rounded-3xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto shadow-inner">
            <i data-lucide="shield-alert" class="w-8 h-8"></i>
        </div>
        <h2 class="text-xl font-extrabold text-slate-900">Restricted Workspace</h2>
        <p class="text-xs text-slate-500">
            Authentication credentials required. Steering you directly to the UNESCO Identity Gateway...
        </p>
        <script>
            setTimeout(() => {
                window.location.href = "{{ route('login') }}?redirect={{ urlencode(request()->path()) }}";
            }, 600);
        </script>
    </div>
@else
    @php
        $currentUser = Auth::user();
        $userRole = optional($currentUser->role->first())->name ?? 'Student';
    @endphp

    <div class="space-y-8 max-w-6xl mx-auto">

        <!-- ========================================== -->
        <!-- SCENARIO 1: STUDENT ACADEMIC WORKSPACE     -->
        <!-- ========================================== -->
        @if($userRole == 'Student')
            @php
                $userCourses = \App\UserCourse::where('user_id', $currentUser->id)->with('course')->get();
                $enrolledCount = $userCourses->count();
                $completedCount = $userCourses->where('course_completed', 1)->count();
                $progressPercentage = $enrolledCount > 0 ? round(($completedCount / $enrolledCount) * 100) : 0;
            @endphp

            <!-- Student Workspace Header -->
            <div class="glass-panel p-6 sm:p-8 rounded-3xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-emerald-100/80 text-emerald-800 text-xs font-bold uppercase tracking-wider border border-emerald-200">
                        <i data-lucide="graduation-cap" class="w-3.5 h-3.5 text-emerald-600"></i>
                        <span>Enrolled Scholar • Student Workspace</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Welcome, {{ $currentUser->name }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Track your academic progress across enrolled modules under UNESCO open learning frameworks.
                    </p>
                </div>

                <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl bg-un-blue hover:bg-un-dark text-white text-xs font-bold shadow-md shadow-un-blue/20 transition flex items-center space-x-2">
                    <i data-lucide="compass" class="w-4 h-4"></i>
                    <span>Discover More Courses</span>
                </a>
            </div>

            <!-- Student Academic Metrics Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="glass-card p-6 rounded-3xl space-y-1">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Enrolled Curricula</span>
                    <div class="flex items-baseline space-x-2">
                        <span class="text-3xl font-extrabold text-slate-900 font-mono">{{ $enrolledCount }}</span>
                        <span class="text-xs text-slate-500">Active</span>
                    </div>
                </div>

                <div class="glass-card p-6 rounded-3xl space-y-1">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Modules Completed</span>
                    <div class="flex items-baseline space-x-2">
                        <span class="text-3xl font-extrabold text-emerald-600 font-mono">{{ $completedCount }}</span>
                        <span class="text-xs text-slate-500">Fulfilled</span>
                    </div>
                </div>

                <div class="glass-card p-6 rounded-3xl space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Academic Progress</span>
                        <span class="text-xs font-extrabold text-un-blue font-mono">{{ $progressPercentage }}%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-un-blue to-emerald-500 transition-all duration-500" style="width: {{ $progressPercentage }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Enrolled Modules List -->
            <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-extrabold text-slate-900 tracking-tight flex items-center space-x-2">
                        <i data-lucide="book-marked" class="w-4 h-4 text-un-blue"></i>
                        <span>My Enrolled Learning Hub</span>
                    </h3>
                    <span class="text-xs font-mono text-slate-400">{{ $enrolledCount }} Registered</span>
                </div>

                @if($userCourses->isEmpty())
                    <div class="text-center py-10 space-y-4 max-w-md mx-auto">
                        <div class="w-14 h-14 rounded-2xl bg-un-blue/10 text-un-blue flex items-center justify-center mx-auto">
                            <i data-lucide="book-open" class="w-7 h-7"></i>
                        </div>
                        <h4 class="text-base font-bold text-slate-800">No Enrolled Courses Found</h4>
                        <p class="text-xs text-slate-500">
                            You have not yet submitted enrollment applications for courses. Explore the catalog to apply for verified study tracks.
                        </p>
                        <div>
                            <a href="{{ route('home') }}" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-un-blue text-white text-xs font-bold shadow-md hover:bg-un-dark transition">
                                <i data-lucide="search" class="w-3.5 h-3.5"></i>
                                <span>Browse Catalog</span>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($userCourses as $uc)
                            @php $course = $uc->course; @endphp
                            @if($course)
                                <div data-enrolled-course-id="{{ $course->id }}" class="enrolled-course-card p-5 rounded-2xl bg-white border border-slate-200/80 hover:border-un-blue/40 transition shadow-sm flex flex-col justify-between space-y-4">
                                    <div class="space-y-2">
                                        <div class="flex items-center justify-between">
                                            @if($uc->course_completed == 1)
                                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200 flex items-center space-x-1">
                                                    <i data-lucide="check" class="w-3 h-3"></i>
                                                    <span>Completed</span>
                                                </span>
                                            @else
                                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-blue-100 text-blue-800 border border-blue-200 flex items-center space-x-1">
                                                    <i data-lucide="loader" class="w-3 h-3 animate-spin"></i>
                                                    <span>Active Study</span>
                                                </span>
                                            @endif
                                            <span class="text-[10px] font-mono text-slate-400">ID #{{ $course->id }}</span>
                                        </div>

                                        <h4 class="text-base font-extrabold text-slate-900 line-clamp-1">
                                            {{ $course->title }}
                                        </h4>
                                        <p class="text-xs text-slate-500 line-clamp-2">
                                            {{ $course->description }}
                                        </p>
                                    </div>

                                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                                        <a href="{{ route('course.show', [$course->id]) }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-un-blue text-white text-xs font-bold transition flex items-center space-x-1.5">
                                            <span>Enter Learning Studio</span>
                                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                        </a>

                                        <button type="button" data-action="unenroll" data-course-id="{{ $course->id }}" class="text-xs font-bold text-slate-400 hover:text-rose-600 transition cursor-pointer">
                                            Withdraw
                                        </button>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

        <!-- ========================================== -->
        <!-- SCENARIO 2 & 3: AUTHOR & ADMIN STUDIO      -->
        <!-- ========================================== -->
        @else
            @php
                $authoredCourses = \App\Course::where('user_id', $currentUser->id)->get();
            @endphp

            <!-- Instructor Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 glass-panel p-6 sm:p-8 rounded-3xl">
                <div class="space-y-1">
                    <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full {{ $userRole == 'Admin' ? 'bg-indigo-100 text-indigo-800' : 'bg-un-blue/10 text-un-blue' }} text-xs font-bold uppercase tracking-wider">
                        <i data-lucide="{{ $userRole == 'Admin' ? 'shield-check' : 'pen-tool' }}" class="w-3.5 h-3.5"></i>
                        <span>{{ $userRole == 'Admin' ? 'Global Admin Governance' : 'Certified Educator Studio' }}</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        {{ $userRole == 'Admin' ? 'Platform Governance Command Center' : 'Instructor Studio & Application Queue' }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Review pending applicant dossiers and manage published educational modules.
                    </p>
                </div>

                <div class="flex items-center space-x-3">
                    <a href="{{ route('course.create') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-un-blue to-un-dark hover:from-un-dark hover:to-un-deep text-white text-xs font-bold shadow-md shadow-un-blue/20 transition flex items-center space-x-1.5">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Publish New Module</span>
                    </a>
                    @if($userRole == 'Admin')
                        <a href="{{ route('user.index') }}" class="px-4 py-2.5 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs font-bold hover:bg-indigo-100 transition flex items-center space-x-1.5">
                            <i data-lucide="users" class="w-4 h-4"></i>
                            <span>User Directory</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- KPI Metric Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="glass-card p-6 rounded-3xl space-y-1">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pending Applications</span>
                    <div class="flex items-baseline space-x-2">
                        <span data-counter="enrollments" class="text-3xl font-extrabold text-amber-500 font-mono">{{ $enrollments->count() }}</span>
                        <span class="text-xs text-slate-500">In Review</span>
                    </div>
                </div>

                <div class="glass-card p-6 rounded-3xl space-y-1">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Authored Modules</span>
                    <div class="flex items-baseline space-x-2">
                        <span class="text-3xl font-extrabold text-un-blue font-mono">{{ $authoredCourses->count() }}</span>
                        <span class="text-xs text-slate-500">Active</span>
                    </div>
                </div>

                <div class="glass-card p-6 rounded-3xl space-y-1">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">OER Accreditation</span>
                    <div class="flex items-baseline space-x-2">
                        <span class="text-3xl font-extrabold text-emerald-600 font-mono">100%</span>
                        <span class="text-xs text-slate-500">Verified</span>
                    </div>
                </div>
            </div>

            <!-- Pending Enrollment Review Queue -->
            <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-extrabold text-slate-900 tracking-tight flex items-center space-x-2">
                        <i data-lucide="inbox" class="w-4 h-4 text-un-blue"></i>
                        <span>Applicant Enrollment Dossiers</span>
                    </h3>
                    <span class="text-xs text-slate-400 font-mono">{{ $enrollments->count() }} Awaiting Review</span>
                </div>

                @if ($enrollments->isEmpty())
                    <div class="text-center py-10 space-y-3 max-w-md mx-auto">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-100/70 text-emerald-600 flex items-center justify-center mx-auto">
                            <i data-lucide="check-check" class="w-7 h-7"></i>
                        </div>
                        <h4 class="text-base font-bold text-slate-900">Application Queue Cleared</h4>
                        <p class="text-xs text-slate-500">
                            All student enrollment dossiers for your courses have been processed.
                        </p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($enrollments as $enrollment)
                            <div class="p-4 rounded-2xl bg-white/90 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-extrabold text-sm">
                                        {{ strtoupper(substr(optional($enrollment->user)->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-slate-900">{{ optional($enrollment->user)->name ?? 'Learner' }}</h4>
                                        <p class="text-xs text-slate-500">{{ optional($enrollment->user)->email ?? 'N/A' }}</p>
                                    </div>
                                </div>

                                <div class="flex-1 sm:px-4">
                                    <span class="block text-[11px] font-semibold text-slate-400 uppercase">Target Course</span>
                                    <span class="text-xs font-bold text-un-blue truncate block max-w-xs">{{ optional($enrollment->course)->title ?? 'Module' }}</span>
                                </div>

                                <div class="flex items-center space-x-2 w-full sm:w-auto justify-end">
                                    <button type="button" data-action="approve" data-user-id="{{ $enrollment->user_id }}" data-course-id="{{ $enrollment->course_id }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition flex items-center space-x-1 cursor-pointer">
                                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                        <span>Approve</span>
                                    </button>
                                    <button type="button" data-action="disapprove" data-user-id="{{ $enrollment->user_id }}" data-course-id="{{ $enrollment->course_id }}" class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold border border-rose-200 transition flex items-center space-x-1 cursor-pointer">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                        <span>Decline</span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Authored Modules List -->
            @if($authoredCourses->isNotEmpty())
                <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h3 class="text-sm font-extrabold text-slate-900 tracking-tight flex items-center space-x-2">
                            <i data-lucide="layers" class="w-4 h-4 text-un-blue"></i>
                            <span>My Authored Curricula</span>
                        </h3>
                        <span class="text-xs text-slate-400 font-mono">{{ $authoredCourses->count() }} Modules</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($authoredCourses as $c)
                            <div class="p-4 rounded-2xl bg-white border border-slate-200 flex items-center justify-between gap-4">
                                <div class="truncate">
                                    <h4 class="text-sm font-bold text-slate-900 truncate">{{ $c->title }}</h4>
                                    <span class="text-[11px] text-slate-400">Created {{ optional($c->created_at)->toFormattedDateString() }}</span>
                                </div>
                                <div class="flex items-center space-x-2 flex-shrink-0">
                                    <a href="{{ route('course.edit', [$c->id]) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                        Edit
                                    </a>
                                    <a href="{{ route('course.show', [$c->id]) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-un-blue text-white text-xs font-bold transition">
                                        View
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif

    </div>
@endguest
@endsection