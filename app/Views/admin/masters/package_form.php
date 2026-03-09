<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Package | Nizan Makeovers CRM</title>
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
                <h2 class="text-3xl font-bold font-playfair text-white"><?= $package['id'] ? 'Edit Package: '.$package['name'] : 'Create New Package' ?></h2>
                <a href="<?= base_url('admin/packages') ?>" class="text-slate-400 hover:text-white">&larr; Back to List</a>
            </div>

            <form action="<?= base_url('admin/packages/save') ?>" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <input type="hidden" name="id" value="<?= $package['id'] ?>">
                
                <!-- Left Col: Basic Info -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 space-y-4">
                        <h3 class="text-xl font-bold text-amber-500 border-b border-slate-700 pb-2">Basic Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Package Name</label>
                                <input type="text" name="name" value="<?=esc($package['name'])?>" required class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                            </div>
                            <div>
                                <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Base Price (Default)</label>
                                <div class="flex items-center">
                                    <span class="mr-2 text-slate-500">₹</span>
                                    <input type="number" name="price" value="<?=esc($package['price'])?>" required class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Advance Amount</label>
                                <div class="flex items-center h-[42px]">
                                    <span class="text-amber-500 font-bold">₹ 3,000 / Day (Default)</span>
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs uppercase text-slate-400 font-bold mb-1">Description</label>
                                <textarea name="description" rows="3" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white"><?=esc($package['description'])?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white px-6 py-3 rounded font-bold text-lg shadow-lg">Save Package</button>
                </div>
                
                <!-- Right Col: Regional Pricing -->
                <div class="lg:col-span-1">
                    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 space-y-4">
                        <h3 class="text-xl font-bold text-amber-500 border-b border-slate-700 pb-2">Regional Pricing Override</h3>
                        <p class="text-xs text-slate-500 mb-4">Leave blank to use Base Price.</p>
                        
                        <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2 custom-scroll">
                            <?php foreach($regions as $region): ?>
                            <div class="flex items-center justify-between">
                                <label class="text-sm font-bold text-white"><?= $region['name'] ?></label>
                                <div class="flex items-center w-32">
                                    <span class="mr-2 text-slate-500 text-xs">₹</span>
                                    <input type="number" name="region_price[<?= $region['id'] ?>]" 
                                           value="<?= isset($prices[$region['id']]) ? $prices[$region['id']] : '' ?>" 
                                           placeholder="<?= $package['price'] ?>"
                                           class="w-full bg-slate-900 border border-slate-600 rounded px-2 py-1 text-white text-sm text-right">
                                </div>
                            </div>
                            <?php endforeach; ?>
                             <?php if(empty($regions)): ?>
                                <p class="text-sm text-red-400">No active regions found.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </form>
        </main>
    </div>
</body>
</html>
