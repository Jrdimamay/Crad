    <x-super_admin-layout>
        <!-- Notification -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <div 
            x-data="userManager()" 
             x-init="init()"
            @keydown.escape.window="openEditModal = false; showCreate = false; openViewModal = false"
            class="container mx-auto mt-8 px-4"
        >
         <div 
    x-show="notification.show"
    x-transition.opacity.duration.300ms
    :class="{
        'bg-green-500 text-white': notification.type === 'success',
        'bg-red-500 text-white': notification.type === 'error',
    }"
    class="fixed top-5 right-5 z-50 px-4 py-2 rounded-lg shadow-lg text-sm font-semibold"
    x-cloak
>
    <span x-text="notification.message"></span>
</div>

            <!-- Page Title -->
            <h1 class="text-3xl font-bold mb-6 text-gray-800">User Management Account Type</h1>

            <!-- Top Actions -->
            <div class="flex flex-col md:flex-row text-black mb-2 gap-3">

                <!-- Left: Search + Filters -->
                <div class="flex flex-wrap gap-3 items-center w-full ">
                    <!-- Search -->
                    <input type="text" placeholder="Search users or year..." x-model="search"
                        class="border rounded-lg px-4 py-2 w-52">

                    <!-- Role Filter -->
                    <select x-model="filters.role" class="border border-blue-500 bg-white rounded-lg">
                        <option class="" value="">User Type</option>
                        <option value="super_admin">Super Admin</option>
                        <option value="admin">Admin</option>
                        <option value="coordinator">Coordinator</option>
                        <option value="teacher">Teacher</option>
                        <option value="staff">Staff</option>
                        <option value="dept_head">Dept Head</option>
                        </select>

                    <!-- Gender Filter -->
                    <select x-model="filters.gender" class="border border-blue-500 bg-white rounded-lg">
                        <option value="">Genders</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                    <!-- Sort Name -->
                    <select x-model="filters.sortName" class="border border-blue-500 bg-white rounded-lg">
                        <option value="">Name</option>
                        <option value="asc">A → Z</option>
                        <option value="desc">Z → A</option>
                    </select>
                </div>

                <!-- Create Button -->
                <button  @click="resetForm(); showCreate = true"
                        class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <circle cx="12" cy="8" r="4" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 20v-2a6 6 0 0112 0v2"/>
                            <line x1="19" y1="11" x2="19" y2="17" stroke-width="2" stroke-linecap="round"/>
                            <line x1="16" y1="14" x2="22" y2="14" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    Create_User
                </button>
            </div>

            <!-- Users Table -->
            <div class="overflow-x-auto bg-white shadow rounded-lg">
                <table class="min-w-full table-auto border-collapse">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            <th class="px-4 py-2 border">ID Number</th>
                            <th class="px-4 py-2 border">Name</th>
                            <th class="px-4 py-2 border">Department</th>
                            <th class="px-4 py-2 border">Email</th>
                            <th class="px-4 py-2 border">Role</th>
                            <th class="px-4 py-2 border text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="user in paginatedUsers" :key="user.id">
                            <tr class="border-t hover:bg-gray-100">
                                <td class="px-4 py-2" x-text="user.num"></td>
                                <td class="px-4 py-2" x-text="user.name + ' ' + user.middle_name + ' ' + user.last_name"></td>
                                <td class="px-4 py-2" x-text="user.year"></td>
                                <td class="px-4 py-2" x-text="user.email"></td>
                                <td class="px-4 py-2" x-text="user.role_formatted"></td>
                                <td class="px-4 py-2 flex justify-center gap-2">
                                    <!-- View -->
                                    <button @click="viewUser(user)" class="px-1 py-1 bg-transparent text-black rounded hover:text-green-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>

                                    <!-- Edit -->
                                    <button 
                                        @click="editUser(user)" 
                                        class="px-1 py-1 bg-transparent text-black rounded hover:text-yellow-600 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a1 1 0 00-1 1v16a1 1 0 001 1h16a1 1 0 001-1v-7"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </button>

                                    <!-- Archive -->
                                    <button @click="archiveUser(user)" class="px-1 py-1 bg-transparent text-red rounded hover:text-red-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M8 7V4a1 1 0 011-1h6a1 1 0 011 1v3"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="paginatedUsers.length === 0">
                            <td colspan="7" class="text-center py-4 text-gray-500">No users found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="flex justify-between items-center mt-4">
                <button @click="prevPage" :disabled="currentPage === 1"
                        class="flex items-center gap-2 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" class="h-6 w-6">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 19l-7-7 7-7" />
                    </svg>
                    Previous
                </button>

                <span class="text-gray-700">Page <span x-text="currentPage"></span> of <span x-text="totalPages"></span></span>

                <button @click="nextPage" :disabled="currentPage === totalPages"
                        class="flex items-center gap-2 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50">
                    <span>Next</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <!-- ================= CREATE MODAL ================= -->
            <div x-show="showCreate" x-cloak class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50" x-transition>
                <div class="bg-white rounded-2xl shadow-lg w-full max-w-lg p-6 relative pt-6 ">
                    <button @click="showCreate = false; resetForm()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">✕</button>
                    <div class="flex items-center gap-2 mb-4 text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <circle cx="12" cy="8" r="4" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 20v-2a6 6 0 0112 0v2"/>
                            <line x1="19" y1="11" x2="19" y2="17" stroke-width="2" stroke-linecap="round"/>
                            <line x1="16" y1="14" x2="22" y2="14" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <h2 class="text-xl font-bold">Add User Type</h2>
                    </div>

                    <form @submit.prevent="createUser" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" x-model="form.last_name" placeholder="Last Name" class="w-full border rounded px-3 py-2">
                            <input type="text" x-model="form.num" placeholder="ID Number" class="w-full border rounded px-3 py-2">
                            <input type="text" x-model="form.name" placeholder="First Name" class="w-full border rounded px-3 py-2">
                            <input type="text" x-model="form.year" placeholder="Department" class="w-full border rounded px-3 py-2">
                            <input type="text" x-model="form.middle_name" placeholder="Middle Name" class="w-full border rounded px-3 py-2">
                            <select x-model="form.gender" class="w-full border rounded px-3 py-2">
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                            <input type="email" x-model="form.email" placeholder="Email" class="col-span-2 w-full border rounded px-3 py-2">
                              <input type="text" x-model="form.contact" placeholder="Contact Number" class="col-span-2 w-full border rounded px-3 py-2">
                            <input type="password" x-model="form.password" placeholder="Password" class="col-span-2 w-full border rounded px-3 py-2">
                            <input type="password" x-model="form.password_confirmation" placeholder="Confirm Password" class="col-span-2 w-full border rounded px-3 py-2">
                            <select x-model="form.role" class="col-span-2 w-full border rounded px-3 py-2">
                                <option value="">Select Role</option>
                                <option value="super_admin">Super Admin</option>
                                <option value="admin">Admin</option>
                                <option value="coordinator">Coordinator</option>
                                <option value="teacher">Teacher</option>
                                <option value="staff">Staff</option>
                                <option value="dept_head">Dept Head</option>
                            </select>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ================= EDIT MODAL ================= -->
            <div x-show="openEditModal" x-cloak class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50" x-transition>
                <div class="bg-white rounded-2xl shadow-lg w-full max-w-lg p-6 relative pt-6">
                    <button @click="openEditModal = false; resetForm()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">✖</button>
                    <h2 class="text-xl font-bold text-yellow-600 mb-4"> <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a1 1 0 00-1 1v16a1 1 0 001 1h16a1 1 0 001-1v-7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg> Edit User</h2>
                    <form @submit.prevent="updateUser" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" x-model="form.last_name" placeholder="Last Name" class="w-full border rounded px-3 py-2">
                            <input type="text" x-model="form.num" placeholder="ID Number" class="w-full border rounded px-3 py-2">
                            <input type="text" x-model="form.name" placeholder="First Name" class="w-full border rounded px-3 py-2">
                            <input type="text" x-model="form.year" placeholder="Department" class="w-full border rounded px-3 py-2">
                            <input type="text" x-model="form.middle_name" placeholder="Middle Name" class="w-full border rounded px-3 py-2">
                            <select x-model="form.gender" class="w-full border rounded px-3 py-2">
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                            <input type="email" x-model="form.email" placeholder="Email" class="col-span-2 w-full border rounded px-3 py-2">
                                                        <input type="text" x-model="form.contact" placeholder="Contact Number" class="col-span-2 w-full border rounded px-3 py-2">
                            <input type="password" x-model="form.password" placeholder="Password (leave blank to keep current)" class="col-span-2 w-full border rounded px-3 py-2">
                            <input type="password" x-model="form.password_confirmation" placeholder="Confirm Password" class="col-span-2 w-full border rounded px-3 py-2">
                            <select x-model="form.role" class="col-span-2 w-full border rounded px-3 py-2">
                                <option value="">Select Role</option>
                                <option value="super_admin">Super Admin</option>
                                <option value="admin">Admin</option>
                                <option value="coordinator">Coordinator</option>
                                <option value="teacher">Teacher</option>
                                <option value="staff">Staff</option>
                                <option value="dept_head">Dept Head</option>
                            </select>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">Update</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ================= VIEW MODAL ================= -->
            <div x-show="openViewModal" 
        x-cloak 
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50" 
        x-transition>
        <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 relative">
            
            <!-- Close button -->
            <button @click="openViewModal = false" 
                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 transition">
                ✖
            </button>

            <!-- Header -->
            <div class="flex items-center gap-2 mb-5">
                <div class="bg-green-100 text-green-600 p-2 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                        class="h-6 w-6" fill="none" 
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" 
                            stroke-linejoin="round" 
                            stroke-width="2" 
                            d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 
                                1.79-4 4 1.79 4 4 4zM6 20v-2c0-2.21 3.58-4 
                                6-4s6 1.79 6 4v2H6z" />
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-green-700">View User Type</h2>
            </div>

            <!-- User Info -->
            <div class="space-y-3">
                <div class="flex">
                    <p class="font-semibold text-gray-700">ID Number:</p>
                    <p class="text-gray-600 ml-3" x-text="form.num"></p>
                </div>
                
                <div class="flex">
                    <p class="font-semibold text-gray-700">Name:</p>
                    <p class="text-gray-600 ml-3" 
                    x-text="form.name + ' ' + form.middle_name + ' ' + form.last_name"></p>
                </div>
                
                <div class="flex">
                    <p class="font-semibold text-gray-700">Gender:</p>
                    <p class="text-gray-600 ml-3" x-text="form.gender"></p>
                </div>
                
                <div class="flex">
                    <p class="font-semibold text-gray-700">Department:</p>
                    <p class="text-gray-600 ml-3" x-text="form.year"></p>
                </div>


                <div class="flex">
                    <p class="font-semibold text-gray-700">Email:</p>
                    <p class="text-gray-600 ml-3" x-text="form.email"></p>
                </div>
                   <div class="flex">
                    <p class="font-semibold text-gray-700">Contact Number:</p>
                    <p class="text-gray-600 ml-3" x-text="form.contact"></p>
                </div>
                <div class="flex">
                    <p class="font-semibold text-gray-700">Role:</p>
                    <p class="text-gray-600 ml-3" x-text="form.role_formatted"></p>
                </div>
            </div>
        </div>
    </div>


        </div>

        <!-- Alpine.js Component -->
   <script>
