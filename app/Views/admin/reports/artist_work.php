<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artist Workload Dashboard | Nizan Makeovers CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <!-- Chart.js for visualization if needed, or just tables -->
</head>
<body class="bg-slate-900 text-slate-200 font-lato">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <?= view('admin/partials/sidebar') ?>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <h2 class="text-3xl font-bold font-playfair text-white mb-6">Artist Workload Dashboard</h2>

            <!-- Filters -->
            <form action="" method="GET" class="bg-slate-800 p-6 rounded-xl border border-slate-700 mb-8 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Select Artist</label>
                    <select name="artist_id" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                        <option value="">All Artists</option>
                        <?php foreach($artists as $a): ?>
                            <option value="<?= $a['id'] ?>" <?= $selectedArtist == $a['id'] ? 'selected' : '' ?>><?= $a['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                     <label class="block text-xs uppercase text-slate-400 font-bold mb-1">From Date</label>
                     <input type="date" name="start_date" value="<?= $startDate ?>" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                </div>
                <div>
                     <label class="block text-xs uppercase text-slate-400 font-bold mb-1">To Date</label>
                     <input type="date" name="end_date" value="<?= $endDate ?>" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                </div>
                <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 rounded transition-colors">
                    Filter Reports
                </button>
            </form>

            <?php if($selectedArtist): ?>
                <!-- Artist Stat Card -->
                 <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-indigo-900/40 p-6 rounded-xl border border-indigo-700/50">
                        <h3 class="text-indigo-300 text-sm font-bold uppercase mb-2">Total Assignments</h3>
                        <p class="text-3xl font-bold text-white"><?= count($assignments) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Assignments List -->
            <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden shadow-lg">
                <div class="p-6 border-b border-slate-700">
                    <h3 class="font-bold text-white">Assigned Events</h3>
                </div>
                <table class="w-full text-left text-sm text-slate-400">
                    <thead class="bg-slate-900/50 uppercase text-xs font-bold text-slate-300">
                        <tr>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Artist</th>
                            <th class="px-6 py-3">Role</th>
                            <th class="px-6 py-3">Customer (Booking)</th>
                            <th class="px-6 py-3">Region</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        <?php foreach($assignments as $row): ?>
                        <tr class="hover:bg-slate-700/50">
                            <td class="px-6 py-4 font-bold text-white"><?= $row['event_date'] ?? $row['booking_date'] ?></td>
                            <td class="px-6 py-4">
                                <span class="text-white font-bold"><?= $row['artist_name'] ?></span><br>
                                <span class="text-xs text-slate-500"><?= $row['artist_type'] ?></span>
                            </td>
                             <td class="px-6 py-4 text-amber-500 font-bold"><?= $row['role'] ?: 'N/A' ?></td>
                            <td class="px-6 py-4">
                                <?= $row['customer_name'] ?><br>
                                <a href="<?= base_url('admin/bookings/edit/'.$row['booking_id']) ?>" class="text-xs text-indigo-400">#<?= $row['booking_id'] ?></a>
                            </td>
                            <td class="px-6 py-4"><?= $row['location_region'] ?: 'N/A' ?></td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-xs font-bold 
                                    <?= $row['status'] == 'confirmed' ? 'bg-green-500/20 text-green-400' : 'bg-amber-500/20 text-amber-400' ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                             <td class="px-6 py-4">
                                <a href="<?= base_url('admin/bookings/edit/'.$row['booking_id']) ?>" class="text-slate-400 hover:text-white">View</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($assignments)): ?>
                            <tr><td colspan="7" class="px-6 py-8 text-center text-slate-500">No assignments found for selected period.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>
</body>
</html>
