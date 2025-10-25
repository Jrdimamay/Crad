<x-college-layout>
    <div class="container mx-auto mt-8 px-4">
        <h1 class="text-2xl font-bold mb-6 text-black">Announcements</h1>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Announcements List -->
        @forelse($announcements as $announcement)
            <div class="bg-gray-200 shadow rounded-lg p-4 mb-4 text-black">
                <h2 class="text-xl font-semibold">{{ $announcement->title }}</h2>
                <p class="mt-2">{{ $announcement->content }}</p>

                <!-- ✅ Show Image if exists -->
                @if($announcement->image)
                    <div class="my-2">
                        <img src="{{ asset('storage/'.$announcement->image) }}" class="h-40 rounded-lg">
                    </div>
                @endif

                <!-- ✅ Show Attachment if exists -->
                @if($announcement->attachment)
                    <div class="my-2">
                        <a href="{{ asset('storage/'.$announcement->attachment) }}" 
                           target="_blank" 
                           class="text-blue-400 underline">
                           📎 Download Attachment
                        </a>
                    </div>
                @endif

                <p class="text-sm text-gray-400 mt-2">
                    Posted on {{ $announcement->created_at->format('F d, Y') }}
                </p>
            </div>
        @empty
            <p class="text-center text-gray-400">No announcements available.</p>
        @endforelse

        <!-- Pagination -->
        <div class="mt-6 text-center">
            {{ $announcements->links() }}
        </div>
    </div>
</x-college-layout>
