    <x-admin-layout>
        <div x-data="defenseManager()" 
            @keydown.escape.window="showCreate = false; openViewModal = false; openEditModal = false"
            class="container mx-auto mt-8 px-4">

            <!-- Page Title -->
            <h1 class="text-3xl font-bold mb-6 text-gray-800">College Research Defense Appointment Records</h1>

            <!-- Top Actions -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <!-- Search -->
                <input type="text" placeholder="Search appointments..." x-model="search"
                    class="border rounded-lg px-4 py-2 w-full md:w-1/3">

                <!-- Create Button -->
            </div>

            <!-- Notification -->
            <div x-show="notification.show" x-text="notification.message"
                x-transition
                class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg"
                x-cloak></div>

            <!-- Appointments Table -->
            <div class="overflow-x-auto bg-white shadow rounded-lg">
                <table class="min-w-full table-auto border-collapse">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-2 border">Group #</th>
                            <th class="px-4 py-2 border">Research Title</th>
                            <th class="px-4 py-2 border">Program</th>
                            <th class="px-4 py-2 border">Year</th>
                            <th class="px-4 py-2 border">Date</th>
                            <th class="px-4 py-2 border">Status</th>
                            <th class="px-4 py-2 border text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="defense in paginatedAppointments" :key="defense.id">
                            <tr class="border-t">
                                <td class="px-4 py-2" x-text="defense.group_number ?? '-'"></td>
                                <td class="px-4 py-2" x-text="defense.research_title"></td>
                                <td class="px-4 py-2" x-text="defense.program"></td>
                                <td class="px-4 py-2" x-text="defense.year"></td>
                                <td class="px-4 py-2" x-text="formatDate(defense.defense_date)"></td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-1 rounded text-white" 
                                        :class="defense.status==='Pending'?'bg-yellow-200 text-yellow-700':defense.status==='Approved'?'bg-green-400 text-white':'bg-gray-400 text-gray-500'"
                                        x-text="defense.status"></span>
                                </td>
                                <td class="px-4 py-2 flex justify-center gap-2">
    <!-- View button always available -->
    <button @click="viewDefense(defense)"
            class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">View</button>

    <!-- Show Edit & Archive only if NOT Approved -->
    <template x-if="defense.status !== 'Approved'">
        <div class="flex gap-2">
            <button @click="editDefense(defense)"
                    class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</button>
            <button @click="archiveDefense(defense)"
                    class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700">Archive</button>
        </div>
    </template>
