<?php

namespace App\Http\Controllers;

use App\Exports\ApplicationsExport;
use App\Models\Application;
use App\Models\JobVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $jobs = JobVacancy::orderBy('title')->get();

        $applications = Application::with(['user', 'job'])
            ->when($request->filled('job_id'), fn ($query) => $query->where('job_id', $request->integer('job_id')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('applications.index', compact('applications', 'jobs'));
    }

    public function store(Request $request, JobVacancy $job): RedirectResponse
    {
        $data = $request->validate([
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        Storage::disk('public')->makeDirectory('cvs');
        $cvPath = $request->file('cv')->store('cvs', 'public');

        Application::create([
            'user_id' => Auth::id(),
            'job_id' => $job->id,
            'cv' => $cvPath,
            'status' => 'Pending',
        ]);

        return redirect()->route('jobs.show', $job)->with('status', 'Application submitted successfully.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:Pending,Accepted,Rejected',
        ]);

        $application = Application::findOrFail($id);
        $application->update($data);

        return back()->with('status', 'Application status updated.');
    }

    public function export(Request $request)
    {
        $jobId = $request->query('job_id');

        return Excel::download(new ApplicationsExport($jobId ? (int) $jobId : null), 'applications.xlsx');
    }
}
