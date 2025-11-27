<?php

namespace App\Exports;

use App\Models\Application;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ApplicationsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(private readonly ?int $jobId = null)
    {
    }

    public function collection(): Collection
    {
        $query = Application::with(['user', 'job'])->latest();

        if ($this->jobId) {
            $query->where('job_id', $this->jobId);
        }

        return $query->get()->map(function (Application $application) {
            $cvUrl = $application->cv ? Storage::url($application->cv) : '';

            return [
                'applicant_name' => optional($application->user)->name,
                'job_title' => optional($application->job)->title,
                'cv_url' => $cvUrl,
                'status' => $application->status,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Applicant Name',
            'Job Title',
            'CV URL',
            'Status',
        ];
    }
}
