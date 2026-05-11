<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function home()
    {
        $jobs = Job::query()
            ->where('is_active', true)
            ->latest()
            ->take(12)
            ->get();

        return view('jobs.index', [
            'title' => 'Remote Jobs in MENA',
            'jobs' => $jobs,
            'showAllLink' => true,
        ]);
    }

    public function index()
    {
        $jobs = Job::query()
            ->where('is_active', true)
            ->latest()
            ->paginate(12);

        return view('jobs.index', [
            'title' => 'Global Tech Careers',
            'jobs' => $jobs,
            'showAllLink' => false,
        ]);
    }

    public function show(Job $job)
    {
        abort_unless($job->is_active, 404);

        return view('jobs.show', [
            'job' => $job,
        ]);
    }
}
