<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Job;
use App\Services\JobSearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class JobController extends Controller
{
    public function __construct(
        private JobSearchService $jobSearchService
    ) {
    }

    public function index(Request $request): View
    {
        $query = $this->jobSearchService->buildQuery($request);

        $jobs = $query->paginate(10);

        $categories = \App\Models\Category::all();

        return view('jobs.index', compact('jobs', 'categories'));
    }

    public function show(Job $job): View
    {
        $job->load(['company', 'categories', 'user']);
        $isFavorited = auth()->check() ? auth()->user()->favorites()->where('job_offer_id', $job->id)->exists() : false;

        return view('jobs.show', compact('job', 'isFavorited'));
    }

    public function apply(Job $job): \Illuminate\Http\RedirectResponse
    {
        return back()->with('message', 'Wysłano aplikację!');
    }
}
