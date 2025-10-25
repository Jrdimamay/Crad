<x-college-layout>
    <div class="container mx-auto mt-8 px-4">
        <h1 class="text-2xl font-bold mb-6 text-black">My Account</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-gray-100 shadow rounded-lg p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-black">
                <div>
                    <label class="font-medium">Student Number</label>
                    <p>{{ $user->num }}</p>
                </div>
                <div>
                    <label class="font-medium">Full Name</label>
                    <p>{{ $user->full_name }}</p>
                </div>
                <div>
                    <label class="font-medium">Email</label>
                    <p>{{ $user->email }}</p>
                </div>
                <div>
                    <label class="font-medium">Gender</label>
                    <p>{{ ucfirst($user->gender) ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="font-medium">Program</label>
                    <p>{{ $user->year }}</p>
                </div>
                <div>
                    <label class="font-medium">Role</label>
                    <p>{{ $user->role_label }}</p>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('college.account.edit') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                   Edit Account
                </a>
            </div>
        </div>
    </div>
</x-college-layout>
