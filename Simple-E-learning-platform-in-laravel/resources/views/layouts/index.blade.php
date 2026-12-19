@php if (!isset($errors)) { $errors = new \Illuminate\Support\ViewErrorBag(); } @endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>UNESCO EDUNEXUS GLOBAL | UN SDG-4 Inclusive Learning Infrastructure</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN with Custom UNESCO Tokens -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        un: {
                            blue: '#0072CE',
                            dark: '#005A9E',
                            deep: '#003E6B',
                            cyan: '#00D2FF',
                            glow: 'rgba(0, 210, 255, 0.15)',
                            emerald: '#10B981',
                            amber: '#F59E0B',
                            rose: '#F43F5E',
                            slate: '#0B132B',
                            surface: 'rgba(255, 255, 255, 0.85)',
                            darkSurface: 'rgba(15, 23, 42, 0.82)',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    boxShadow: {
                        'glass': '0 8px 32px 0 rgba(0, 114, 206, 0.08)',
                        'glass-hover': '0 16px 40px 0 rgba(0, 114, 206, 0.16)',
                        'glow': '0 0 25px -5px rgba(0, 210, 255, 0.4)',
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Axios HTTP Client & UNESCO EduNexus API Engine -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="/js/edunexus-api.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at 10% 20%, rgba(0, 114, 206, 0.08) 0%, transparent 40%),
                        radial-gradient(circle at 90% 80%, rgba(0, 210, 255, 0.08) 0%, transparent 40%),
                        radial-gradient(circle at 50% 50%, rgba(16, 185, 129, 0.03) 0%, transparent 60%),
                        #F8FAFC;
            min-height: 100vh;
            color: #0F172A;
            overflow-x: hidden;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 10px 30px -5px rgba(0, 114, 206, 0.07);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .glass-card:hover {
            transform: translateY(-4px);
            border-color: rgba(0, 114, 206, 0.35);
            box-shadow: 0 20px 35px -10px rgba(0, 114, 206, 0.15);
        }

        @keyframes pulseGlow {
            0%, 100% { opacity: 0.85; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.08); }
        }
        .pulse-glow {
            animation: pulseGlow 2.8s infinite ease-in-out;
        }

        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #F1F5F9; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
    </style>

    <!-- Client-Side Security Identity Manifest -->
    <script>
        window.EduAuth = {
            isAuthenticated: {{ Auth::check() ? 'true' : 'false' }},
            user: @if(Auth::check()) {
                id: {{ Auth::id() }},
                name: "{{ addslashes(Auth::user()->name) }}",
                email: "{{ addslashes(Auth::user()->email) }}",
                role: "{{ optional(Auth::user()->role->first())->name ?? 'Student' }}"
            } @else null @endif,
            csrfToken: "{{ csrf_token() }}",
            loginUrl: "{{ route('login') }}",
            homeUrl: "{{ route('home') }}",
            dashboardUrl: "{{ route('dashboard') }}",
            userIndexUrl: "{{ route('user.index') }}"
        };
    </script>
</head>
<body class="flex flex-col justify-between antialiased selection:bg-un-blue selection:text-white">

    <!-- Global Toast Notification Center -->
    <div id="edunexus-toast-container" class="fixed top-6 right-6 z-50 flex flex-col space-y-3 pointer-events-none"></div>

    <!-- Navigation Header -->
    @include('layouts.header')

    <!-- Main Content Viewport -->
    <main class="flex-grow pt-24 pb-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full" id="pagecontent">
        @yield('content')
    </main>

    <!-- UNESCO Footer -->
    @include('layouts.footer')

    <!-- Full-Stack Security Engine & Route Guard -->
    <script>
        (function() {
            // 1. Global Toast Notification System
            window.showEduToast = function(message, type = 'success', title = 'Security Monitor') {
                const container = document.getElementById('edunexus-toast-container');
                if (!container) return;

                const toast = document.createElement('div');
                toast.className = `pointer-events-auto transform transition-all duration-300 ease-out translate-y-2 opacity-0 flex items-start p-4 rounded-2xl glass-panel shadow-2xl border ${
                    type === 'success' ? 'border-emerald-300/80 bg-white/95' :
                    type === 'error' ? 'border-rose-300/80 bg-white/95' :
                    type === 'warning' ? 'border-amber-300/80 bg-white/95' : 'border-blue-300/80 bg-white/95'
                } max-w-md w-96`;

                const icon = type === 'success' ? 'shield-check' :
                             type === 'error' ? 'shield-alert' :
                             type === 'warning' ? 'alert-triangle' : 'info';
                const iconColor = type === 'success' ? 'text-emerald-600' :
                                  type === 'error' ? 'text-rose-600' :
                                  type === 'warning' ? 'text-amber-600' : 'text-un-blue';

                toast.innerHTML = `
                    <div class="mr-3 flex-shrink-0 mt-0.5 ${iconColor}">
                        <i data-lucide="${icon}" class="w-5 h-5"></i>
                    </div>
                    <div class="flex-1 mr-2">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">${title}</h4>
                        <p class="text-sm font-semibold text-slate-800 mt-0.5 leading-snug">${message}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-slate-400 hover:text-slate-600 transition">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                `;

                container.appendChild(toast);
                if (window.lucide) lucide.createIcons();

                requestAnimationFrame(() => {
                    toast.classList.remove('translate-y-2', 'opacity-0');
                    toast.classList.add('translate-y-0', 'opacity-100');
                });

                setTimeout(() => {
                    toast.classList.add('opacity-0', '-translate-y-2');
                    setTimeout(() => toast.remove(), 300);
                }, 4500);
            };

            // 2. Fetch Interceptor with Automatic CSRF Injection & Session Expiry Handling
            const originalFetch = window.fetch;
            window.fetch = async function(url, options = {}) {
                options = options || {};
                options.headers = options.headers || {};

                // Attach CSRF Token and same-origin credentials for stateful Laravel sessions
                if (!options.headers['X-CSRF-TOKEN'] && window.EduAuth && window.EduAuth.csrfToken) {
                    options.headers['X-CSRF-TOKEN'] = window.EduAuth.csrfToken;
                }
                if (!options.credentials) {
                    options.credentials = 'same-origin';
                }

                try {
                    const response = await originalFetch(url, options);

                    // Handle 419 (CSRF Token Mismatch / Session Expired)
                    if (response.status === 419) {
                        window.showEduToast('Session security token expired. Re-authenticating...', 'warning', 'CSRF Protection');
                        setTimeout(() => {
                            window.location.href = window.EduAuth.loginUrl;
                        }, 1200);
                    }

                    // Handle 401 (Unauthorized)
                    if (response.status === 401) {
                        window.showEduToast('Access unauthenticated. Redirecting to Identity Gateway.', 'error', 'Security Guard');
                        setTimeout(() => {
                            window.location.href = window.EduAuth.loginUrl;
                        }, 1200);
                    }

                    return response;
                } catch (err) {
                    console.error('Secure fetch transmission failure:', err);
                    throw err;
                }
            };

            // 3. Client-Side Route Guard & Role Steerer
            function executeRouteGuards() {
                const path = window.location.pathname.toLowerCase();
                const auth = window.EduAuth;

                // Protected Routes: Require Authentication
                const protectedPrefixes = ['/dashboard', '/user'];
                const isProtectedRoute = protectedPrefixes.some(prefix => path.startsWith(prefix));

                // A. Unauthorized visitor trying to access protected paths -> Aggressive Redirect
                if (isProtectedRoute && !auth.isAuthenticated) {
                    window.showEduToast('Restricted Area: Authentication required.', 'error', 'Access Intercepted');
                    window.location.href = auth.loginUrl + '?redirect=' + encodeURIComponent(window.location.pathname);
                    return;
                }

                // B. Role-Specific Protected Paths
                if (auth.isAuthenticated && auth.user) {
                    const role = auth.user.role;

                    // Strictly Admin: /user
                    if (path === '/user' || path.startsWith('/user/create')) {
                        if (role !== 'Admin') {
                            window.showEduToast('Access denied: Administrator privileges required.', 'error', 'Authorization Fault');
                            window.location.href = auth.dashboardUrl;
                            return;
                        }
                    }

                    // Guest Gateways: /login and /register -> Steer logged in users to their workspace
                    if (path === '/login' || path === '/register') {
                        const target = (role === 'Admin') ? auth.userIndexUrl : auth.dashboardUrl;
                        window.location.href = target;
                        return;
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                if (window.lucide) lucide.createIcons();
                executeRouteGuards();

                // Detect existing session flash notifications
                @if(session('flash_message'))
                    window.showEduToast("{{ session('flash_message') }}", 'success', 'UNESCO EduNexus Status');
                @endif
                @if(session('course'))
                    window.showEduToast("{{ session('course') }}", 'info', 'Curriculum Notice');
                @endif
                @if(isset($errors) && $errors->any())
                    window.showEduToast("{{ $errors->first() }}", 'error', 'Authentication Fault');
                @endif
            });
        })();
    </script>
</body>
</html>