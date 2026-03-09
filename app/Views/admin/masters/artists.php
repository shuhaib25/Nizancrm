<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Artists | Nizan Makeovers CRM</title>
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
                <h2 class="text-3xl font-bold font-playfair text-white"><?= $title ?? 'Artists / Staff' ?></h2>
                <button onclick="openModal()" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded font-bold transition-colors">
                    + Add <?= $default_role == 'assistant' ? 'Assistant' : 'Artist' ?>
                </button>
            </div>

            <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden shadow-lg">
                <table class="w-full text-left text-sm text-slate-400">
                    <thead class="bg-slate-900/50 uppercase text-xs font-bold text-slate-300">
                        <tr>
                            <th class="px-6 py-3">Name</th>
                            <th class="px-6 py-3">Type</th>
                            <th class="px-6 py-3">Level</th>
                            <th class="px-6 py-3">Role</th>
                            <th class="px-6 py-3">Phone</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        <?php foreach($artists as $artist): ?>
                        <tr class="hover:bg-slate-700/50">
                            <td class="px-6 py-4 font-bold text-white"><?= $artist['name'] ?></td>
                            <td class="px-6 py-4">
                                <span class="text-xs uppercase font-bold <?= $artist['type'] == 'in-house' ? 'text-amber-500' : 'text-slate-500' ?>">
                                    <?= $artist['type'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-[10px] font-black uppercase tracking-widest px-2 py-0.5 rounded <?= $artist['artist_role'] == 'artist' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20' ?>">
                                    <?= $artist['artist_role'] ?: 'Artist' ?>
                                </span>
                            </td>
                            <td class="px-6 py-4"><?= $artist['specialization'] ?></td>
                            <td class="px-6 py-4"><?= $artist['phone'] ?></td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-xs font-bold <?= $artist['status'] == 'active' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' ?>">
                                    <?= ucfirst($artist['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 space-x-2">
                                <button onclick='editArtist(<?= json_encode($artist) ?>)' class="text-indigo-400 hover:text-indigo-300">Edit</button>
                                <a href="<?= base_url('admin/artists/delete/'.$artist['id']) ?>" onclick="return confirm('Delete?')" class="text-red-400 hover:text-red-300">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Modal -->
            <div id="artistModal" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-50">
                <div class="bg-slate-800 p-8 rounded-xl w-full max-w-md border border-slate-600 relative">
                    <button onclick="closeModal()" class="absolute top-4 right-4 text-slate-400 hover:text-white">&times;</button>
                    <h3 id="modalTitle" class="text-xl font-bold text-white mb-2">Add Artist</h3>
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-tight mb-6">Main Artists can be assigned as Leads. Assistants provide support under a Lead.</p>
                    
                    <form action="<?= base_url('admin/artists/save') ?>" method="POST" class="space-y-4">
                        <input type="hidden" name="id" id="artistId">
                        <div>
                            <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Name</label>
                            <input type="text" name="name" id="artistName" required class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Type</label>
                                <select name="type" id="artistType" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                                    <option value="in-house">In-House</option>
                                    <option value="outsource">Outsource</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Region</label>
                                <select name="region_id" id="artistRegion" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                                    <option value="">Any / All</option>
                                    <?php foreach($regions as $region): ?>
                                        <option value="<?= $region['id'] ?>"><?= $region['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Level / Hierarchy</label>
                            <select name="artist_role" id="artistRole" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                                <option value="artist">Main Artist (Can be Lead)</option>
                                <option value="assistant">Assistant (Support Only)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Specialization/Role</label>
                            <input type="text" name="specialization" id="artistSpec" placeholder="e.g. Senior Artist" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                        </div>
                         <div>
                            <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Phone</label>
                            <input type="text" name="phone" id="artistPhone" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                        </div>
                        <div>
                            <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Status</label>
                            <select name="status" id="artistStatus" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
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
            document.getElementById('artistId').value = '';
            document.getElementById('artistName').value = '';
            document.getElementById('artistType').value = 'outsource';
            document.getElementById('artistRole').value = '<?= $default_role ?? 'artist' ?>';
            document.getElementById('artistRegion').value = '';
            document.getElementById('artistSpec').value = '';
            document.getElementById('artistPhone').value = '';
            document.getElementById('modalTitle').innerText = 'Add Artist';
            document.getElementById('artistModal').classList.remove('hidden');
        }
        function editArtist(data) {
            document.getElementById('artistId').value = data.id;
            document.getElementById('artistName').value = data.name;
            document.getElementById('artistType').value = data.type || 'outsource';
            document.getElementById('artistRole').value = data.artist_role || 'artist';
            document.getElementById('artistRegion').value = data.region_id || '';
            document.getElementById('artistSpec').value = data.specialization;
            document.getElementById('artistPhone').value = data.phone;
            document.getElementById('artistStatus').value = data.status;
            document.getElementById('modalTitle').innerText = 'Edit Artist';
            document.getElementById('artistModal').classList.remove('hidden');
        }
        function closeModal() {
            document.getElementById('artistModal').classList.add('hidden');
        }
    </script>
</body>
</html>