function userManager() {
    return {
        users: @json($users),
        search: '',
        filters: { role: '', gender: '', year: '', sortName: '' },
        currentPage: 1,
        perPage: 5,
        showCreate: false,
        openEditModal: false,
        openViewModal: false,
        loading: false,
        form: {
            num: '',
            name: '',
            middle_name: '',
            last_name: '',
            email: '',
            gender: '',
            year: '',
            password: '',
            password_confirmation: '',
            role: '',
        },
        notification: { show: false, message: '', type: 'success' },

        // ====== FILTERS & PAGINATION ======
        get filteredUsers() {
            let data = [...this.users];
            const s = this.search.toLowerCase();

            if (s) {
                data = data.filter(u =>
                    ((u.name + ' ' + (u.middle_name || '') + ' ' + (u.last_name || '')).toLowerCase().includes(s) ||
                    u.email.toLowerCase().includes(s) ||
                    u.num.toLowerCase().includes(s) ||
                    (u.year || '').toLowerCase().includes(s) ||
                    u.role.toLowerCase().includes(s))
                );
                 this.currentPage = 1; 
            }

            if (this.filters.role) data = data.filter(u => u.role === this.filters.role);
            if (this.filters.gender) data = data.filter(u => u.gender === this.filters.gender);
            if (this.filters.sortName === 'asc') data.sort((a,b) => a.name.localeCompare(b.name));
            if (this.filters.sortName === 'desc') data.sort((a,b) => b.name.localeCompare(a.name));

            data.forEach(u => u.role_formatted = u.role.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()));

            return data;
        },
        get totalPages() { return Math.ceil(this.filteredUsers.length / this.perPage); },
        get paginatedUsers() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filteredUsers.slice(start, start + this.perPage);
        },

        prevPage() { if (this.currentPage > 1) this.currentPage--; },
        nextPage() { if (this.currentPage < this.totalPages) this.currentPage++; },

        showNotification(msg, type = 'success') {
            this.notification = { show: true, message: msg, type };
            setTimeout(() => this.notification.show = false, 3000);
        },
        resetForm() {
            this.form = {
                 id: null,
                num: '', name: '', middle_name: '', last_name: '',
                gender: '', year: '', email: '',
                password: '', password_confirmation: '', role: ''
            };
        },

        // ====== CREATE USER ======
        async createUser() {
            this.loading = true;

            if (!this.form.name || !this.form.last_name || !this.form.email || !this.form.password || !this.form.password_confirmation) {
                this.showNotification('⚠️ Please fill in all required fields', 'error');
                this.loading = false;
                return;
            }
            if (!this.form.role) {
                this.showNotification('⚠️ Please select a role', 'error');
                this.loading = false;
                return;
            }
            if (this.form.password !== this.form.password_confirmation) {
                this.showNotification('⚠️ Passwords do not match', 'error');
                this.loading = false;
                return;
            }
            if (this.users.some(u => u.email === this.form.email)) {
                this.showNotification('❌ Email already exists', 'error');
                this.loading = false;
                return;
            }
            if (this.users.some(u => u.num === this.form.num)) {
                this.showNotification('❌ ID Number already exists', 'error');
                this.loading = false;
                return;
            }

            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const res = await fetch('/super_admin/role', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify(this.form)
                });

                if (!res.ok) {
                    const text = await res.text();
                    console.error('❌ Server error:', text);
                    this.showNotification('❌ Server error. Check console.', 'error');
                    return;
                }

                const data = await res.json();

