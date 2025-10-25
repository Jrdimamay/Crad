<x-staff-layout>
    <div x-data="{ openCreate: false, openEditId: null }" class="container mx-auto mt-8 px-4">
        <h1 class="text-2xl font-bold mb-6">Announcements</h1>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Create Announcement Button -->
        <button @click="openCreate = true" class="bg-blue-600 text-white px-4 py-2 rounded-lg mb-4">
            + Create Announcement
        </button>

        <!-- Modal for Create -->
        <div 
            x-show="openCreate" 
            x-cloak 
            x-transition.opacity 
            @click.away="openCreate = false" 
            class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
        >
            <div class="bg-white p-5 rounded-lg w-1/2">
                <h2 class="text-xl font-bold mb-2">Create Announcement</h2>
              <form 
    action="{{ route('staff.announcement.staffstore') }}" 
    method="POST" 
    enctype="multipart/form-data"
    @submit="openCreate = false"
>
                    @csrf
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Title</label>
                        <input type="text" name="title" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Content</label>
                        <textarea name="content" class="w-full border rounded px-3 py-2" rows="4" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Target Role</label>
                        <select name="target_role" class="w-full border rounded px-3 py-2" required>
                            @foreach(['all','super_admin','admin','staff','dept_head','coordinator','senior_high','college','teacher'] as $role)
                                <option value="{{ $role }}">{{ ucfirst(str_replace('_',' ', $role)) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- ✅ Image Upload -->
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Image</label>
                        <input type="file" name="image" class="w-full border rounded px-3 py-2">
                    </div>

                    <!-- ✅ Attachment Upload -->
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Attachment (PDF, DOCX, etc.)</label>
                        <input type="file" name="attachment" class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="flex justify-end">
                        <button type="button" @click="openCreate = false" class="mr-2 px-4 py-2 rounded border">Cancel</button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Announcements List -->
        @foreach($announcements as $announcement)
            <div class="bg-gray-100 shadow rounded-lg p-4 mb-4">
                <h2 class="text-xl font-semibold">{{ $announcement->title }}</h2>
                <p class="text-gray-600">{{ $announcement->content }}</p>

                <!-- ✅ Show Image if exists -->
                @if($announcement->image)
                    <div class="my-2">
                        <img src="{{ asset('storage/'.$announcement->image) }}" class="h-32 rounded">
                    </div>
                @endif

                <!-- ✅ Show Attachment if exists -->
                @if($announcement->attachment)
                    <div class="my-2">
                        <a href="{{ asset('storage/'.$announcement->attachment) }}" 
                           target="_blank" 
                           class="text-blue-600 underline">
                           📎 Download Attachment
                        </a>
                    </div>
                @endif

                <p class="text-sm text-gray-400">Target: {{ ucfirst(str_replace('_', ' ', $announcement->target_role)) }}</p>
                <p class="text-sm text-gray-400">Posted on {{ $announcement->created_at->format('F d, Y') }}</p>

                <div class="mt-2 flex gap-2">
                    <button @click="openEditId = {{ $announcement->id }}" class="text-blue-500">
                        ✏️ Edit
                    </button>

                    <form method="POST" action="{{ route('staff.announcement.staffdestroy', $announcement->id) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500">🗑️ Delete</button>
                    </form>
                </div>                                    

                <!-- Edit Modal -->
                <div 
                    x-show="openEditId === {{ $announcement->id }}" 
                    x-cloak 
                    x-transition.opacity
                    @click.away="openEditId = null"
                    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
                >
                    <div class="bg-white p-6 rounded-lg w-1/2">
                        <h2 class="text-xl font-bold mb-4">Edit Announcement</h2>
                        <form action="{{ route('staff.announcement.staffupdate', $announcement->id) }}" method="POST" enctype="multipart/form-data"  @submit="openCreate = false">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label class="block mb-1 font-medium">Title</label>
                                <input type="text" name="title" value="{{ $announcement->title }}" class="w-full border rounded px-3 py-2" required>
                            </div>
                            <div class="mb-4">
                                <label class="block mb-1 font-medium">Content</label>
                                <textarea name="content" class="w-full border rounded px-3 py-2" rows="4" required>{{ $announcement->content }}</textarea>
                            </div>
                            <div class="mb-4">
                                <label class="block mb-1 font-medium">Target Role</label>
                                <select name="target_role" class="w-full border rounded px-3 py-2" required>
                                    @foreach(['all','super_admin','admin','staff','dept_head','coordinator','senior_high','college','teacher'] as $role)
                                        <option value="{{ $role }}" {{ $announcement->target_role == $role ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_',' ', $role)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- ✅ Image Upload -->
                            <div class="mb-4">
                                <label class="block mb-1 font-medium">Image</label>
                                @if($announcement->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/'.$announcement->image) }}" class="h-20 rounded">
                                    </div>
                                @endif
                                <input type="file" name="image" class="w-full border rounded px-3 py-2">
                            </div>

                            <!-- ✅ Attachment Upload -->
                            <div class="mb-4">
                                <label class="block mb-1 font-medium">Attachment</label>
                                @if($announcement->attachment)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/'.$announcement->attachment) }}" target="_blank" class="text-blue-600 underline">
                                            📎 View Current Attachment
                                        </a>
                                    </div>
                                @endif
                                <input type="file" name="attachment" class="w-full border rounded px-3 py-2">
                            </div>

                            <div class="flex justify-end">
                                <button type="button" @click="openEditId = null" class="mr-2 px-4 py-2 rounded border">Cancel</button>
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        {{ $announcements->links() }}
    </div>

    <script src="//unpkg.com/alpinejs" defer></script>
    <style>[x-cloak]{display:none !important;}</style>
</x-staff-layout>
