<div class="space-y-6">
    <!-- Course Title Input -->
    <div class="space-y-2">
        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
            Curriculum Title <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i data-lucide="book" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            {!! Form::text('title', null, [
                'class' => 'w-full pl-10 pr-4 py-3 rounded-2xl bg-white border border-slate-200 focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm font-semibold text-slate-800 placeholder-slate-400 transition outline-none',
                'placeholder' => 'e.g. Introduction to Global Environmental Policy (SDG 13)',
                'required' => 'required'
            ]) !!}
        </div>
    </div>

    <!-- Course Thumbnail Upload with Live Visual Preview -->
    <div class="space-y-2">
        <label for="thumbnail" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
            Curriculum Thumbnail Artifact <span class="text-rose-500">*</span>
        </label>
        
        <div class="p-6 rounded-2xl border-2 border-dashed border-slate-200 hover:border-un-blue/50 bg-white/70 transition flex flex-col sm:flex-row items-center gap-6">
            <div class="relative w-32 h-24 rounded-xl bg-slate-100 overflow-hidden flex-shrink-0 flex items-center justify-center border border-slate-200" id="thumbnail-preview-box">
                @if (isset($course) && !empty($course->thumbnail))
                    <img src="/storage/{{ $course->thumbnail }}" alt="Thumbnail" class="w-full h-full object-cover" id="thumbnail-preview-img">
                @else
                    <i data-lucide="image" class="w-8 h-8 text-slate-400" id="thumbnail-preview-icon"></i>
                    <img src="" alt="Preview" class="w-full h-full object-cover hidden" id="thumbnail-preview-img">
                @endif
            </div>

            <div class="flex-1 space-y-1 text-center sm:text-left">
                <p class="text-xs font-bold text-slate-700">Select High-Resolution Image</p>
                <p class="text-[11px] text-slate-500">Supports PNG, JPG, or WEBP up to 5MB (16:9 ratio recommended).</p>
                <div class="pt-2">
                    {!! Form::file('thumbnail', [
                        'class' => 'text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-un-blue file:text-white hover:file:bg-un-dark transition cursor-pointer',
                        'accept' => 'image/*',
                        'id' => 'thumbnail-file-input',
                        'required' => 'required'
                    ]) !!}
                </div>
            </div>
        </div>
    </div>

    <!-- Course Description & Syllabus Content -->
    <div class="space-y-2">
        <div class="flex items-center justify-between">
            <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                Syllabus Overview & Course Content <span class="text-rose-500">*</span>
            </label>
            <span class="text-[11px] text-slate-400 font-medium">Markdown & Plain Text Supported</span>
        </div>
        {!! Form::textarea('description', null, [
            'class' => 'w-full p-4 rounded-2xl bg-white border border-slate-200 focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm text-slate-800 placeholder-slate-400 transition outline-none leading-relaxed min-h-[180px]',
            'placeholder' => 'Detail the curriculum objectives, modular lesson breakdown, learning prerequisites, and expected competencies...',
            'required' => 'required'
        ]) !!}
    </div>

    <!-- Live Multipart Upload Progress Bar -->
    <div id="upload-progress-container" class="space-y-1.5 hidden">
        <div class="flex items-center justify-between text-xs font-bold text-slate-700">
            <span class="flex items-center space-x-1.5">
                <i data-lucide="upload-cloud" class="w-4 h-4 text-un-blue animate-bounce"></i>
                <span>Transmitting Curriculum Artifacts & Thumbnail...</span>
            </span>
            <span id="upload-progress-text" class="font-mono text-un-blue">0%</span>
        </div>
        <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden border border-slate-200">
            <div id="upload-progress-bar" class="h-full bg-gradient-to-r from-un-blue to-un-cyan transition-all duration-200" style="width: 0%"></div>
        </div>
    </div>

    <!-- Submit Action Row -->
    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
        <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition">
            Cancel
        </a>

        <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-un-blue to-un-dark hover:from-un-dark hover:to-un-deep text-white text-xs font-bold shadow-md shadow-un-blue/25 hover:shadow-lg transition flex items-center space-x-2">
            <i data-lucide="check" class="w-4 h-4"></i>
            <span>{{ $submitbuttontext }}</span>
        </button>
    </div>
</div>

{!! Form::close() !!}

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const fileInput = document.getElementById('thumbnail-file-input');
        const previewImg = document.getElementById('thumbnail-preview-img');
        const previewIcon = document.getElementById('thumbnail-preview-icon');

        if (fileInput && previewImg) {
            fileInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        previewImg.src = event.target.result;
                        previewImg.classList.remove('hidden');
                        if (previewIcon) previewIcon.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