if (data.success) {
    this.users.push(data.user);
    this.showCreate = false;
    this.resetForm();
    this.showNotification('✅ ' + data.message, 'success');
} else {
    this.showNotification('❌ Failed to create user.', 'error');
}


            } catch (error) {
                console.error('❌ Error:', error);
                this.showNotification('❌ Error: ' + error.message, 'error');
            } finally {
                this.loading = false;
            }
        },

        // ====== EDIT USER ======
        editUser(user) {
            this.form = { ...user };
            this.openEditModal = true;
        },

        // ====== VIEW USER ======
        viewUser(user) {
            this.form = { ...user };
            this.openViewModal = true;
        },

        // ====== UPDATE USER ======
        async updateUser() {
            this.loading = true;
            try {
                if (this.users.some(u => u.email === this.form.email && u.id !== this.form.id)) {
                    this.showNotification('❌ Email already exists', 'error');
                    this.loading = false;
                    return;
                }
                if (this.users.some(u => u.num === this.form.num && u.id !== this.form.id)) {
                    this.showNotification('❌ ID Number already exists', 'error');
                    this.loading = false;
                    return;
                }

                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const res = await fetch(`/super_admin/role/${this.form.id}`, {
                    method: 'PUT',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify(this.form)
                });

                if (!res.ok) {
                    const text = await res.text();
                    console.error('❌ Server error:', text);
                    this.showNotification('❌ Server error. Check console.', 'error');
                    return;
                }

                const data = await res.json();
                const idx = this.users.findIndex(u => u.id === data.user.id);
                if (idx !== -1) this.users.splice(idx, 1, data.user);
                this.openEditModal = false;
                this.showNotification('✅ User updated successfully!', 'success');

            } catch (error) {
                console.error('❌ Error:', error);
                this.showNotification('❌ Error: ' + error.message, 'error');
            } finally {
                this.loading = false;
            }
        },

        // ====== ARCHIVE USER ======
        async archiveUser(user) {
            if (!confirm('Archive this user?')) return;
            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const res = await fetch(`/super_admin/role/${user.id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': token }
                });

                if (!res.ok) {
                    this.showNotification('❌ Failed to archive user', 'error');
                    return;
                }

                this.users = this.users.filter(u => u.id !== user.id);
                this.showNotification('✅ User archived successfully!', 'success');
            } catch (error) {
                this.showNotification('❌ Error: ' + error.message, 'error');
            }
        }
    };
}
</script>

    </x-super_admin-layout>
