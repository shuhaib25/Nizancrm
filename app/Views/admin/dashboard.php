<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Nizan Makeovers CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-900 text-slate-200 font-lato">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <!-- Sidebar -->
        <?= view('admin/partials/sidebar') ?>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-y-auto">
            <h2 class="text-3xl font-bold font-playfair text-white mb-2">Dashboard Overview</h2>
             <p class="text-slate-500 mb-8">Performance for <?= date('F Y') ?></p>
            
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <!-- Stat Card 1 -->
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-slate-400 text-xs uppercase font-bold">Monthly Sales Count</h3>
                        <div class="p-2 bg-purple-500/20 text-purple-400 rounded-lg">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-white"><?= $monthlyBookings ?></p>
                    <p class="text-xs text-slate-500 mt-2">Confirmed bookings this month</p>
                </div>

                <!-- Stat Card 2 -->
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-slate-400 text-xs uppercase font-bold">Forecast Amount</h3>
                        <div class="p-2 bg-indigo-500/20 text-indigo-400 rounded-lg">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-white">₹ <?= number_format($forecastAmount) ?></p>
                    <p class="text-xs text-slate-500 mt-2">Expected balance (Month)</p>
                </div>

                <!-- Stat Card 3 -->
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-slate-400 text-xs uppercase font-bold">Total Services</h3>
                        <div class="p-2 bg-pink-500/20 text-pink-400 rounded-lg">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-white"><?= $totalServices ?></p>
                    <p class="text-xs text-slate-500 mt-2">Booked this month</p>
                </div>

                <!-- Stat Card 4 (Total Request) -->
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-slate-400 text-xs uppercase font-bold">Pending Actions</h3>
                        <div class="p-2 bg-amber-500/20 text-amber-400 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-white"><?= $pendingBookings ?></p>
                    <p class="text-xs text-slate-500 mt-2">Requires attention</p>
                </div>
            </div>

            <!-- Recent Requests -->
            <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden shadow-lg">
                <div class="p-6 border-b border-slate-700 flex justify-between items-center">
                    <h3 class="font-bold text-white">Recent Requests</h3>
                    <a href="<?= base_url('admin/bookings') ?>" class="text-xs text-indigo-400 hover:text-indigo-300">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-400">
                        <thead class="bg-slate-900/50 uppercase text-xs font-bold text-slate-300">
                            <tr>
                                <th class="px-6 py-3">Customer</th>
                                <th class="px-6 py-3">Date</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Amount</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700">
                            <?php foreach($recentBookings as $booking): ?>
                            <tr class="hover:bg-slate-700/50 group">
                                <td class="px-6 py-4 font-medium text-white"><?= $booking['customer_name'] ?></td>
                                <td class="px-6 py-4"><?= $booking['booking_date'] ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-bold 
                                        <?= $booking['status'] == 'pending' ? 'bg-amber-500/20 text-amber-500' : 'bg-green-500/20 text-green-500' ?>">
                                        <?= ucfirst($booking['status']) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">₹ <?= number_format($booking['total_amount']) ?></td>
                                <td class="px-6 py-4 text-right">
                                    <a href="<?= base_url('admin/bookings/edit/'.$booking['id']) ?>" class="text-slate-500 hover:text-white group-hover:visible">Manage</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($recentBookings)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">No requests found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>
</html>
