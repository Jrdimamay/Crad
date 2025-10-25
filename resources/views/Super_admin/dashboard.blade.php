<x-super_admin-layout>
    <div class="container mx-auto px-6 py-6">
        <h1 class="text-3xl font-bold mb-6">Dashboard</h1>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
    <!-- Total Users -->
    <div class="p-6 bg-indigo-400 rounded-2xl shadow-md">
        <p class="text-white text-sm flex items-center gap-2">
            <!-- User Icon (tao lang) -->
           <svg xmlns="http://www.w3.org/2000/svg"  
     class="w-6 h-6 text-white" 
     fill="none" viewBox="0 0 24 24" stroke="currentColor">
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
        d="M5.121 17.804A9 9 0 0112 15a9 9 0 016.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
</svg>

            Total Users
        </p>
        <h2 class="text-3xl font-bold text-white">{{ $totalUsers }}</h2>
    </div>

    <!-- Published Research -->
    <div class="p-6 bg-blue-400 rounded-2xl shadow-md">
        <p class="text-white text-sm flex items-center gap-2">
            <!-- Book Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20l9-5-9-5-9 5 9 5zm0-10V4l9 5-9 5z" />
            </svg>
            Published Research
        </p>
        <h2 class="text-3xl font-bold text-white">{{ $totalPublishedResearch }}</h2>
    </div>

    <!-- Appointments -->
    <div class="p-6 bg-green-400 rounded-2xl shadow-md">
        <p class="text-white text-sm flex items-center gap-2">
            <!-- Calendar Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            Appointments
        </p>
        <h2 class="text-3xl font-bold text-white">{{ $totalAppointment }}</h2>
    </div>

    <!-- Payments -->
    <div class="p-6 bg-yellow-400 rounded-2xl shadow-md">
        <p class="text-white text-sm flex items-center gap-2">
            <!-- Credit Card Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 7h20M2 11h20M2 15h11" />
            </svg>
            Payments
        </p>
        <h2 class="text-3xl font-bold text-white">{{ $totalPayments }}</h2>
    </div>
</div>

        
        <!-- Charts + Users by Role -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
            <!-- Payment Chart -->
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-md">
                <h3 class="text-lg font-semibold mb-4">Payment Status</h3>
                <div class="h-72">
                    <canvas id="paymentChart"></canvas>
                </div>
            </div>

            <!-- Doughnut Chart -->
            <div class="bg-white p-6 rounded-2xl shadow-md">
                <h3 class="text-lg font-semibold mb-4">Users by Role</h3>
                <div class="h-72 w-full">
                    <canvas id="usersPieChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Published Research + Announcements -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Research Chart -->
            <div class="bg-white p-6 rounded-2xl shadow-md">
                <h3 class="text-lg font-semibold mb-4">Published Research</h3>
                <div class="h-72">
                    <canvas id="researchChart"></canvas>
                </div>
            </div>

            <!-- Announcements -->
          
    </div>
  <div class="bg-white p-6 rounded-2xl shadow-md">
                <h3 class="text-lg font-semibold mb-4">Latest Announcements</h3>
                <ul class="max-h-72 overflow-y-auto pr-2">
                    @forelse($announcements as $announcement)
                        <li class="border-b py-3">
                            <p class="font-semibold text-sm">{{ $announcement->title }}</p>
                            <p class="text-gray-600 text-xs">{{ $announcement->content }}</p>
                            <p class="text-xs text-gray-400">Posted: {{ $announcement->created_at->format('M d, Y') }}</p>
                            <img src="{{ asset('storage/' . $announcement->image) }}" 
             alt="{{ $announcement->title }}" 
             class="mt-2 w-full h-40 object-cover rounded-lg">  
                        </li>
                    @empty
                        <li class="text-gray-500 text-sm">No announcements available.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const months = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
        const totalUsersCount = {{ $totalUsers }};

        // Common line chart options
        const smallChartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { top: 2, bottom: 0, left: 0, right: 0 } },
            scales: {
                y: { beginAtZero: true, ticks: { padding: 4, font: { size: 11 } } },
                x: { ticks: { padding: 4, font: { size: 11 } } }
            },
            elements: {
                line: { tension: 0.3 },
                point: { radius: 3 }
            },
            plugins: {
                legend: { labels: { font: { size: 12 } } }
            }
        };

        // Payment Line Chart
        new Chart(document.getElementById('paymentChart'), {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    { label: 'Pending', data: @json($pendingData), borderColor: 'orange', fill: false },
                    { label: 'Verified', data: @json($verifiedData), borderColor: 'green', fill: false },
                    { label: 'Rejected', data: @json($rejectedData), borderColor: 'red', fill: false }
                ]
            },
            options: smallChartOptions
        });

        // Published Research Line Chart
        new Chart(document.getElementById('researchChart'), {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    { label: 'Published Research', data: @json($researchData), borderColor: 'blue', fill: false }
                ]
            },
            options: smallChartOptions
        });

        // Users Doughnut Chart
        new Chart(document.getElementById('usersPieChart'), {
            type: 'doughnut',
            data: {
                labels: [
                    'Senior High','College','Teacher','Staff',
                    'Admin','Super Admin','Dept Head','Coordinator'
                ],
                datasets: [{
                    data: [
                        {{ $totalSeniorHigh }}, {{ $totalCollege }}, {{ $totalTeacher }},
                        {{ $totalStaff }}, {{ $totalAdmin }}, {{ $totalSuperAdmin }},
                        {{ $totalDeptHead }}, {{ $totalCoordinator }}
                    ],
                    backgroundColor: [
                        '#F87171','#60A5FA','#34D399','#FBBF24',
                        '#A78BFA','#F472B6','#FCD34D','#22D3EE'
                    ],
                    cutout: '55%'
                }]
            },
            options: { 
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'right' } }
            },
            plugins: [{
                id: 'centerText',
                beforeDraw(chart) {
                    const { ctx } = chart;
                    const { top, bottom, left, right } = chart.chartArea;
                    const xCenter = (left + right) / 2;
                    const yCenter = (top + bottom) / 2;

                    ctx.save();
                    ctx.font = 'bold 22px sans-serif';
                    ctx.fillStyle = '#111';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(totalUsersCount, xCenter, yCenter);
                    ctx.restore();
                }
            }]
        });
    </script>
</x-super_admin-layout>
