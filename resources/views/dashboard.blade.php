<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Parking Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 p-8 font-sans">

    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Parking Dashboard</h1>
        
        <!-- Grid untuk Kartu Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- (Kartu statistik tidak berubah) -->
            <div class="bg-white p-6 rounded-lg shadow-md flex items-center"><div class="bg-blue-100 p-3 rounded-full"><svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V7a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></div><div class="ml-4"><p class="text-sm text-gray-500">Cars/Month</p><p class="text-2xl font-bold text-gray-800">{{ $carsPerMonth }}</p></div></div>
            <div class="bg-white p-6 rounded-lg shadow-md flex items-center"><div class="bg-green-100 p-3 rounded-full"><svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01"></path></svg></div><div class="ml-4"><p class="text-sm text-gray-500">Income/Month</p><p class="text-2xl font-bold text-gray-800">Rp {{ number_format($incomePerMonth, 0, ',', '.') }}</p></div></div>
            <div class="bg-white p-6 rounded-lg shadow-md flex items-center"><div class="bg-yellow-100 p-3 rounded-full"><svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg></div><div class="ml-4"><p class="text-sm text-gray-500">Income/Year</p><p class="text-2xl font-bold text-gray-800">Rp {{ number_format($incomePerYear, 0, ',', '.') }}</p></div></div>
            <div class="bg-white p-6 rounded-lg shadow-md flex items-center"><div class="bg-purple-100 p-3 rounded-full"><svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></div><div class="ml-4"><p class="text-sm text-gray-500">Total Members</p><p class="text-2xl font-bold text-gray-800">{{ $totalMembers }}</p></div></div>
        </div>

        <!-- Layout Utama -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Grafik Laporan -->
                <div class="bg-white p-6 rounded-lg shadow-md"><h2 class="text-xl font-semibold mb-4">Reports</h2><div class="h-80"><canvas id="reportsChart"></canvas></div></div>
                <!-- Tabel Recent Cars -->
                <div class="bg-white p-6 rounded-lg shadow-md"><h2 class="text-xl font-semibold mb-4">Recent Cars</h2><div class="overflow-x-auto"><table class="w-full text-left"><thead><tr class="text-gray-500 font-medium"><th class="py-2 px-4">Tracking no</th><th class="py-2 px-4">Parking Location</th><th class="py-2 px-4">Enter Time</th><th class="py-2 px-4">Out Time</th><th class="py-2 px-4">Status</th></tr></thead><tbody>@forelse ($recentLogs as $log)<tr class="border-t"><td class="py-3 px-4 font-semibold text-gray-700">{{ $log->car->license_plate ?? 'N/A' }}</td><td class="py-3 px-4">{{ $log->parkingSpot->spots_name ?? 'N/A' }}</td><td class="py-3 px-4">{{ \Carbon\Carbon::parse($log->time_in)->format('H:i') }}</td><td class="py-3 px-4">{{ $log->time_out ? \Carbon\Carbon::parse($log->time_out)->format('H:i') : '-' }}</td><td class="py-3 px-4">@if($log->status == 'parked')<span class="bg-blue-100 text-blue-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-full">On Process</span>@else<span class="bg-green-100 text-green-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-full">Completed</span>@endif</td></tr>@empty<tr><td colspan="5" class="text-center py-8 text-gray-500">No parking data available yet.</td></tr>@endforelse</tbody></table></div></div>
            </div>

            <!-- Kolom Kanan -->
            <div class="lg:col-span-1 space-y-8">
                <!-- Grafik Park Performance -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-xl font-semibold mb-4">Park Performance</h2>
                    <div class="h-64">
                        <canvas id="performanceChart"></canvas>
                    </div>
                </div>
                <!-- Bagian Status Parkir Terkini -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-xl font-semibold mb-4">Current Parking Spot Left</h2>
                    <div id="parking-grid" class="grid grid-cols-3 gap-4">
                        @foreach ($spots as $spot)
                            <div id="spot-{{ $spot->id }}" class="border rounded-lg p-4 flex flex-col items-center justify-center transition-colors duration-300 {{ $spot->is_occupied ? 'bg-gray-800 text-white' : 'bg-gray-200 text-gray-600' }}"><svg class="w-12 h-12 mb-2" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 4.293A1 1 0 0118 5v9a1 1 0 01-1 1h-1a1 1 0 110-2h1V6H4v7h1a1 1 0 110 2H3a1 1 0 01-1-1V5a1 1 0 011-1h1.293a1 1 0 01.949.684l1.5 4.5h5.514l1.5-4.5A1 1 0 0115.707 4H17.293zM6 12a2 2 0 100 4 2 2 0 000-4zm8 0a2 2 0 100 4 2 2 0 000-4z"/></svg><span class="font-bold text-lg">{{ $spot->spots_name }}</span></div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // --- Grafik Laporan (Line Chart) ---
            const reportsCtx = document.getElementById('reportsChart').getContext('2d');
            fetch('/api/chart-data')
                .then(response => response.json())
                .then(apiData => {
                    new Chart(reportsCtx, {
                        type: 'line', data: { labels: apiData.labels, datasets: [{ label: 'Cars', data: apiData.data, borderColor: 'rgba(59, 130, 246, 0.8)', backgroundColor: 'rgba(59, 130, 246, 0.1)', borderWidth: 3, tension: 0.4, fill: true, pointBackgroundColor: 'rgba(59, 130, 246, 1)', pointBorderColor: '#fff', pointHoverBackgroundColor: '#fff', pointHoverBorderColor: 'rgba(59, 130, 246, 1)', }] },
                        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false }, tooltip: { backgroundColor: '#111827', titleFont: { size: 14, weight: 'bold' }, bodyFont: { size: 12 }, padding: 12, cornerRadius: 6, displayColors: false, } } }
                    });
                });

            // --- Grafik Performa (Bar Chart) ---
            const performanceCtx = document.getElementById('performanceChart').getContext('2d');
            fetch('/api/performance-data')
                .then(response => response.json())
                .then(apiData => {
                    new Chart(performanceCtx, {
                        type: 'bar',
                        data: {
                            labels: apiData.labels,
                            datasets: [{
                                label: 'Total Cars',
                                data: apiData.data,
                                backgroundColor: [
                                    'rgba(252, 165, 165, 0.5)', 'rgba(134, 239, 172, 0.5)', 'rgba(253, 224, 71, 0.5)',
                                    'rgba(147, 197, 253, 0.5)', 'rgba(196, 181, 253, 0.5)', 'rgba(249, 168, 212, 0.5)'
                                ],
                                borderColor: [
                                    'rgb(252, 165, 165)', 'rgb(134, 239, 172)', 'rgb(253, 224, 71)',
                                    'rgb(147, 197, 253)', 'rgb(196, 181, 253)', 'rgb(249, 168, 212)'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
                            plugins: { legend: { display: false } }
                        }
                    });
                });
        });

        // Script untuk AJAX polling spot parkir (tidak berubah)
        async function fetchParkingStatus() { /* ... kode sama seperti sebelumnya ... */ try { const response = await fetch('/api/parking-status'); const spots = await response.json(); spots.forEach(spot => { const spotElement = document.getElementById(`spot-${spot.id}`); if (spotElement) { spotElement.classList.remove('bg-gray-800', 'text-white', 'bg-gray-200', 'text-gray-600'); if (spot.is_occupied) { spotElement.classList.add('bg-gray-800', 'text-white'); } else { spotElement.classList.add('bg-gray-200', 'text-gray-600'); } } }); } catch (error) { console.error('Gagal mengambil status parkir:', error); } }
        setInterval(fetchParkingStatus, 3000);
    </script>
</body>
</html>