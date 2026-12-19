<div class="space-y-6">
    <!-- User Name -->
    <div class="space-y-2">
        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
            Full Name <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i data-lucide="user" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            {!! Form::text('name', null, [
                'class' => 'w-full pl-10 pr-4 py-3 rounded-2xl bg-white border border-slate-200 focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm font-semibold text-slate-800 placeholder-slate-400 transition outline-none',
                'placeholder' => 'e.g. Dr. Jane Doe',
                'required' => 'required'
            ]) !!}
        </div>
    </div>

    <!-- Email Address -->
    <div class="space-y-2">
        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
            Institutional Email Address <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            {!! Form::email('email', null, [
                'class' => 'w-full pl-10 pr-4 py-3 rounded-2xl bg-white border border-slate-200 focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm font-semibold text-slate-800 placeholder-slate-400 transition outline-none',
                'placeholder' => 'scholar@edunexus.unesco.org',
                'required' => 'required'
            ]) !!}
        </div>
    </div>

    <!-- Role Selection Dropdown -->
    <div class="space-y-2">
        <label for="role" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
            Platform Authorization Role <span class="text-rose-500">*</span>
        </label>
        @if(Auth::check() && optional(Auth::user()->role->first())->name == 'Admin')
            <div class="relative">
                <i data-lucide="shield" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                {!! Form::select('role', $roles, null, [
                    'class' => 'w-full pl-10 pr-4 py-3 rounded-2xl bg-white border border-slate-200 focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm font-semibold text-slate-800 transition outline-none cursor-pointer appearance-none'
                ]) !!}
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        @else
            <div class="p-3.5 rounded-2xl bg-slate-100 border border-slate-200 text-xs font-bold text-slate-700 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <i data-lucide="shield" class="w-4 h-4 text-un-blue"></i>
                    <span>{{ Auth::check() ? (optional(($user ?? Auth::user())->role->first())->name ?? 'Student') : 'Student' }}</span>
                </div>
                <span class="text-[10px] text-slate-400 font-mono">Role locked by Governance</span>
            </div>
            <input type="hidden" name="role" value="{{ Auth::check() ? (optional(($user ?? Auth::user())->role->first())->id ?? 3) : 3 }}">
        @endif
    </div>

    <!-- Password Input -->
    <div class="space-y-2">
        <div class="flex items-center justify-between">
            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                Account Password
            </label>
            <span class="text-[11px] text-slate-400 font-medium">Leave blank to retain current key</span>
        </div>
        <div class="relative">
            <i data-lucide="key" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            {!! Form::password('password', [
                'class' => 'w-full pl-10 pr-4 py-3 rounded-2xl bg-white border border-slate-200 focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-sm text-slate-800 placeholder-slate-400 transition outline-none',
                'placeholder' => 'Enter security passphrase (min. 6 characters)'
            ]) !!}
        </div>
    </div>

    <!-- Submit Row -->
    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
        <a href="{{ route('user.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition">
            Cancel
        </a>

        <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-un-blue to-un-dark hover:from-un-dark hover:to-un-deep text-white text-xs font-bold shadow-md shadow-un-blue/25 hover:shadow-lg transition flex items-center space-x-2">
            <i data-lucide="check" class="w-4 h-4"></i>
            <span>{{ $submitbuttontext }}</span>
        </button>
    </div>
</div>

{!! Form::close() !!}