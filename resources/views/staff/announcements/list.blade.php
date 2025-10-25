@forelse($announcements as $announcement)
    <div class="bg-white shadow rounded-lg p-4 mb-4">
        <h3 class="text-lg font-semibold">{{ $announcement->title }}</h3>
        <p class="text-gray-600">{{ $announcement->content }}</p>
        <p class="text-sm text-gray-400">Posted on {{ $announcement->created_at->format('F d, Y') }}</p>
    </div>
@empty
    <p class="text-gray-600">No announcements available for you.</p>
@endforelse