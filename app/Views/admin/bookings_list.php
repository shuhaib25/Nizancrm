<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings | Nizan Makeovers CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-900 text-slate-200 font-lato">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <!-- Sidebar -->
        <?= view('admin/partials/sidebar') ?>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold font-playfair text-white">All Bookings</h2>
                <a href="<?= base_url('admin/bookings/create') ?>" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded font-bold transition-colors shadow-lg">
                    + Add New Booking
                </a>
            </div>

            <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden shadow-lg">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-400">
                        <thead class="bg-slate-900/50 uppercase text-xs font-bold text-slate-300">
                            <tr>
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Customer Code</th>
                                <th class="px-6 py-3">Phone</th>
                                <th class="px-6 py-3">Package ID</th>
                                <th class="px-6 py-3">Booking Date</th>
                                <th class="px-6 py-3">Event Date(s)</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Advance</th>
                                <th class="px-6 py-3">Total</th>
                                <th class="px-6 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700">
                            <?php foreach($bookings as $booking): ?>
                            <tr class="hover:bg-slate-700/50">
                                <td class="px-6 py-4">#<?= $booking['id'] ?></td>
                                <td class="px-6 py-4 font-medium text-white">
                                    <?= $booking['customer_name'] ?><br>
                                    <span class="text-xs text-slate-500"><?= $booking['customer_email'] ?></span>
                                </td>
                                <td class="px-6 py-4"><?= $booking['customer_phone'] ?></td>
                                <td class="px-6 py-4 text-center">
                                    <span class="bg-slate-700 px-2 py-1 rounded text-xs text-white">
                                        <?= $booking['package_name'] ?? 'ID: '.$booking['package_id'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs font-bold text-white"><?= date('d M Y', strtotime($booking['booking_date'])) ?></td>
                                <td class="px-6 py-4 text-xs font-bold text-amber-500 max-w-[150px]"><?= $booking['all_event_dates'] ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-bold 
                                        <?= $booking['status'] == 'pending' ? 'bg-amber-500/20 text-amber-500' : 'bg-green-500/20 text-green-500' ?>">
                                        <?= ucfirst($booking['status']) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-green-400">₹ <?= number_format($booking['advance_amount']) ?></td>
                                <td class="px-6 py-4 font-bold text-white">₹ <?= number_format($booking['total_amount']) ?></td>
                                <td class="px-6 py-4 flex space-x-2">
                                    <?php if($booking['status'] == 'pending'): ?>
                                        <a href="<?= base_url('admin/bookings/status/'.$booking['id'].'/confirmed') ?>" 
                                           class="text-green-500 hover:text-green-400" title="Confirm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </a>
                                        <a href="<?= base_url('admin/bookings/status/'.$booking['id'].'/cancelled') ?>" 
                                           class="text-red-500 hover:text-red-400" title="Cancel">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= base_url('admin/bookings/edit/'.$booking['id']) ?>" 
                                       class="text-amber-500 hover:text-amber-400" title="Edit / Checklist">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>
</html>
