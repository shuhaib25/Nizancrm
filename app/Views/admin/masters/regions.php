<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Regions | Nizan Makeovers CRM</title>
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
                <h2 class="text-3xl font-bold font-playfair text-white">Service Regions</h2>
                <button onclick="openModal()" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded font-bold transition-colors">
                    + Add Region
                </button>
            </div>

            <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden shadow-lg max-w-2xl">
                <table class="w-full text-left text-sm text-slate-400">
                    <thead class="bg-slate-900/50 uppercase text-xs font-bold text-slate-300">
                        <tr>
                            <th class="px-6 py-3">Region Name</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        <?php foreach($regions as $region): ?>
                        <tr class="hover:bg-slate-700/50">
                            <td class="px-6 py-4 font-bold text-white"><?= $region['name'] ?></td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-xs font-bold <?= $region['status'] == 'active' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' ?>">
                                    <?= ucfirst($region['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 space-x-2">
                                <button onclick='editRegion(<?= json_encode($region) ?>)' class="text-indigo-400 hover:text-indigo-300">Edit</button>
                                <a href="<?= base_url('admin/regions/delete/'.$region['id']) ?>" onclick="return confirm('Delete?')" class="text-red-400 hover:text-red-300">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Modal -->
            <div id="regionModal" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-50">
                <div class="bg-slate-800 p-8 rounded-xl w-full max-w-sm border border-slate-600 relative">
                    <button onclick="closeModal()" class="absolute top-4 right-4 text-slate-400 hover:text-white">&times;</button>
                    <h3 id="modalTitle" class="text-xl font-bold text-white mb-6">Add Region</h3>
                    
                    <form action="<?= base_url('admin/regions/save') ?>" method="POST" class="space-y-4">
                        <input type="hidden" name="id" id="regionId">
                        <div>
                            <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Region Name</label>
                            <input type="text" name="name" id="regionName" required class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                        </div>
                        <div>
                            <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Status</label>
                            <select name="status" id="regionStatus" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded">Save</button>
                    </form>
                </div>
            </div>

        </main>
    </div>

    <script>
        function openModal() {
            document.getElementById('regionId').value = '';
            document.getElementById('regionName').value = '';
            document.getElementById('modalTitle').innerText = 'Add Region';
            document.getElementById('regionModal').classList.remove('hidden');
        }
        function editRegion(data) {
            document.getElementById('regionId').value = data.id;
            document.getElementById('regionName').value = data.name;
            document.getElementById('regionStatus').value = data.status;
            document.getElementById('modalTitle').innerText = 'Edit Region';
            document.getElementById('regionModal').classList.remove('hidden');
        }
        function closeModal() {
            document.getElementById('regionModal').classList.add('hidden');
        }
    </script>
</body>
</html>
