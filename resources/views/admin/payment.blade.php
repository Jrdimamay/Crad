<x-admin-layout>
  <div 
    x-data="paymentVerification()" 
    x-init="init()"
    class="max-w-5xl mx-auto p-6"
  >
    <h2 class="text-2xl font-bold mb-6">Payment Verification</h2>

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

        <!-- Actions -->
        <div class="flex items-center justify-between px-2 pb-2 mt-2">
          <div class="space-x-2">
            <a :href="'/storage/' + p.receipt_path" target="_blank"
              class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300">View Receipt</a>
            <a :href="'/storage/' + p.receipt_path" download
              class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300">Download</a>
          </div>

          <div class="space-x-2" x-show="p.status.toLowerCase() === 'pending'">
            <form :action="'/super_admin/payment/verify/' + p.id" method="POST" class="inline-block">
              @csrf @method('PUT')
              <button class="bg-green-600 text-white px-3 py-1 rounded">Verify</button>
            </form>
            <form :action="'/super_admin/payment/reject/' + p.id" method="POST" class="inline-block">
              @csrf @method('PUT')
              <button class="bg-red-600 text-white px-3 py-1 rounded">Reject</button>
            </form>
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

        init() {},

        get filteredPayments() {
          return this.payments.filter(p => {
            const matchesSearch =
              p.student_name.toLowerCase().includes(this.search.toLowerCase()) ||
              p.reference_no.toLowerCase().includes(this.search.toLowerCase());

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
</x-admin-layout>
