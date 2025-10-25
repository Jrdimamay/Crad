<x-admin-layout>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div
        x-data="adviserManager()"
        x-init="init()"
        @keydown.escape.window="openEditModal = false; showCreate = false; openViewModal = false"
        class="container mx-auto mt-8 px-4"
    >
        <!-- ✅ Notification -->
        <div
            x-show="notification.show"
            x-transition.opacity.duration.300ms
            :class="{
                'bg-green-500 text-white': notification.type === 'success',
                'bg-red-500 text-white': notification.type === 'error'
            }"
            class="fixed top-5 right-5 z-50 px-4 py-2 rounded-lg shadow-lg text-sm font-semibold"
            x-cloak
        >
            <span x-text="notification.message"></span>
        </div>

        <!-- ✅ Page Title -->
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Adviser Management</h1>

        <!-- ✅ Search + Add Button -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 gap-3">
            <div class="flex flex-wrap gap-3 items-center w-full">
                <input
                    type="text"
                    placeholder="Search adviser name, email, or ID..."
                    x-model="search"
                    class="border rounded-lg px-4 py-2 w-60 focus:outline-none focus:ring focus:ring-blue-300"
                >
            </div>

            <div class="flex-shrink-0">
                <button @click="resetForm(); showCreate = true"
                    class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                    <i class="fa-solid fa-plus"></i>
                    Add Adviser
                </button>
            </div>
        </div>

        <!-- ✅ Advisers Table -->
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="min-w-full table-auto border-collapse">
                <thead class="bg-gray-200 text-gray-700">
                    <tr>
                        <th class="px-4 py-2 border">ID</th>
                        <th class="px-4 py-2 border">Name</th>
                        <th class="px-4 py-2 border">Department</th>
                        <th class="px-4 py-2 border">Email</th>
                        <th class="px-4 py-2 border">Gender</th>
                        <th class="px-4 py-2 border text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="user in paginatedUsers" :key="user.id">
                        <tr class="border-t hover:bg-gray-100 transition">
                            <td class="px-4 py-2" x-text="user.num"></td>
                            <td class="px-4 py-2" x-text="`${user.name} ${user.middle_name || ''} ${user.last_name}`"></td>
                            <td class="px-4 py-2" x-text="user.year"></td>
                            <td class="px-4 py-2" x-text="user.email"></td>
                            <td class="px-4 py-2" x-text="user.gender"></td>
                            <td class="px-4 py-2 flex justify-center gap-2">
                                <button @click="viewUser(user)" class="text-green-700 hover:text-green-900">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                                <button @click="editUser(user)" class="text-yellow-600 hover:text-yellow-800">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button @click="archiveUser(user)" class="text-red-600 hover:text-red-800">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </template>

                    <tr x-show="paginatedUsers.length === 0">
                        <td colspan="6" class="text-center py-4 text-gray-500">No advisers found.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ✅ Pagination -->
        <div class="flex justify-between items-center mt-4">
            <button @click="prevPage" :disabled="currentPage === 1"
                class="flex items-center gap-2 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50">
                <i class="fa-solid fa-chevron-left"></i>
                Previous
            </button>

            <span class="text-gray-700">Page <span x-text="currentPage"></span> of <span x-text="totalPages"></span></span>

            <button @click="nextPage" :disabled="currentPage === totalPages"
                class="flex items-center gap-2 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50">
                Next
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>

        <!-- ✅ CREATE MODAL -->
        <div x-show="showCreate" x-cloak class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50" x-transition>
            <div class="bg-white rounded-2xl shadow-lg w-full max-w-lg p-6 relative pt-6">
                <button @click="showCreate = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">✕</button>
                <h2 class="text-xl font-bold text-blue-600 mb-4">Add Adviser</h2>

                <form @submit.prevent="createUser" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" x-model="form.num" placeholder="ID Number" class="border rounded px-3 py-2">
                        <input type="text" x-model="form.name" placeholder="First Name" class="border rounded px-3 py-2">
                        <input type="text" x-model="form.middle_name" placeholder="Middle Name" class="border rounded px-3 py-2">
                        <input type="text" x-model="form.last_name" placeholder="Last Name" class="border rounded px-3 py-2">
                        <input type="text" x-model="form.year" placeholder="Department" class="border rounded px-3 py-2">
                        <select x-model="form.gender" class="col-span-2 border rounded px-3 py-2">
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                        <input type="email" x-model="form.email" placeholder="Email" class="col-span-2 border rounded px-3 py-2">
                        <input type="password" x-model="form.password" placeholder="Password" class="col-span-2 border rounded px-3 py-2">
                        <input type="password" x-model="form.password_confirmation" placeholder="Confirm Password" class="col-span-2 border rounded px-3 py-2">
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ✅ EDIT MODAL -->
        <div x-show="openEditModal" x-cloak class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50" x-transition>
            <div class="bg-white rounded-2xl shadow-lg w-full max-w-lg p-6 relative pt-6">
                <button @click="openEditModal = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">✕</button>
                <h2 class="text-xl font-bold text-yellow-600 mb-4">Edit Adviser</h2>

                <form @submit.prevent="updateUser" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" x-model="form.num" placeholder="ID Number" class="border rounded px-3 py-2">
                        <input type="text" x-model="form.name" placeholder="First Name" class="border rounded px-3 py-2">
                        <input type="text" x-model="form.middle_name" placeholder="Middle Name" class="border rounded px-3 py-2">
                        <input type="text" x-model="form.last_name" placeholder="Last Name" class="border rounded px-3 py-2">
                        <input type="text" x-model="form.year" placeholder="Department" class="border rounded px-3 py-2">
                        <select x-model="form.gender" class="col-span-2 border rounded px-3 py-2">
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                        <input type="email" x-model="form.email" placeholder="Email" class="col-span-2 border rounded px-3 py-2">
                        <input type="password" x-model="form.password" placeholder="Password (leave blank to keep current)" class="col-span-2 border rounded px-3 py-2">
                        <input type="password" x-model="form.password_confirmation" placeholder="Confirm Password" class="col-span-2 border rounded px-3 py-2">
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">Update</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ✅ VIEW MODAL -->
        <div x-show="openViewModal" x-cloak class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50" x-transition>
            <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 relative">
                <button @click="openViewModal = false" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">✕</button>
                <h2 class="text-xl font-bold text-green-600 mb-4">Adviser Details</h2>
                <div class="space-y-2 text-gray-700">
                    <p><strong>ID:</strong> <span x-text="form.num"></span></p>
                    <p><strong>Name:</strong> <span x-text="`${form.name} ${form.middle_name || ''} ${form.last_name}`"></span></p>
                    <p><strong>Email:</strong> <span x-text="form.email"></span></p>
                    <p><strong>Department:</strong> <span x-text="form.year"></span></p>
                    <p><strong>Gender:</strong> <span x-text="form.gender"></span></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function adviserManager() {
            return {
                users: @json($users ?? []),
                search: '',
                showCreate: false,
                openEditModal: false,
                openViewModal: false,
                currentPage: 1,
                perPage: 8,
                notification: { show: false, message: '', type: 'success' },
                form: { id: null, num: '', name: '', middle_name: '', last_name: '', year: '', email: '', gender: '', password: '', password_confirmation: '' },

                get filteredUsers() {
                    let data = this.users.filter(u => {
                        const term = this.search.toLowerCase();
                        return (
                            (u.name + ' ' + (u.middle_name || '') + ' ' + u.last_name).toLowerCase().includes(term) ||
                            (u.email || '').toLowerCase().includes(term) ||
                            (u.num || '').toLowerCase().includes(term)
                        );
                    });
                    return data;
                },

                get totalPages() {
                    return Math.ceil(this.filteredUsers.length / this.perPage);
                },

                get paginatedUsers() {
                    const start = (this.currentPage - 1) * this.perPage;
                    return this.filteredUsers.slice(start, start + this.perPage);
                },

                prevPage() { if (this.currentPage > 1) this.currentPage--; },
                nextPage() { if (this.currentPage < this.totalPages) this.currentPage++; },

                resetForm() {
                    this.form = { id: null, num: '', name: '', middle_name: '', last_name: '', year: '', email: '', gender: '', password: '', password_confirmation: '' };
                },

                showNotification(msg, type = 'success') {
                    this.notification = { show: true, message: msg, type };
                    setTimeout(() => this.notification.show = false, 3000);
                },

                // CRUD
                createUser() {
                    if (!this.form.name || !this.form.email) {
                        this.showNotification('⚠️ Please fill all required fields', 'error');
                        return;
                    }
                    const id = Date.now();
                    this.users.push({ id, ...this.form });
                    this.showCreate = false;
                    this.showNotification('✅ Adviser added successfully');
                    this.resetForm();
                },

                editUser(u) {
                    this.form = JSON.parse(JSON.stringify(u));
                    this.openEditModal = true;
                },

                updateUser() {
                    const idx = this.users.findIndex(x => x.id === this.form.id);
                    if (idx !== -1) this.users[idx] = JSON.parse(JSON.stringify(this.form));
                    this.openEditModal = false;
                    this.showNotification('✅ Adviser updated successfully');
                },

                viewUser(u) {
                    this.form = JSON.parse(JSON.stringify(u));
                    this.openViewModal = true;
                },

                archiveUser(u) {
                    if (!confirm('Archive this adviser?')) return;
                    this.users = this.users.filter(x => x.id !== u.id);
                    this.showNotification('🗑️ Adviser archived successfully');
                }
            };
        }
    </script>
</x-admin-layout>
