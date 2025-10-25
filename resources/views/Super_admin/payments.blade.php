<x-super_admin-layout>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- ✅ Prevents Alpine flicker on load -->
  <style>
    [x-cloak] { display: none !important; }
  </style>

  <div 
    x-data="paymentVerification()" 
    x-init="init()"
    x-cloak
    class="max-w-5xl mx-auto p-6"
  >
    <!-- ✅ Toast Notifications -->
    <div 
      x-show="notification.show" 
      x-transition 
      x-cloak
      class="fixed top-4 right-4 bg-white border border-gray-300 shadow-lg rounded-lg px-4 py-3 z-50"
    >
      <p class="font-semibold text-gray-700" x-text="notification.message"></p>
    </div>

    <h2 class="text-2xl font-bold mb-6 text-gray-800">Payment Verification</h2>

    <!-- ✅ Controls -->
    <div class="flex flex-col md:flex-row md:items-center md:space-x-3 gap-3 mb-6">
      <!-- Search -->
      <input 
        type="text" 
        x-model="search"
        placeholder="Search by student name or reference no..." 
        class="border rounded px-3 py-2 w-full md:w-1/3 focus:ring focus:ring-blue-200"
      >

      <!-- Payment Status Filter -->
      <select 
        x-model="filterStatus" 
        class="border rounded px-3 py-2 w-full md:w-1/4 text-sm focus:ring focus:ring-blue-200"
      >
        <option value="">All Status</option>
        <option value="verified">Verified</option>
        <option value="pending">Pending</option>
        <option value="rejected">Rejected</option>
      </select>

      <!-- Student Level Filter -->
      <select 
        x-model="filterLevel" 
        class="border rounded px-3 py-2 w-full md:w-1/4 text-sm focus:ring focus:ring-blue-200"
      >
        <option value="">All Students</option>
        <option value="college">College</option>
        <option value="senior_high">Senior High</option>
      </select>
    </div>

    <!-- Pending count -->
    <div class="mb-4">
      <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
        <span x-text="filteredPayments.filter(p => p.status.toLowerCase() === 'pending').length"></span> Pending
      </span>
    </div>

    <!-- ✅ Payment list -->
    <template x-for="p in paginatedPayments" :key="p.id">
      <div class="bg-white border rounded-lg p-4 shadow mb-3">
        <div class="flex items-center justify-between">
          <div class="flex-1">
            <div class="flex items-center mb-2">
              <template x-if="p.status.toLowerCase() === 'pending'">
                <span class="text-yellow-500 mr-2">⏳</span>
              </template>
              <template x-if="p.status.toLowerCase() === 'verified'">
                <span class="text-green-500 mr-2">✔</span>
              </template>
              <template x-if="p.status.toLowerCase() === 'rejected'">
                <span class="text-red-500 mr-2">✘</span>
              </template>

              <h3 class="font-bold text-lg" x-text="p.student_name"></h3>
            </div>

            <p class="text-sm text-gray-600">
              ID: <span x-text="p.reference_no"></span> • 
              <span x-text="capitalize(p.level)"></span> Fee
            </p>
            <p class="text-sm text-gray-500 mt-1">Submitted: <span x-text="formatDate(p.created_at)"></span></p>
          </div>

          <div class="text-right">
            <p class="text-xl font-semibold">₱<span x-text="formatAmount(p.amount)"></span></p>
            <span 
              class="inline-block px-2 py-1 mt-1 text-xs rounded capitalize"
              :class="{
                'bg-yellow-100 text-yellow-800': p.status.toLowerCase() === 'pending',
                'bg-green-100 text-green-800': p.status.toLowerCase() === 'verified',
                'bg-red-100 text-red-800': p.status.toLowerCase() === 'rejected'
              }"
              x-text="p.status"
            ></span>
          </div>
        </div>

        <!-- ✅ Actions -->
        <div class="flex items-center justify-between px-2 pb-2 mt-2">
          <div class="space-x-2">
            <button 
              @click="viewPayment(p)"
              class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700"
            >
              View Details
            </button>
            <a :href="'/storage/' + p.receipt_path" target="_blank"
              class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300">View Receipt</a>
            <a :href="'/storage/' + p.receipt_path" download
              class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300">Download</a>
          </div>

          <div class="space-x-2" x-show="p.status.toLowerCase() === 'pending'">
            <button 
              @click="updateStatus(p.id, 'verify')" 
              class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 disabled:opacity-50"
              :disabled="loadingId === p.id"
            >
              <span x-show="loadingId === p.id">⏳ Verifying...</span>
              <span x-show="loadingId !== p.id">Verify</span>
            </button>

            <button 
              @click="updateStatus(p.id, 'reject')" 
              class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 disabled:opacity-50"
              :disabled="loadingId === p.id"
            >
              <span x-show="loadingId === p.id">⏳ Rejecting...</span>
              <span x-show="loadingId !== p.id">Reject</span>
            </button>
          </div>
        </div>
      </div>
    </template>

    <!-- ✅ Pagination -->
    <div class="flex justify-between items-center mt-6">
      <button 
        class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300"
        :disabled="currentPage === 1"
        @click="prevPage()"
      >
        Previous
      </button>

      <div>
        <template x-for="page in totalPages" :key="page">
          <button 
            class="px-3 py-1 rounded mx-1"
            :class="page === currentPage ? 'bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'"
            @click="goToPage(page)"
            x-text="page"
          ></button>
        </template>
      </div>

      <button 
        class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300"
        :disabled="currentPage === totalPages"
        @click="nextPage()"
      >
        Next
      </button>
    </div>

    <!-- ✅ View Details Modal -->
    <div 
      x-show="selectedPayment" 
      x-transition 
      x-cloak
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
      @click.self="selectedPayment = null"
    >
      <div class="bg-white rounded-lg shadow-lg p-6 w-96">
        <h3 class="text-xl font-bold mb-4 text-gray-800">Payment Details</h3>
        <template x-if="selectedPayment">
          <div class="space-y-2 text-gray-700">
            <p><strong>Reference No:</strong> <span x-text="selectedPayment.reference_no"></span></p>
              <p><strong>Student Number:</strong> <span x-text="selectedPayment.num"></span></p>
            <p><strong>Student:</strong> <span x-text="selectedPayment.student_name"></span></p>
            <p><strong>Email:</strong> <span x-text="selectedPayment.student_email"></span></p>
             <p><strong>Contact Number:</strong> <span x-text="selectedPayment.contact"></span></p>
            <p><strong>Level:</strong> <span x-text="capitalize(selectedPayment.level)"></span></p>
            <p><strong>Amount:</strong> ₱<span x-text="formatAmount(selectedPayment.amount)"></span></p>
            <p><strong>Status:</strong> <span x-text="selectedPayment.status"></span></p>
            <p><strong>Date Submitted:</strong> <span x-text="formatDate(selectedPayment.created_at)"></span></p>
          </div>
        </template>
        <div class="mt-6 text-right">
          <button 
            @click="selectedPayment = null"
            class="bg-gray-300 hover:bg-gray-400 px-3 py-1 rounded"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <script>
    function paymentVerification() {
      return {
        payments: @json($payments),
        search: '',
        filterStatus: '',  
        filterLevel: '',
        perPage: 4,
        currentPage: 1,
        selectedPayment: null,
        notification: { show: false, message: '' },
        loadingId: null, // for spinner/loading

        init() {
          this.selectedPayment = null; // ensures modal stays hidden after refresh
          @if(session('success') || session('info') || session('error'))
            this.showNotification(`{{ session('success') ?? session('info') ?? session('error') }}`);
          @endif
        },

        showNotification(message) {
          this.notification.message = message;
          this.notification.show = true;
          setTimeout(() => this.notification.show = false, 4000);
        },

        viewPayment(payment) {
          this.selectedPayment = payment;
        },

        updateStatus(id, action) {
          this.loadingId = id;
          const url = `/super_admin/payments/${id}/${action}`;
          const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

          fetch(url, {
            method: 'PUT',
            headers: {
              'X-CSRF-TOKEN': token,
              'Accept': 'application/json',
              'Content-Type': 'application/json'
            }
          })
          .then(res => res.json())
          .then(data => {
            const payment = this.payments.find(p => p.id === id);
            if (payment) payment.status = data.status;
            this.showNotification(data.message);
          })
          .catch(() => {
            this.showNotification('⚠️ Something went wrong. Please try again.');
          })
          .finally(() => {
            this.loadingId = null;
          });
        },

        get filteredPayments() {
          const query = this.search.toLowerCase();
          return this.payments.filter(p => {
            const matchesSearch =
              [p.student_name, p.reference_no].some(field => field.toLowerCase().includes(query));
            const matchesLevel = this.filterLevel ? p.level === this.filterLevel : true;
            const matchesStatus = this.filterStatus
              ? p.status.toLowerCase() === this.filterStatus.toLowerCase()
              : true;
            return matchesSearch && matchesLevel && matchesStatus;
          });
        },

        get totalPages() {
          return Math.ceil(this.filteredPayments.length / this.perPage);
        },

        get paginatedPayments() {
          const start = (this.currentPage - 1) * this.perPage;
          return this.filteredPayments.slice(start, start + this.perPage);
        },

        nextPage() {
          if (this.currentPage < this.totalPages) this.currentPage++;
        },

        prevPage() {
          if (this.currentPage > 1) this.currentPage--;
        },

        goToPage(page) {
          this.currentPage = page;
        },

        formatAmount(amount) {
          return parseFloat(amount).toLocaleString('en-PH', { minimumFractionDigits: 2 });
        },

        formatDate(dateStr) {
          return new Date(dateStr).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        },

        capitalize(str) {
          return str.charAt(0).toUpperCase() + str.slice(1).replace('_', ' ');
        }
      }
    }
  </script>
</x-super_admin-layout>
