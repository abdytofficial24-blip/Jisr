@extends('layouts.app')

@section('title', $job->title.' - '.config('app.name'))
@php
    $location = $job->location ? ' · '.$job->location : '';
    $meta = \Illuminate\Support\Str::of($job->description)->stripTags()->squish();
    $desc = \Illuminate\Support\Str::of($job->title.$location.' — '.$job->company_name.'. '.$meta)->limit(160);
@endphp
@section('meta_description', $desc)
@section('og_type', 'article')
@section('canonical', route('jobs.show', $job))

@section('content')
    <div class="mb-6">
        <a
            href="{{ route('jobs.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-slate-900"
        >
            <span aria-hidden="true">←</span>
            Back to Jobs
        </a>
    </div>

    <div class="grid gap-8 md:grid-cols-[1fr_320px]">
        <div>
            <header class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                            {{ $job->title }}
                        </h1>

                        <div class="mt-4 flex flex-col gap-2 text-sm text-slate-600 sm:flex-row sm:flex-wrap sm:items-center">
                            <span class="inline-flex items-center gap-2">
                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M3 21h18M6 21V7a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v14M9 21v-8h6v8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span class="font-semibold text-slate-800">{{ $job->company_name }}</span>
                            </span>
                            @if ($job->location)
                                <span class="hidden text-slate-300 sm:inline">•</span>
                                <span class="inline-flex items-center gap-2">
                                    <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12 10.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>{{ $job->location }}</span>
                                </span>
                            @endif
                            <span class="hidden text-slate-300 sm:inline">•</span>
                            <span class="inline-flex items-center gap-2">
                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 8v4l3 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Posted {{ $job->created_at?->diffForHumans() }}</span>
                            </span>
                            <span class="hidden text-slate-300 sm:inline">•</span>
                            <span class="font-medium text-slate-700">{{ __('jobs.'.($job->job_type ?? 'on_site')) }}</span>
                            <span class="hidden text-slate-300 sm:inline">•</span>
                            <span class="font-medium text-slate-700">{{ __('jobs.'.($job->employment_type ?? 'full_time')) }}</span>
                        </div>
                    </div>

                    <div class="shrink-0">
                        <a
                            class="inline-flex w-full items-center justify-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-200 sm:w-auto"
                            href="{{ $job->application_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Apply Now
                        </a>
                        <div class="mt-2 text-xs text-slate-500">
                            Opens the company application page in a new tab.
                        </div>
                    </div>
                </div>
            </header>

            {{-- Ad Slot: Between header and content (mobile) --}}
            <div class="mt-6 md:hidden">
                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-4 shadow-sm">
                    <div class="mb-1 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Sponsored</div>
                    <div class="flex h-20 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm font-semibold text-slate-600">
                        Ad Space (Future Google AdSense)
                    </div>
                </div>
            </div>

            <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-bold text-slate-900">Job Description</h2>
                <div class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-700">
                    {!! nl2br(e($job->description)) !!}
                </div>
            </section>
        </div>

        <aside class="hidden md:block">
            <div class="sticky top-6 space-y-4">
                {{-- Ad Slot: Sidebar (desktop) --}}
                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-4 shadow-sm">
                    <div class="mb-1 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Sponsored</div>
                    <div class="flex h-64 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm font-semibold text-slate-600">
                        Ad Space (Future Google AdSense)
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="text-sm font-bold text-slate-900">Quick details</div>
                    <dl class="mt-3 space-y-3 text-sm">
                        <div>
                            <dt class="text-slate-500">Company</dt>
                            <dd class="font-semibold text-slate-900">{{ $job->company_name }}</dd>
                        </div>
                        @if ($job->location)
                            <div>
                                <dt class="text-slate-500">Location</dt>
                                <dd class="font-semibold text-slate-900">{{ $job->location }}</dd>
                            </div>
                        @endif
                        @if ($job->salary_min || $job->salary_max)
                            <div>
                                <dt class="text-slate-500">{{ __('jobs.salary_range') }}</dt>
                                <dd class="font-semibold text-slate-900">
                                    {{ $job->salary_min ? number_format($job->salary_min) : '0' }}
                                    -
                                    {{ $job->salary_max ? number_format($job->salary_max) : __('jobs.open') }}
                                </dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-slate-500">{{ __('jobs.job_type') }}</dt>
                            <dd class="font-semibold text-slate-900">{{ __('jobs.'.($job->job_type ?? 'on_site')) }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">{{ __('jobs.employment_type') }}</dt>
                            <dd class="font-semibold text-slate-900">{{ __('jobs.'.($job->employment_type ?? 'full_time')) }}</dd>
                        </div>
                    </dl>

                    <a
                        class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-200"
                        href="{{ $job->application_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Apply Now
                    </a>
                </div>
            </div>
        </aside>
    </div>

    {{-- Floating Apply CTA (mobile) --}}
    <div class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/85 backdrop-blur supports-[backdrop-filter]:bg-white/70 p-3 shadow-[0_-10px_30px_rgba(15,23,42,0.08)] md:hidden">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-1">
            <div class="min-w-0">
                <div class="truncate text-sm font-semibold text-slate-900">{{ $job->company_name }}</div>
                <div class="truncate text-xs text-slate-600">{{ $job->title }}</div>
            </div>
            <a
                class="inline-flex shrink-0 items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-200"
                href="{{ $job->application_url }}"
                target="_blank"
                rel="noopener noreferrer"
            >
                Apply Now
            </a>
        </div>
    </div>

    @php
        $jobSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'JobPosting',
            'title' => $job->title,
            'description' => (string) \Illuminate\Support\Str::of($job->description)->stripTags()->squish(),
            'datePosted' => optional($job->created_at)->toDateString(),
            'employmentType' => strtoupper($job->employment_type === 'contract' ? 'CONTRACTOR' : 'FULL_TIME'),
            'hiringOrganization' => [
                '@type' => 'Organization',
                'name' => $job->company_name,
            ],
            'applicantLocationRequirements' => [
                '@type' => 'Country',
                'name' => 'Saudi Arabia, United Arab Emirates',
            ],
            'jobLocationType' => $job->job_type === 'remote' ? 'TELECOMMUTE' : null,
            'url' => route('jobs.show', $job),
        ];

        if ($job->location) {
            $jobSchema['jobLocation'] = [
                '@type' => 'Place',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => $job->location,
                ],
            ];
        }

        if ($job->salary_min || $job->salary_max) {
            $jobSchema['baseSalary'] = [
                '@type' => 'MonetaryAmount',
                'currency' => 'SAR',
                'value' => [
                    '@type' => 'QuantitativeValue',
                    'minValue' => $job->salary_min ?: 0,
                    'maxValue' => $job->salary_max ?: null,
                    'unitText' => 'MONTH',
                ],
            ];
        }

        $jobSchema = array_filter($jobSchema, fn ($value) => ! is_null($value));
    @endphp
    <script type="application/ld+json">{!! json_encode($jobSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

