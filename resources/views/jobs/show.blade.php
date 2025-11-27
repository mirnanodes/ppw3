@php use Illuminate\Support\Facades\Storage; @endphp

<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-800">{{ $job->title }}</h1>
                    <p class="text-gray-500 text-sm">{{ $job->company }} • {{ $job->location }}</p>
                </div>
                @if($job->logo)
                    <img src="{{ Storage::url($job->logo) }}" alt="Company Logo" class="h-16 w-16 object-contain rounded">
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-700">
                <div><span class="font-medium text-gray-900">Job Type:</span> {{ $job->job_type ?? 'N/A' }}</div>
                <div><span class="font-medium text-gray-900">Salary:</span> {{ $job->salary ? 'Rp ' . number_format($job->salary, 0, ',', '.') : 'Negotiable' }}</div>
            </div>

            <div class="prose max-w-none">
                <h2 class="text-lg font-semibold text-gray-800 mb-2">Description</h2>
                <p class="text-gray-700 whitespace-pre-line">{{ $job->description }}</p>
            </div>

            @if(auth()->user()->role !== 'admin')
                <div class="border-t border-gray-200 pt-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">Apply for this job</h3>
                    @if(session('status'))
                        <div class="mb-4 rounded-md bg-green-50 p-3 text-sm text-green-800">
                            {{ session('status') }}
                        </div>
                    @endif
                    <form action="{{ route('apply.store', $job) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Upload CV (PDF/DOC)</label>
                            <input type="file" name="cv" accept=".pdf,.doc,.docx" required class="block w-full text-sm text-gray-700 border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500">
                            @error('cv')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Submit Application</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
