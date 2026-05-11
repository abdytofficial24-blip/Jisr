@extends('layouts.app')

@section('title', __('jobs.edit_job').' · '.__('jobs.brand').' - '.config('app.name'))
@section('meta_description', 'Edit Jisr job listings with premium structured fields, salary range, and work mode details for GCC and global hiring.')

@section('content')
    <div class="mb-8 flex items-center justify-between gap-4">
        <div>
            <div class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">{{ __('jobs.brand') }}</div>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ __('jobs.edit_job') }}</h1>
            <p class="mt-2 text-sm text-slate-600">Update job details, compensation range, and work format.</p>
        </div>

        <a
            href="{{ route('admin.jobs.index') }}"
            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50"
        >
            {{ __('jobs.back') }}
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
        <form method="POST" action="{{ route('admin.jobs.update', $job) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.jobs._form', ['job' => $job])

            <div class="flex items-center justify-end gap-3">
                <a class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50" href="{{ route('admin.jobs.index') }}">
                    {{ __('jobs.cancel') }}
                </a>
                <button class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                    {{ __('jobs.save_changes') }}
                </button>
            </div>
        </form>
    </div>
@endsection

