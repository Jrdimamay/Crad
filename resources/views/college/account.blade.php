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
                <div>
                    <label class="font-medium">Section</label>
                    <p>{{ $user->section }}</p>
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
    <div class="mt-10">
    <h2 class="text-xl font-semibold mb-4 text-black">My Payments</h2>

    @if($payments->isEmpty())
        <p class="text-gray-600">No payment records found.</p>
    @else
        <div class="overflow-x-auto bg-gray-100 shadow rounded-lg">
            <table class="min-w-full divide-y divide-gray-200 text-black">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-medium">Reference No</th>
                        <th class="px-4 py-2 text-left text-sm font-medium">Amount</th>
                        <th class="px-4 py-2 text-left text-sm font-medium">Status</th>
                        <th class="px-4 py-2 text-left text-sm font-medium">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($payments as $payment)
                        <tr>
                            <td class="px-4 py-2">{{ $payment->reference_no }}</td>
                            <td class="px-4 py-2">₱{{ number_format($payment->amount, 2) }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 text-xs rounded capitalize
                                    @if($payment->status === 'verified') bg-green-100 text-green-800
                                    @elseif($payment->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($payment->status === 'rejected') bg-red-100 text-red-800
                                    @endif">
                                    {{ $payment->status }}
                                </span>
                            </td>
                            <td class="px-4 py-2">{{ $payment->created_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
</x-college-layout>
