<x-college-layout>
    <div class="container mx-auto mt-8 px-4">
        <h1 class="text-2xl font-bold mb-6 text-black">Edit My Account</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('college.account.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-black">
                <div>
                    <label class="block font-medium">First Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="mt-1 block w-full border-gray-300 rounded" required>
                </div>

                <div>
                    <label class="block font-medium">Middle Name</label>
                    <input type="text" name="middle_name" value="{{ old('middle_name', $user->middle_name) }}"
                           class="mt-1 block w-full border-gray-300 rounded">
                </div>

                <div>
                    <label class="block font-medium">Last Name</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}"
                           class="mt-1 block w-full border-gray-300 rounded" required>
                </div>

                <div>
                    <label class="block font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                           class="mt-1 block w-full border-gray-300 rounded" required>
                </div>

                <div>
                    <label class="block font-medium">Gender</label>
                    <select name="gender" class="mt-1 block w-full border-gray-300 rounded">
                        <option value="">Select</option>
                        <option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium">   Program</label>
                    <input type="text" name="year" value="{{ old('year', $user->year) }}"
                           class="mt-1 block w-full border-gray-300 rounded" required>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                    Update Account
                </button>
                <a href="{{ route('college.account') }}"
                   class="ml-4 px-4 py-2 bg-gray-300 text-black rounded hover:bg-gray-400 transition">
                   Cancel
                </a>
            </div>
        </form>
    </div>
</x-college-layout>
