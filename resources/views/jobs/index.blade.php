<x-app-layout>
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">Job Openings</h1>
                <p class="text-sm text-gray-500">Browse available positions and apply directly.</p>
            </div>
            @if(auth()->user()->role === 'admin')
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('jobs.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Create Job</a>
                    <a href="{{ route('applications.export') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-md shadow hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">Export Applicants</a>
                    <a href="{{ asset('storage/templates/lowongan_template.xlsx') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md shadow hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-400" download>Download Template</a>
                </div>
            @endif
        </div>

        @if(session('status'))
            <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        @if(auth()->user()->role === 'admin')
            <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <form action="{{ route('jobs.import') }}" method="POST" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-4 space-y-3">
                    @csrf
                    <h2 class="text-lg font-medium text-gray-800">Import Jobs (Excel)</h2>
                    <input type="file" name="file" accept=".xlsx,.xls" required class="block w-full text-sm text-gray-700 border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500">
                    @error('file')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="inline-flex justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Upload</button>
                </form>
                <div class="bg-white shadow rounded-lg p-4">
                    <p class="text-sm text-gray-600">Manage applicants from the admin panel to accept or reject submissions and export filtered data.</p>
                    <a href="{{ route('applications.index') }}" class="mt-3 inline-flex items-center px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-black focus:outline-none focus:ring-2 focus:ring-gray-600">View Applicants</a>
                </div>
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Job Type</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Salary</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($jobs as $job)
                            <tr>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $job->title }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $job->company }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $job->location }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $job->job_type ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $job->salary ? 'Rp ' . number_format($job->salary, 0, ',', '.') : 'Negotiable' }}</td>
                                <td class="px-4 py-3 text-sm text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('jobs.show', $job) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">View Details</a>
                                        @if(auth()->user()->role === 'admin')
                                            <a href="{{ route('jobs.edit', $job) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-amber-500 rounded-md hover:bg-amber-600">Edit</a>
                                            <form action="{{ route('jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Delete this job?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-red-600 rounded-md hover:bg-red-700">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">No job vacancies available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 bg-gray-50">
                {{ $jobs->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
