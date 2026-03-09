<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Packages | Nizan Makeovers CRM</title>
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
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-3xl font-bold font-playfair text-white">Makeup Packages</h2>
                <a href="<?= base_url('admin/packages/edit/0') ?>" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded font-bold transition-colors">
                    + Add Package
                </a>
            </div>

            <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden shadow-lg">
                <table class="w-full text-left text-sm text-slate-400">
                    <thead class="bg-slate-900/50 uppercase text-xs font-bold text-slate-300">
                        <tr>
                            <th class="px-6 py-3">Package Name</th>
                            <th class="px-6 py-3">Base Price</th>
                            <th class="px-6 py-3">Fixed Advance</th>
                            <th class="px-6 py-3">Description</th>
                            <th class="px-6 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        <?php foreach($packages as $pkg): ?>
                        <tr class="hover:bg-slate-700/50">
                            <td class="px-6 py-4 font-bold text-white"><?= $pkg['name'] ?></td>
                            <td class="px-6 py-4 text-green-400">₹ <?= number_format($pkg['price']) ?></td>
                            <td class="px-6 py-4 text-amber-500">₹ 3,000 / day</td>
                            <td class="px-6 py-4 max-w-xs truncate"><?= $pkg['description'] ?></td>
                            <td class="px-6 py-4">
                                <a href="<?= base_url('admin/packages/edit/'.$pkg['id']) ?>" class="text-indigo-400 hover:text-indigo-300">Edit / Manage Prices</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>
</body>
</html>
