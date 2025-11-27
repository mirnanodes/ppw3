<?php

namespace App\Http\Controllers;

use App\Imports\JobsImport;
use App\Models\JobVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class JobController extends Controller
{
    public function index(): View
    {
        $jobs = JobVacancy::latest()->paginate(10);

        return view('jobs.index', compact('jobs'));
    }

    public function show(JobVacancy $job): View
    {
        return view('jobs.show', compact('job'));
    }

    public function create(): View
    {
        return view('jobs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'salary' => 'nullable|integer',
            'job_type' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            Storage::disk('public')->makeDirectory('logos');
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        JobVacancy::create($data);

        return redirect()->route('jobs.index')->with('status', 'Job created successfully.');
    }

    public function edit(JobVacancy $job): View
    {
        return view('jobs.edit', compact('job'));
    }

    public function update(Request $request, JobVacancy $job): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'salary' => 'nullable|integer',
            'job_type' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            Storage::disk('public')->makeDirectory('logos');
            if ($job->logo && Storage::disk('public')->exists($job->logo)) {
                Storage::disk('public')->delete($job->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $job->update($data);

        return redirect()->route('jobs.index')->with('status', 'Job updated successfully.');
    }

    public function destroy(JobVacancy $job): RedirectResponse
    {
        if ($job->logo && Storage::disk('public')->exists($job->logo)) {
            Storage::disk('public')->delete($job->logo);
        }

        $job->delete();

        return redirect()->route('jobs.index')->with('status', 'Job deleted successfully.');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        Excel::import(new JobsImport, $request->file('file'));

        return redirect()->route('jobs.index')->with('status', 'Jobs imported successfully.');
    }
}
