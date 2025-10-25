<x-college-layout>
  <div class="max-w-2xl mx-auto p-6 bg-white rounded shadow mt-8">
    <h2 class="text-2xl font-bold mb-4 text-gray-800">Submit Payment (Research Defense)</h2>

    @if(session('success'))
      <div class="p-3 mb-4 bg-green-100 border border-green-300 text-green-800 rounded">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('college.payments.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf

      <div>
        <label class="block text-sm font-medium mb-1">Student Number</label>
        <input name="num" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Full Name</label>php aritsan ser
        <input name="student_name" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Gender</label>
        <select name="gender" class="w-full border rounded px-3 py-2" required>
          <option value="">Select Gender</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Year</label>
        <input name="year" type="text" placeholder="e.g. 4th Year" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Section</label>
        <input name="section" type="text" placeholder="e.g. BSIT-4A" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input name="student_email" type="email" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Level</label>
        <select name="level" class="w-full border rounded px-3 py-2" required>
          <option value="college">College</option>
          <option value="senior_high">Senior High</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Amount</label>
        <input name="amount" type="number" step="0.01" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Upload Receipt (jpg, png, pdf)</label>
        <input name="receipt" type="file" accept=".jpg,.jpeg,.png,.pdf" class="w-full" required>
      </div>

      <button class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">Submit Payment</button>
    </form>
  </div>
</x-college-layout>
