@extends('layouts.index')

@section('content')
<div class="space-y-12">

    <!-- UNESCO SDG-4 Hero & Impact Telemetry Banner -->
    <div class="relative overflow-hidden rounded-3xl p-8 sm:p-12 glass-panel border border-white/90 shadow-2xl shadow-un-blue/10">
        <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-gradient-to-br from-un-cyan/20 to-un-blue/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 w-80 h-80 rounded-full bg-gradient-to-tr from-emerald-400/10 to-un-blue/15 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-3xl space-y-5">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-un-blue/10 border border-un-blue/25 text-un-blue text-xs font-bold tracking-wide uppercase">
                <span class="w-2 h-2 rounded-full bg-un-cyan pulse-glow"></span>
                <span>UNESCO SDG-4 • Global Open Knowledge Network</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.15]">
                Empowering Minds Through <span class="bg-gradient-to-r from-un-blue via-un-dark to-un-cyan bg-clip-text text-transparent">Inclusive Global Education</span>
            </h1>

            <p class="text-base sm:text-lg text-slate-600 leading-relaxed font-normal">
                Access verified international curricula, self-paced academic modules, and open educational resources. Designed to bridge the global digital divide with zero socioeconomic friction.
            </p>

            <!-- Quick Telemetry Metrics -->
            <div class="pt-4 grid grid-cols-2 sm:grid-cols-4 gap-4 border-t border-slate-200/80">
                <div>
                    <span class="block text-xl sm:text-2xl font-extrabold text-slate-900 font-mono">100%</span>
                    <span class="text-xs text-slate-500 font-medium">Open & Non-Profit</span>
                </div>
                <div>
                    <span class="block text-xl sm:text-2xl font-extrabold text-un-blue font-mono">SDG 4</span>
                    <span class="text-xs text-slate-500 font-medium">Quality Education</span>
                </div>
                <div>
                    <span class="block text-xl sm:text-2xl font-extrabold text-emerald-600 font-mono">1-Click</span>
                    <span class="text-xs text-slate-500 font-medium">Direct Enrollment</span>
                </div>
                <div>
                    <span class="block text-xl sm:text-2xl font-extrabold text-indigo-600 font-mono">Verified</span>
                    <span class="text-xs text-slate-500 font-medium">Author Credentials</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Controls Bar: Real-Time Instant Search & Instructor Actions -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 glass-panel p-4 rounded-2xl">
        <!-- Live Instant Search Bar -->
        <div class="relative flex-1 max-w-md">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            <input 
                type="text" 
                id="course-search-input"
                placeholder="Search curricula by title, instructor, or topic..." 
                class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/90 border border-slate-200 focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm text-slate-800 placeholder-slate-400 transition outline-none"
            >
        </div>

        <div class="flex items-center space-x-3">
            @if (Auth::check() && (optional(Auth::user()->role->first())->name == 'Author' || optional(Auth::user()->role->first())->name == 'Admin'))
                <a href="{{ route('course.create') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-gradient-to-r from-un-blue to-un-dark hover:from-un-dark hover:to-un-deep text-white text-sm font-bold shadow-md shadow-un-blue/20 hover:shadow-lg hover:shadow-un-blue/30 transition flex items-center justify-center space-x-2 group">
                    <i data-lucide="plus-circle" class="w-4 h-4 group-hover:rotate-90 transition transform"></i>
                    <span>Publish Curriculum</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Bento-Grid Course Catalog Section -->
    <section>
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Academic Curricula Directory</h2>
                <p class="text-sm text-slate-500">Explore accredited modules authored by global educational specialists.</p>
            </div>
            <span id="course-count-badge" class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 font-mono">
                {{ $courses->count() }} {{ $courses->count() == 1 ? 'Course' : 'Courses' }}
            </span>
        </div>

        @if ($courses->isEmpty())
            <!-- Empty State -->
            <div class="glass-card rounded-3xl p-12 text-center space-y-4 max-w-lg mx-auto my-8 border-dashed border-2 border-slate-200">
                <div class="w-16 h-16 rounded-2xl bg-un-blue/10 text-un-blue flex items-center justify-center mx-auto">
                    <i data-lucide="book-open" class="w-8 h-8"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-800">No Curricula Discovered Yet</h3>
                <p class="text-sm text-slate-500 max-w-sm mx-auto">
                    {{ session('course') ?? 'Currently there are no registered courses in this workspace. Certified instructors may begin by authoring one.' }}
                </p>
                @if (Auth::check() && (optional(Auth::user()->role->first())->name == 'Author' || optional(Auth::user()->role->first())->name == 'Admin'))
                    <a href="{{ route('course.create') }}" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-un-blue text-white text-sm font-bold shadow-md hover:bg-un-dark transition">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Create Initial Course</span>
                    </a>
                @endif
            </div>
        @else
            <!-- Bento-Grid Course Cards -->
            <div id="course-grid-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($courses as $course)
                    <article class="course-card glass-card rounded-3xl overflow-hidden flex flex-col justify-between group" data-title="{{ strtolower($course->title) }}" data-author="{{ strtolower(optional($course->author)->name ?? '') }}" data-description="{{ strtolower($course->description) }}">
                        <div>
                            <!-- Course Thumbnail Container -->
                            <div class="relative h-48 w-full bg-slate-100 overflow-hidden">
                                @if(!empty($course->thumbnail))
                                    <img 
                                        src="/storage/{{ $course->thumbnail }}" 
                                        alt="{{ $course->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                        onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'w-full h-full bg-gradient-to-tr from-un-blue/30 to-un-cyan/20 flex items-center justify-center text-un-blue\'><i data-lucide=\'graduation-cap\' class=\'w-12 h-12\'></i></div>'; lucide.createIcons();"
                                    >
                                @else
                                    <div class="w-full h-full bg-gradient-to-tr from-un-blue/30 via-slate-100 to-un-cyan/20 flex items-center justify-center text-un-blue">
                                        <i data-lucide="book-open" class="w-12 h-12"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
                                
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase bg-white/90 backdrop-blur-md text-un-blue border border-white/80 shadow-sm">
                                    SDG-4 Verified
                                </span>
                            </div>

                            <!-- Content Details -->
                            <div class="p-6 space-y-3">
                                <div class="flex items-center space-x-2 text-xs text-slate-500">
                                    <div class="w-5 h-5 rounded-full bg-slate-800 text-white flex items-center justify-center text-[10px] font-bold">
                                        {{ strtoupper(substr(optional($course->author)->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <span class="font-semibold text-slate-700">{{ optional($course->author)->name ?? 'Certified Educator' }}</span>
                                    <span>•</span>
                                    <span>{{ optional($course->created_at)->toFormattedDateString() ?? 'Academic Edition' }}</span>
                                </div>

                                <h3 class="text-lg font-extrabold text-slate-900 group-hover:text-un-blue transition line-clamp-1">
                                    <a href="{{ route('course.show', [$course->id]) }}">
                                        {{ $course->title }}
                                    </a>
                                </h3>

                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $course->description }}
                                </p>
                            </div>
                        </div>

                        <!-- Card Footer Action -->
                        <div class="px-6 pb-6 pt-3 border-t border-slate-100/80 flex items-center justify-between">
                            <span class="text-xs font-bold text-emerald-600 flex items-center space-x-1">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                <span>Open Access</span>
                            </span>

                            <a href="{{ route('course.show', [$course->id]) }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-900 hover:bg-un-blue text-white shadow-sm hover:shadow-md transition flex items-center space-x-1.5 group-hover:translate-x-0.5">
                                <span>Access Syllabus</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>

<!-- Client-Side Instant Filter Engine -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('course-search-input');
        const courseCards = document.querySelectorAll('.course-card');
        const countBadge = document.getElementById('course-count-badge');

        if (searchInput && courseCards.length > 0) {
            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.toLowerCase().trim();
                let visibleCount = 0;

                courseCards.forEach(card => {
                    const title = card.getAttribute('data-title') || '';
                    const author = card.getAttribute('data-author') || '';
                    const description = card.getAttribute('data-description') || '';

                    if (title.includes(query) || author.includes(query) || description.includes(query)) {
                        card.style.display = 'flex';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                if (countBadge) {
                    countBadge.textContent = `${visibleCount} ${visibleCount === 1 ? 'Course' : 'Courses'} Found`;
                }
            });
        }
    });
</script>
@endsection