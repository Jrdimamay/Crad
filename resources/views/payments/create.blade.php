<x-super_admin-layout>
  <div class="max-w-2xl mx-auto p-6 bg-white rounded shadow">
    <h2 class="text-xl font-bold mb-4">Submit Payment (Research Defense)</h2>

    @if(session('success')) <div class="p-2 bg-green-100 mb-3">{{ session('success') }}</div> @endif

    <form action="{{ route('payments.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <label class="block mb-2">Full Name</label>
      <input name="student_name" class="w-full border p-2 mb-3" required>

      <label class="block mb-2">Email</label>
      <input name="student_email" type="email" class="w-full border p-2 mb-3" required>

      <label class="block mb-2">Level</label>
      <select name="level" class="w-full border p-2 mb-3" required>
        <option value="college">College</option>
        <option value="senior_high">Senior High</option>
      </select>

      <label class="block mb-2">Amount</label>
      <input name="amount" type="number" step="0.01" class="w-full border p-2 mb-3" required>

      <label class="block mb-2">Upload Receipt (jpg, png, pdf)</label>
      <input name="receipt" type="file" accept=".jpg,.jpeg,.png,.pdf" class="w-full mb-3" required>

      <button class="bg-blue-600 text-white px-4 py-2 rounded">Submit Payment</button>
    </form>
  </div>
</x-super_admin-layout>
