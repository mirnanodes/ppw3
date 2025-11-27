<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">Edit Job</h1>
                <p class="text-sm text-gray-500">{{ $job->title }}</p>
            </div>
            <a href="{{ route('jobs.index') }}" class="text-sm text-blue-600 hover:text-blue-700">Back to list</a>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <form action="{{ route('jobs.update', $job) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="title" value="{{ old('title', $job->title) }}" required class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    @error('title') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="4" required class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">{{ old('description', $job->description) }}</textarea>
                    @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                        <input type="text" name="location" value="{{ old('location', $job->location) }}" required class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        @error('location') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Company</label>
                        <input type="text" name="company" value="{{ old('company', $job->company) }}" required class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        @error('company') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Salary</label>
                        <input type="number" name="salary" value="{{ old('salary', $job->salary) }}" class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        @error('salary') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Job Type</label>
                        <input type="text" name="job_type" value="{{ old('job_type', $job->job_type) }}" class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        @error('job_type') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
                    <input type="file" name="logo" accept="image/*" class="w-full text-sm text-gray-700 border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500">
                    @error('logo') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    @if($job->logo)
                        <p class="text-sm text-gray-600 mt-2">Current logo: <span class="font-medium">{{ $job->logo }}</span></p>
                    @endif
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Update Job</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
