@extends('layouts.app')

@section('title', ($title ?? 'Jobs').' - '.config('app.name'))
@section('meta_description', 'Remote Jobs in MENA, Tech Careers in Saudi Arabia, and premium GCC hiring through Jisr for top talent recruitment.')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">{{ $title ?? 'Jobs' }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                Jisr connects world-class MENA talent with global employers across the Dubai tech scene and Vision 2030 career opportunities.
            </p>
        </div>

        @if (($showAllLink ?? false) === true)
            <a
                href="{{ route('jobs.index') }}"
                class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                View all jobs
            </a>
        @endif
    </div>

    <div class="grid gap-8 md:grid-cols-[1fr_320px]">
        <div>
            @php
                $items = $jobs instanceof \Illuminate\Pagination\AbstractPaginator ? $jobs->items() : $jobs;
            @endphp

            @if (count($items) === 0)
                <div class="rounded-xl border border-slate-200 bg-white p-8 text-center">
                    <div class="text-lg font-medium text-slate-900">No jobs yet</div>
                    <div class="mt-2 text-sm text-slate-600">Check back soon.</div>
                </div>
            @else
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ($items as $i => $job)
                        <article class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h2 class="truncate text-lg font-bold text-slate-900">
                                        <a class="outline-none hover:underline hover:underline-offset-4 focus-visible:underline focus-visible:underline-offset-4" href="{{ route('jobs.show', $job) }}">
                                            {{ $job->title }}
                                        </a>
                                    </h2>
                                    <div class="mt-2 flex flex-col gap-2 text-sm text-slate-600">
                                        <div class="flex items-center gap-2">
                                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M3 21h18M6 21V7a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v14M9 21v-8h6v8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span class="font-semibold text-slate-800">{{ $job->company_name }}</span>
                                        </div>
                                        @if ($job->location)
                                            <div class="flex items-center gap-2">
                                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                    <path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M12 10.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <span>{{ $job->location }}</span>
                                            </div>
                                        @endif
                                        <div class="flex flex-wrap items-center gap-2 text-xs">
                                            <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-slate-600">{{ __('jobs.'.($job->job_type ?? 'on_site')) }}</span>
                                            <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-slate-600">{{ __('jobs.'.($job->employment_type ?? 'full_time')) }}</span>
                                            @if ($job->salary_min || $job->salary_max)
                                                <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-slate-600">
                                                    {{ __('jobs.salary') }}:
                                                    {{ $job->salary_min ? number_format($job->salary_min) : '0' }}
                                                    -
                                                    {{ $job->salary_max ? number_format($job->salary_max) : __('jobs.open') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <p class="mt-4 text-sm leading-6 text-slate-700">
                                {{ \Illuminate\Support\Str::of($job->description)->stripTags()->limit(240) }}
                            </p>

                            <div class="mt-5 flex items-center justify-between gap-3">
                                <span class="inline-flex items-center gap-1.5 text-xs text-slate-500">
                                    <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M12 8v4l3 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Posted {{ $job->created_at?->diffForHumans() }}
                                </span>
                                <a
                                    class="inline-flex items-center rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-200"
                                    href="{{ route('jobs.show', $job) }}"
                                >
                                    Apply
                                </a>
                            </div>
                        </article>

                        {{-- Ad Slot: Between cards on mobile --}}
                        @if ($i === 2)
                            <div class="sm:col-span-2 md:hidden">
                                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-4 shadow-sm">
                                    <div class="mb-1 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Sponsored</div>
                                    <div class="flex h-20 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm font-semibold text-slate-600">
                                        Ad Space (Future Google AdSense)
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

            @if ($jobs instanceof \Illuminate\Pagination\AbstractPaginator)
                <div class="mt-8">
                    {{ $jobs->links() }}
                </div>
            @endif
        </div>

        {{-- Ad Slot: Sidebar (desktop) --}}
        <aside class="hidden md:block">
            <div class="sticky top-6 space-y-4">
                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-4 shadow-sm">
                    <div class="mb-1 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Sponsored</div>
                    <div class="flex h-64 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm font-semibold text-slate-600">
                        Ad Space (Future Google AdSense)
                    </div>
                </div>
            </div>
        </aside>
    </div>
@endsection

