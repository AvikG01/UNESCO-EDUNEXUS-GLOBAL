@section('footer')
<footer class="mt-20 border-t border-slate-200/80 bg-white/70 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <div class="md:col-span-2 space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-xl bg-un-blue text-white flex items-center justify-center font-bold shadow-md shadow-un-blue/20">
                        <i data-lucide="globe-2" class="w-4 h-4"></i>
                    </div>
                    <span class="font-extrabold text-base tracking-tight text-slate-900">UNESCO EDUNEXUS GLOBAL</span>
                </div>
                <p class="text-sm text-slate-500 max-w-md leading-relaxed">
                    Advancing United Nations Sustainable Development Goal 4 (SDG-4) by democratizing open-source academic curricula, verified micro-credentials, and cross-border digital learning equity for students and authors worldwide.
                </p>
                <div class="flex items-center space-x-2 text-xs font-semibold text-slate-600">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Global Infrastructure Active • Zero-Barrier Access</span>
                </div>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800 mb-3">Academic Commons</h4>
                <ul class="space-y-2 text-sm text-slate-500">
                    <li><a href="{{ route('home') }}" class="hover:text-un-blue transition">Open Curriculum Catalog</a></li>
                    <li><a href="{{ route('course.index') }}" class="hover:text-un-blue transition">Student Workspace</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-un-blue transition">Educator Accreditation</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800 mb-3">Governance & Standards</h4>
                <ul class="space-y-2 text-sm text-slate-500">
                    <li class="flex items-center space-x-1.5">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-un-blue"></i>
                        <span>SDG 4 Quality Certified</span>
                    </li>
                    <li class="flex items-center space-x-1.5">
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-un-blue"></i>
                        <span>End-to-End Cryptography</span>
                    </li>
                    <li class="flex items-center space-x-1.5">
                        <i data-lucide="award" class="w-3.5 h-3.5 text-un-blue"></i>
                        <span>Open Educational Resources</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-8 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400">
            <p>© {{ date('Y') }} UNESCO EDUNEXUS Global Consortium. Developed under Open-Access Educational Licensing.</p>
            <p class="mt-2 sm:mt-0 font-medium text-slate-500">Empowering Inclusive Pedagogical Freedom.</p>
        </div>
    </div>
</footer>