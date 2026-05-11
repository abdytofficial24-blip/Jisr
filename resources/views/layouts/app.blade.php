<!DOCTYPE html>
@php($isArabic = app()->getLocale() === 'ar')
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('app.name'))</title>

    <meta name="description" content="@yield('meta_description', 'Jisr connects top talent to Remote Jobs in MENA, Tech Careers in Saudi Arabia, and global opportunities.')">
    <meta name="robots" content="@yield('meta_robots', 'index,follow')">

    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title', config('app.name'))))">
    <meta property="og:description" content="@yield('og_description', trim($__env->yieldContent('meta_description', 'Browse the latest job opportunities.')))">
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta property="og:type" content="@yield('og_type', 'website')">

    {{-- Twitter --}}
    <meta name="twitter:card" content="@yield('twitter_card', 'summary')">
    <meta name="twitter:title" content="@yield('twitter_title', trim($__env->yieldContent('title', config('app.name'))))">
    <meta name="twitter:description" content="@yield('twitter_description', trim($__env->yieldContent('meta_description', 'Browse the latest job opportunities.')))">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Tajawal:wght@400;500;700&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            :root { color-scheme: light; }
            body { margin: 0; font-family: "Inter","Instrument Sans","Noto Sans Arabic", ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, "Noto Sans", "Liberation Sans", sans-serif; background: #f8fafc; color: #0f172a; }
            .font-ar { font-family: "Tajawal","IBM Plex Sans Arabic","Noto Sans Arabic", ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
            a { color: inherit; text-decoration: none; }
            .container { max-width: 72rem; margin: 0 auto; padding: 0 1rem; }
            header, footer { background: #fff; border-color: #e2e8f0; border-style: solid; border-width: 0 0 1px 0; }
            footer { border-width: 1px 0 0 0; }
            nav a { color: #334155; font-size: 0.875rem; }
            nav a:hover { color: #0f172a; }
            main { padding: 2rem 0; }
            .card { background:#fff; border:1px solid #e2e8f0; border-radius: 0.75rem; padding: 1rem; }
            .adslot { background:#f1f5f9; border:1px dashed #cbd5e1; border-radius: 0.75rem; display:flex; align-items:center; justify-content:center; color:#475569; font-size:0.875rem; font-weight:600; }
        </style>
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased {{ $isArabic ? 'font-ar' : 'font-sans' }}">
    <header class="sticky top-0 z-50 border-b border-slate-200/60 bg-white/75 backdrop-blur supports-[backdrop-filter]:bg-white/60 shadow-sm">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="font-bold tracking-tight text-slate-900">
                Jisr
            </a>

            <nav class="flex items-center gap-4 text-sm">
                <a class="text-slate-700 hover:text-slate-900" href="{{ route('home') }}">{{ __('ui.home') }}</a>
                <a class="text-slate-700 hover:text-slate-900" href="{{ route('jobs.index') }}">{{ __('ui.all_jobs') }}</a>
                <a class="text-slate-700 hover:text-slate-900" href="{{ route('privacy') }}">{{ __('ui.privacy') }}</a>
                <a class="text-slate-700 hover:text-slate-900" href="{{ route('contact') }}">{{ __('ui.contact') }}</a>

                <form method="POST" action="{{ route('locale.switch') }}" class="inline-flex items-center gap-2">
                    @csrf
                    <label for="locale" class="sr-only">{{ __('ui.language') }}</label>
                    <select
                        id="locale"
                        name="locale"
                        onchange="this.form.submit()"
                        class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200"
                    >
                        <option value="en" @selected(app()->getLocale() === 'en')>{{ __('ui.english') }}</option>
                        <option value="ar" @selected(app()->getLocale() === 'ar')>{{ __('ui.arabic') }}</option>
                    </select>
                </form>
            </nav>
        </div>
    </header>

    {{-- Ad Slot: Horizontal banner below Navbar --}}
    <div class="border-b border-slate-200 bg-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-4 sm:px-6">
            <div class="rounded-2xl border border-slate-200 bg-white px-4 py-4 shadow-sm">
                <div class="mb-1 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Sponsored</div>
                <div class="flex h-16 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm font-semibold text-slate-600">
                    Ad Space (Future Google AdSense)
                </div>
            </div>
        </div>
    </div>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @if (session('status'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Ad Slot: Footer --}}
    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white px-4 py-4 shadow-sm">
                <div class="mb-1 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Sponsored</div>
                <div class="flex h-20 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm font-semibold text-slate-600">
                    Ad Space (Future Google AdSense)
                </div>
            </div>

            <div class="flex flex-col gap-2 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between">
                <div>&copy; {{ now()->year }} {{ config('app.name', 'Job Board') }}</div>
                <div class="flex gap-4">
                    <a class="hover:text-slate-900" href="{{ route('privacy') }}">{{ __('ui.privacy') }}</a>
                    <a class="hover:text-slate-900" href="{{ route('contact') }}">{{ __('ui.contact') }}</a>
                    <a class="hover:text-slate-900" href="{{ route('admin.jobs.index') }}">{{ __('ui.admin') }}</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

