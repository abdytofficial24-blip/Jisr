@extends('layouts.app')

@section('title', __('jobs.brand').' Admin · '.__('jobs.add_job').' - '.config('app.name'))
@section('meta_description', 'Jisr admin workspace for premium GCC and global hiring. Publish roles with salary range, job type, and employment details.')

@section('content')
    <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">{{ __('jobs.brand') }}</div>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ __('jobs.admin_heading') }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">{{ __('jobs.admin_subheading') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50">
                Log out
            </button>
        </form>
    </div>

    <div class="grid gap-8 xl:grid-cols-[1.15fr_1fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('jobs.add_job') }}</h2>
            <p class="mt-1 text-sm text-slate-600">{{ __('jobs.form_intro') }}</p>

            <form method="POST" action="{{ route('admin.jobs.store') }}" class="mt-6 space-y-6">
                @csrf
                @php($job = null)
                @include('admin.jobs._form')

                <div class="flex items-center justify-end">
                    <button class="inline-flex items-center rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800">
                        {{ __('jobs.create_job') }}
                    </button>
                </div>
            </form>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('jobs.current_jobs') }}</h2>
            <p class="mt-1 text-sm text-slate-600">{{ __('jobs.current_jobs_help') }}</p>

            <div class="mt-5 space-y-3">
                @foreach ($jobs as $job)
                    <div class="flex flex-col gap-2 rounded-xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <div class="truncate font-medium text-slate-900">{{ $job->title }}</div>
                                <span class="text-slate-400">•</span>
                                <div class="truncate text-sm text-slate-600">{{ $job->company_name }}</div>
                                @if (! $job->is_active)
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">Inactive</span>
                                @endif
                            </div>
                            <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                <span>{{ $job->created_at?->toDayDateTimeString() }}</span>
                                <span>•</span>
                                <span>{{ __('jobs.'.($job->job_type ?? 'on_site')) }}</span>
                                <span>•</span>
                                <span>{{ __('jobs.'.($job->employment_type ?? 'full_time')) }}</span>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <a
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50"
                                href="{{ route('admin.jobs.edit', $job) }}"
                            >
                                {{ __('jobs.edit') }}
                            </a>

                            <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}" data-confirm="{{ __('jobs.delete_confirm') }}" onsubmit="return confirm(this.dataset.confirm)">
                                @csrf
                                @method('DELETE')
                                <button class="inline-flex items-center rounded-lg border border-red-200 bg-white px-3 py-2 text-sm font-medium text-red-700 shadow-sm hover:bg-red-50">
                                    {{ __('jobs.delete') }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $jobs->links() }}
            </div>
        </section>
    </div>
@endsection

