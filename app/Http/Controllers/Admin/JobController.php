<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    private const JOB_TYPES = ['remote', 'hybrid', 'on_site'];

    private const EMPLOYMENT_TYPES = ['full_time', 'contract'];

    public function index()
    {
        $jobs = Job::query()->latest()->paginate(20);

        return view('admin.jobs.index', [
            'jobs' => $jobs,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        Job::create($validated);

        return redirect()
            ->route('admin.jobs.index')
            ->with('status', 'Job created.');
    }

    public function edit(Job $job)
    {
        return view('admin.jobs.edit', [
            'job' => $job,
        ]);
    }

    public function update(Request $request, Job $job)
    {
        $validated = $request->validate($this->rules());

        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        $job->update($validated);

        return redirect()
            ->route('admin.jobs.index')
            ->with('status', 'Job updated.');
    }

    public function destroy(Job $job)
    {
        $job->delete();

        return redirect()
            ->route('admin.jobs.index')
            ->with('status', 'Job deleted.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'application_url' => ['required', 'url', 'max:2048'],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'salary_max' => ['nullable', 'integer', 'min:0', 'gte:salary_min'],
            'job_type' => ['required', 'in:'.implode(',', self::JOB_TYPES)],
            'employment_type' => ['required', 'in:'.implode(',', self::EMPLOYMENT_TYPES)],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
