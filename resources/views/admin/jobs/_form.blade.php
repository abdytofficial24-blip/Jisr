@php
    $jobTypes = [
        'remote' => __('jobs.remote'),
        'hybrid' => __('jobs.hybrid'),
        'on_site' => __('jobs.on_site'),
    ];

    $employmentTypes = [
        'full_time' => __('jobs.full_time'),
        'contract' => __('jobs.contract'),
    ];
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700" for="title">{{ __('jobs.job_title') }}</label>
        <input id="title" name="title" value="{{ old('title', $job->title ?? '') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required />
        @error('title') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700" for="company_name">{{ __('jobs.company_name') }}</label>
        <input id="company_name" name="company_name" value="{{ old('company_name', $job->company_name ?? '') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required />
        @error('company_name') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700" for="location">{{ __('jobs.location') }}</label>
        <input id="location" name="location" value="{{ old('location', $job->location ?? '') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Riyadh, Saudi Arabia" />
        @error('location') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700" for="application_url">{{ __('jobs.application_url') }}</label>
        <input id="application_url" name="application_url" type="url" value="{{ old('application_url', $job->application_url ?? '') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required />
        @error('application_url') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700" for="job_type">{{ __('jobs.job_type') }}</label>
        <select id="job_type" name="job_type" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
            @foreach ($jobTypes as $value => $label)
                <option value="{{ $value }}" @selected(old('job_type', $job->job_type ?? 'on_site') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('job_type') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700" for="employment_type">{{ __('jobs.employment_type') }}</label>
        <select id="employment_type" name="employment_type" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
            @foreach ($employmentTypes as $value => $label)
                <option value="{{ $value }}" @selected(old('employment_type', $job->employment_type ?? 'full_time') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('employment_type') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
    </div>

    <div class="md:col-span-2 rounded-xl border border-slate-200 bg-slate-50 p-4">
        <div class="mb-3 text-sm font-semibold text-slate-900">{{ __('jobs.salary_range') }}</div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-slate-700" for="salary_min">{{ __('jobs.salary_min') }}</label>
                <input id="salary_min" name="salary_min" type="number" min="0" step="1" value="{{ old('salary_min', $job->salary_min ?? '') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="18000" />
                @error('salary_min') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700" for="salary_max">{{ __('jobs.salary_max') }}</label>
                <input id="salary_max" name="salary_max" type="number" min="0" step="1" value="{{ old('salary_max', $job->salary_max ?? '') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="32000" />
                @error('salary_max') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700" for="description">{{ __('jobs.description') }}</label>
        <textarea id="description" name="description" rows="8" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>{{ old('description', $job->description ?? '') }}</textarea>
        @error('description') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-slate-900 focus:ring-slate-300" {{ old('is_active', $job->is_active ?? true) ? 'checked' : '' }}>
            {{ __('jobs.active_listing') }}
        </label>
    </div>

    <p class="md:col-span-2 text-xs text-slate-500">{{ __('jobs.arabic_support_note') }}</p>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const minEl = document.getElementById('salary_min');
            const maxEl = document.getElementById('salary_max');

            if (!minEl || !maxEl) {
                return;
            }

            const validateSalaryRange = () => {
                const min = Number(minEl.value || 0);
                const max = Number(maxEl.value || 0);

                if (maxEl.value !== '' && minEl.value !== '' && max < min) {
                    maxEl.setCustomValidity('Maximum salary must be greater than or equal to minimum salary.');
                } else {
                    maxEl.setCustomValidity('');
                }
            };

            minEl.addEventListener('input', validateSalaryRange);
            maxEl.addEventListener('input', validateSalaryRange);
            validateSalaryRange();
        });
    </script>
@endonce
