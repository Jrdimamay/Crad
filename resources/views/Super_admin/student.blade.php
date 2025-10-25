<x-super_admin-layout>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div 
        x-data="studentManager({{ $students->toJson() }})"
        x-init="init()"
        class="container mx-auto mt-8 px-4"
    >
        <!-- Page Title -->
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Student Management</h1>

        <!-- Search and Filter -->
        <div class="flex flex-col md:flex-row md:items-center md:space-x-3 mb-4 gap-3">
            <!-- Search -->
            <div class="flex-1">
                <input 
                    type="text" 
                    placeholder="🔍 Search by name or email..." 
                    x-model="search"
                    @input="filterStudents"
                    class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
                >
            </div>

            <!-- Role Filter -->
            <div class="w-full md:w-1/4">
                <select 
                    x-model="filterRole"
                    @change="filterStudents"
                    class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
                >
                    <option value="">🎓 All Students</option>
                    <option value="college">College</option>
                    <option value="senior_high">Senior High</option>
                </select>
            </div>

            <!-- Gender Filter -->
            <div class="w-full md:w-1/4">
                <select 
                    x-model="filterGender"
                    @change="filterStudents"
                    class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
                >
                    <option value="">🚻 All Genders</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="min-w-full table-auto border-collapse">
                <thead class="bg-gray-200 text-gray-700">
                    <tr>
                        <th class="px-4 py-2 border">Student Number</th>
                        <th class="px-4 py-2 border">Name</th>
                        <th class="px-4 py-2 border">Year Level</th>
                        <th class="px-4 py-2 border">Section</th>
                        <th class="px-4 py-2 border text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="student in paginated" :key="student.id">
                        <tr class="border-t hover:bg-gray-100">
                            <td class="px-4 py-2" x-text="student.num"></td>
                            <td class="px-4 py-2" x-text="student.name + ' ' + (student.middle_name ?? '') + ' ' + student.last_name"></td>
                            <td class="px-4 py-2 capitalize" x-text="student.role.replace('_', ' ')"></td>
                             <td class="px-4 py-2" x-text="student.section"></td>
                            <td class="px-4 py-2 text-center flex justify-center gap-3">
                                <button 
                                    @click="viewStudent(student)" 
                                    class="text-blue-600 hover:text-blue-800"
                                >
                                    👁️
                                </button>

                                <button 
                                    @click="deleteStudent(student.id)" 
                                    class="text-red-600 hover:text-red-800"
                                >
                                    🗑️
                                </button>
                            </td>
                        </tr>
                    </template>

                    <tr x-show="paginated.length === 0">
                        <td colspan="7" class="text-center py-4 text-gray-500">No students found.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex justify-between items-center mt-4">
            <button 
                @click="prevPage" 
                :disabled="currentPage === 1"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50"
            >
                ← Prev
            </button>

            <span class="text-gray-700">Page <span x-text="currentPage"></span> of <span x-text="totalPages"></span></span>

            <button 
                @click="nextPage" 
                :disabled="currentPage === totalPages"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50"
            >
                Next →
            </button>
        </div>

        <!-- ✅ View Modal -->
        <div 
            x-show="showViewModal"
            x-cloak
            x-transition
            class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
        >
            <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 relative">
                <button @click="showViewModal = false" 
                        class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 transition">
                    ✖
                </button>

                <h2 class="text-xl font-bold text-blue-700 mb-4">Student Details</h2>

                <div class="space-y-2 text-gray-700">
                    <p><strong>ID Number:</strong> <span x-text="selected.num"></span></p>
                    <p><strong>Name:</strong> <span x-text="selected.name + ' ' + (selected.middle_name ?? '') + ' ' + selected.last_name"></span></p>
                    <p><strong>Gender:</strong> <span x-text="selected.gender"></span></p>
                   <p>
    <strong x-text="selected.role  === 'college' ? 'Program:' : 'Strand:'"></strong>
    <span x-text="selected.year"></span>
</p>
                    <p><strong>Section:</strong> <span x-text="selected.section"></span></p>
                    <p><strong>Email:</strong> <span x-text="selected.email"></span></p>
                     <p><strong>Contact Number:</strong> <span x-text="selected.contact"></span></p>
                    <p><strong>Year Level:</strong> <span x-text="selected.role.replace('_', ' ')"></span></p>
                    <p><strong>Total Amount:</strong> <span x-text="selected.total_paid"></span></p>

                    <!-- ✅ Payment Details Section -->
                    <div class="mt-4 border-t pt-3">
                        <h3 class="font-semibold text-blue-700">Payment Details</h3>

                        <template x-if="selected.payment">
                            <div class="mt-2 space-y-1">
                                <p><strong>Reference No:</strong> <span x-text="selected.payment.reference_no"></span></p>
                                <p><strong>Amount:</strong> ₱<span x-text="selected.payment.amount"></span></p>
                                <p><strong>Status:</strong> 
                                    <span 
                                        x-text="selected.payment.status"
                                        :class="{
                                            'text-green-600 font-semibold': selected.payment.status?.toLowerCase() === 'verified',
                                            'text-yellow-500 font-semibold': selected.payment.status?.toLowerCase() === 'pending',
                                            'text-red-600 font-semibold': selected.payment.status?.toLowerCase() === 'rejected'
                                        }"
                                    ></span>
                                </p>
                                
                            </div>
                        </template>

                        <template x-if="!selected.payment">
                            <p class="text-gray-500 italic mt-1">No payment record found.</p>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ Alpine.js Script -->
    <script>
    function studentManager(initialStudents) {
        return {
            students: initialStudents,
            filtered: [],
            paginated: [],
            currentPage: 1,
            perPage: 6,
            totalPages: 1,
            search: '',
            filterRole: '',
            filterGender: '',
            showViewModal: false,
            selected: {},

            init() {
                this.filtered = this.students;
                this.updatePagination();
            },

            filterStudents() {
                const query = this.search.toLowerCase();
                this.filtered = this.students.filter(s => {
                    const matchesSearch = 
                        s.name.toLowerCase().includes(query) || 
                        (s.email?.toLowerCase().includes(query));
                    const matchesRole = this.filterRole ? s.role === this.filterRole : true;
                    const matchesGender = this.filterGender ? s.gender === this.filterGender : true;
                    return matchesSearch && matchesRole && matchesGender;
                });
                this.currentPage = 1;
                this.updatePagination();
            },

            updatePagination() {
                const start = (this.currentPage - 1) * this.perPage;
                this.totalPages = Math.ceil(this.filtered.length / this.perPage) || 1;
                this.paginated = this.filtered.slice(start, start + this.perPage);
            },

            nextPage() {
                if (this.currentPage < this.totalPages) {
                    this.currentPage++;
                    this.updatePagination();
                }
            },

            prevPage() {
                if (this.currentPage > 1) {
                    this.currentPage--;
                    this.updatePagination();
                }
            },

            viewStudent(student) {
                this.selected = student;
                this.showViewModal = true;
            },

            async deleteStudent(id) {
                if (!confirm("Are you sure you want to delete this student?")) return;
                const response = await fetch(`/super_admin/student/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                    },
                });
                const result = await response.json();
                if (result.success) {
                    this.students = this.students.filter(s => s.id !== id);
                    this.filterStudents();
                    alert("Student deleted successfully!");
                } else {
                    alert(result.error || "Failed to delete student.");
                }
            },
        }
    }
    </script>
</x-super_admin-layout>