</td>
                            </tr>
                        </template>
                        <tr x-show="paginatedAppointments.length===0">
                            <td colspan="7" class="text-center py-4 text-gray-500">No defense appointments found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="flex justify-between items-center mt-4">
                <button @click="prevPage" :disabled="currentPage===1"
                    class="flex items-center gap-2 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50">
                    Previous
                </button>
                <span class="text-gray-700">Page <span x-text="currentPage"></span> of <span x-text="totalPages"></span></span>
                <button @click="nextPage" :disabled="currentPage===totalPages"
                    class="flex items-center gap-2 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg disabled:opacity-50">
                    Next
                </button>
            </div>

            <!-- ================= VIEW MODAL ================= -->
            <div x-show="openViewModal" x-cloak class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50" x-transition>
                <div class="bg-white rounded-2xl shadow-lg max-w-4xl p-6 relative pt-6 overflow-y-auto max-h-[100vh]">
                    <button @click="openViewModal=false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">✖</button>
                    <h2 class="text-xl font-bold text-green-600 mb-4">View Appointment</h2>
                    <div class="text-gray-700 space-y-2">
                        <div class="grid grid-cols-1 gap-2 p-r-4">
                            <p><strong>Group #:</strong> <span x-text="form.group_number ?? '-'"></span></p>
                            <p><strong>Research Title:</strong> <span x-text="form.research_title"></span></p>
                            <p><strong>Program:</strong> <span x-text="form.program"></span></p>
                            <p><strong>Year:</strong> <span x-text="form.year"></span></p>
                            <p><strong>Phase:</strong> <span x-text="form.phase"></span></p>
                            <p><strong>Date:</strong> <span x-text="formatDate(form.defense_date)"></span></p>
                            <p><strong>Status:</strong> <span x-text="form.status"></span></p>
                            <p><strong>Coordinator:</strong> <span x-text="form.coordinator ?? '-'"></span></p>
                        </div>

                        <!-- Members Table Style -->
                        <div class="mt-4">
                            <h3 class="font-bold mb-2">Members</h3>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 border rounded p-2 bg-gray-300">
                                <template x-for="i in 5">
                                    <div class="flex justify-left pb-2 border-b last:border-b-0 pb-1">
                                        <span class="font-semibold">Member<span x-text="i"></span>:</span>
                                        <span x-text="form['member'+i] ?? '-'"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <!-- ================= EDIT MODAL ================= -->
    <div x-show="openEditModal" x-cloak
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50" x-transition>
        <div class="bg-white rounded-2xl shadow-lg max-w-4xl p-6 relative pt-6 overflow-y-auto max-h-[100vh]">
            <button @click="openEditModal=false"
                    class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">✖</button>
            <h2 class="text-xl font-bold text-yellow-600 mb-4">Edit Appointment</h2>
            <form @submit.prevent="updateAppointment" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <input type="text" x-model="form.group_number" placeholder="Group #" class="w-full border rounded px-3 py-2">
                    <input type="text" x-model="form.research_title" placeholder="Research Title" class="w-full border rounded px-3 py-2">
                    <input type="text" x-model="form.program" placeholder="Program" class="w-full border rounded px-3 py-2">
                    <select x-model="form.year" class="w-full border rounded px-3 py-2" readonly>
                        <option value="College">College</option>
                      
                    </select>
                    <select x-model="form.phase" class="w-full border rounded px-3 py-2">
                        <option value="">Select Phase</option>
                        <option value="Oral defense">Oral defense</option>
                        <option value="Final Defense">Final Defense</option>
                        <option value="Redefense">Redefense</option>
                    </select>
                    <input type="datetime-local" x-model="form.defense_date" class="w-full border rounded px-3 py-2">
                    <input type="text" x-model="form.coordinator" placeholder="Coordinator" class="w-full border rounded px-3 py-2">
                    <template x-for="i in 5">
                        <input type="text" :placeholder="'Member '+i" x-model="form['member'+i]" class="w-full border rounded px-3 py-2">
                    </template>
                    <select x-model="form.status" class="w-full border rounded px-3 py-2">
                        <option value="Pending">Pending</option>
                        <option value="Approved">Approved</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" @click="openEditModal=false" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</button>
                    <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded">Update</button>
                </div>
            </form>
        </div>
    </div>

        </div>

        <!-- ================= Alpine.js Script ================= -->
        <script>
        function defenseManager() {
        return {
            defenses: @json($defenses),
            search: '',
            showCreate: false,
            openViewModal: false,
            openEditModal: false,
            notification: { show:false, message:'' },
            form: {},
            currentPage:1,
            perPage:5,

            get filteredAppointments() {
                 let results = this.defenses;  
                 results = results.filter(d => d.year === 'College');
                 
                if(!this.search) return this.defenses;
                return this.defenses.filter(d =>
                    (d.research_title + ' ' + (d.group_number??'')).toLowerCase().includes(this.search.toLowerCase())
                );
            },
            get totalPages() { return Math.ceil(this.filteredAppointments.length / this.perPage); },
            get paginatedAppointments() {
                const start = (this.currentPage-1)*this.perPage;
                return this.filteredAppointments.slice(start, start+this.perPage);
            },

            resetForm() {
                this.form = {group_number:'',research_title:'',program:'',year:'',phase:'',defense_date:'',coordinator:'',status:'Pending',member1:'',member2:'',member3:'',member4:'',member5:''};
            },


            viewDefense(defense){ this.form = {...defense}; this.openViewModal = true; },
            editDefense(defense){ this.form = {...defense}; this.openEditModal = true; },

            updateAppointment() {
                axios.put(`/admin/collegeappointment/${this.form.id}`, this.form)
                    .then(res => {
                        const index = this.defenses.findIndex(d => d.id === this.form.id);
                        if(index !== -1){
                            this.defenses[index] = res.data.defense;
                        }
                        this.showNotification(res.data.message);
                        this.openEditModal = false;
                    })
                    .catch(err => {
                        console.error(err);
                        this.showNotification('Failed to update appointment.');
                    });
            },

            archiveDefense(defense){
    if(!confirm('Archive this appointment?')) return;
    axios.delete(`/admin/collegeappointment/${defense.id}`)
        .then(res => {
            this.defenses = this.defenses.filter(d=>d.id!==defense.id);
            this.showNotification(res.data.message);
        })
        .catch(err => {
            console.error(err);
            this.showNotification('Failed to archive appointment.');
        }); 
},
            showNotification(msg){
                this.notification.message = msg;
                this.notification.show=true;
                setTimeout(()=>this.notification.show=false,3000);
            },

            nextPage(){ if(this.currentPage<this.totalPages) this.currentPage++; },
            prevPage(){ if(this.currentPage>1) this.currentPage--; },
            formatDate(date){ return new Date(date).toLocaleString(); }
        }
    }
    </script>
    </x-admin-layout> 




    <div x-data="{ open: {{ request()->routeIs('admin.collegeappointment') || request()->routeIs('admin.seniorhighappointment') ? 'true' : 'false' }} }" class="space-y-1">
    <!-- Parent Menu -->
    <button @click="open = !open"
        class="flex items-center justify-between w-full px-4 py-2 text-left hover:bg-blue-700 rounded">
        <span>Appointment</span>
         <svg :class="{'rotate-180': open}" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
    </button>

    <!-- Submenu -->
    <div x-show="open" x-collapse class="ml-4 space-y-1">
        <x-side-nav-link href="{{ route('admin.collegeappointment') }}" 
            :active="request()->routeIs('admin.collegeappointment')">
            College Appointment
        </x-side-nav-link>

        <x-side-nav-link href="{{ route('admin.seniorhighappointment') }}" 
            :active="request()->routeIs('admin.seniorhighappointment')">
            Senior High Appointment
        </x-side-nav-link>
    </div>
</div>