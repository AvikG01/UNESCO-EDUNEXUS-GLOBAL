@extends('layouts.index')

@section('content')
@if(!Auth::check() || optional(optional(Auth::user())->role->first())->name != 'Admin')
    <!-- Security Authorization Guard for Non-Admins -->
    <div class="glass-card rounded-3xl p-12 text-center max-w-md mx-auto my-12 space-y-4 border-rose-200">
        <div class="w-16 h-16 rounded-3xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto shadow-inner">
            <i data-lucide="shield-alert" class="w-8 h-8"></i>
        </div>
        <h2 class="text-xl font-extrabold text-slate-900">Privilege Restriction</h2>
        <p class="text-xs text-slate-500">
            Access to the Global Membership Governance Console requires Administrator accreditation. Steering you to your authorized dashboard...
        </p>
        <script>
            setTimeout(() => {
                window.location.href = "{{ route('dashboard') }}";
            }, 800);
        </script>
    </div>
@else
    <div class="space-y-8 max-w-6xl mx-auto">

        <!-- Governance Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 glass-panel p-6 sm:p-8 rounded-3xl">
            <div class="space-y-1">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs font-bold uppercase tracking-wider">
                    <i data-lucide="shield" class="w-3.5 h-3.5 text-indigo-600"></i>
                    <span>Platform Governance Console</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Global Membership & Role Directory
                </h1>
                <p class="text-xs sm:text-sm text-slate-500">
                    Oversee platform user accounts, accreditation credentials, and role privileges across the global registry.
                </p>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('user.create') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-un-blue to-un-dark hover:from-un-dark hover:to-un-deep text-white text-sm font-bold shadow-md shadow-un-blue/20 hover:shadow-lg transition flex items-center space-x-2">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    <span>Add Platform User</span>
                </a>
            </div>
        </div>

        <!-- Search & Filter Bar -->
        <div class="glass-panel p-4 rounded-2xl flex items-center justify-between gap-4">
            <div class="relative flex-1 max-w-md">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input 
                    type="text" 
                    id="user-search-input"
                    placeholder="Filter users by name, email, or role..." 
                    class="w-full pl-10 pr-4 py-2 rounded-xl bg-white/90 border border-slate-200 focus:border-un-blue focus:ring-2 focus:ring-un-blue/20 text-xs text-slate-800 placeholder-slate-400 transition outline-none"
                >
            </div>
            <span id="user-count-badge" class="text-xs font-bold text-slate-500 font-mono">
                {{ $users->count() }} Registered Accounts
            </span>
        </div>

        <!-- User Directory Table / Cards -->
        <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-4">
            <div class="hidden md:grid grid-cols-12 gap-4 pb-3 border-b border-slate-200/80 text-xs font-bold text-slate-400 uppercase tracking-wider">
                <div class="col-span-5">Member Identity</div>
                <div class="col-span-3">Assigned Role</div>
                <div class="col-span-4 text-right">Administrative Actions</div>
            </div>

            <div id="user-list-container" class="space-y-3">
                @foreach ($users as $user)
                    @php
                        $roleName = optional($user->role->first())->name ?? 'Student';
                    @endphp
                    <div class="user-row p-4 rounded-2xl bg-white/90 border border-slate-200/80 shadow-sm hover:border-un-blue/30 transition flex flex-col md:grid md:grid-cols-12 gap-3 items-start md:items-center" data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}" data-role="{{ strtolower($roleName) }}">
                        
                        <!-- Member Identity -->
                        <div class="col-span-5 flex items-center space-x-3 w-full">
                            <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold text-sm shadow-sm flex-shrink-0">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="truncate">
                                <h4 class="text-sm font-extrabold text-slate-900 truncate">{{ $user->name }}</h4>
                                <p class="text-xs text-slate-500 truncate flex items-center space-x-1">
                                    <i data-lucide="mail" class="w-3 h-3 text-slate-400"></i>
                                    <span>{{ $user->email }}</span>
                                </p>
                            </div>
                        </div>

                        <!-- Role Badge -->
                        <div class="col-span-3">
                            @if($roleName == 'Admin')
                                <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-indigo-100 text-indigo-800 border border-indigo-200">
                                    <i data-lucide="shield-check" class="w-3 h-3 text-indigo-600"></i>
                                    <span>Administrator</span>
                                </span>
                            @elseif($roleName == 'Author')
                                <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-un-blue/10 text-un-blue border border-un-blue/20">
                                    <i data-lucide="pen-tool" class="w-3 h-3 text-un-blue"></i>
                                    <span>Educator / Author</span>
                                </span>
                            @else
                                <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    <i data-lucide="graduation-cap" class="w-3 h-3 text-emerald-600"></i>
                                    <span>Enrolled Scholar</span>
                                </span>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="col-span-4 flex items-center justify-end space-x-2 w-full pt-2 md:pt-0 border-t md:border-t-0 border-slate-100">
                            <a href="{{ route('user.edit', [$user->id]) }}" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center space-x-1">
                                <i data-lucide="edit" class="w-3.5 h-3.5"></i>
                                <span>Edit</span>
                            </a>

                            <button type="button" data-action="delete-user" data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 text-xs font-bold transition flex items-center space-x-1 cursor-pointer">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                <span>Delete</span>
                            </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('user-search-input');
        const userRows = document.querySelectorAll('.user-row');
        const countBadge = document.getElementById('user-count-badge');

        if (searchInput && userRows.length > 0) {
            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.toLowerCase().trim();
                let visibleCount = 0;

                userRows.forEach(row => {
                    const name = row.getAttribute('data-name') || '';
                    const email = row.getAttribute('data-email') || '';
                    const role = row.getAttribute('data-role') || '';

                    if (name.includes(query) || email.includes(query) || role.includes(query)) {
                        row.style.display = 'flex';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                if (countBadge) {
                    countBadge.textContent = `${visibleCount} Accounts Filtered`;
                }
            });
        }
    });
</script>
@endif
@endsection