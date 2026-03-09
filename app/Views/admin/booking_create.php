<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Booking | Nizan Makeovers CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
</head>
<body class="bg-slate-900 text-slate-200 font-lato">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <?= view('admin/partials/sidebar') ?>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <div class="max-w-4xl mx-auto">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-3xl font-bold font-playfair text-white">Create New Booking</h2>
                    <a href="<?= base_url('admin/bookings') ?>" class="text-slate-400 hover:text-white">&larr; Back to List</a>
                </div>

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="bg-red-500/20 text-red-200 p-4 rounded-lg mb-6 border border-red-500/50">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/bookings/store') ?>" method="POST" class="bg-slate-800 p-8 rounded-xl border border-slate-700 shadow-xl space-y-6">
                    <?= csrf_field() ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Customer Name -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Customer Name</label>
                            <input type="text" name="customer_name" required value="<?= old('customer_name') ?>"
                                class="w-full bg-slate-900 border border-slate-600 rounded px-4 py-2 text-white outline-none focus:border-amber-500">
                        </div>
                        
                        <!-- Phone -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Phone Number</label>
                            <input type="tel" name="customer_phone" required value="<?= old('customer_phone') ?>"
                                class="w-full bg-slate-900 border border-slate-600 rounded px-4 py-2 text-white outline-none focus:border-amber-500">
                        </div>

                        <!-- Email -->
                        <div class="md:col-span-1 space-y-1">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Email (Optional)</label>
                            <input type="email" name="customer_email" value="<?= old('customer_email') ?>"
                                class="w-full bg-slate-900 border border-slate-600 rounded px-4 py-2 text-white outline-none focus:border-amber-500">
                        </div>

                         <!-- Region Selection -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Select Region</label>
                            <select name="region_id" id="region_id" onchange="fetchPrice()"
                                class="w-full bg-slate-900 border border-slate-600 rounded px-4 py-2 text-white outline-none focus:border-amber-500">
                                <option value="">Default (Base Price)</option>
                                <?php foreach($regions as $r): ?>
                                    <option value="<?= $r['id'] ?>"><?= $r['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Record Date -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Record Date (Booking Date)</label>
                            <input type="date" name="booking_date" value="<?= date('Y-m-d') ?>" required
                                class="w-full bg-slate-900 border border-slate-600 rounded px-4 py-2 text-white outline-none focus:border-amber-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-700">
                        <!-- Package -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Package</label>
                            <select name="package_id" id="package_id" required onchange="fetchPrice()"
                                class="w-full bg-slate-900 border border-slate-600 rounded px-4 py-2 text-white outline-none focus:border-amber-500">
                                <option value="">Select Package...</option>
                                <?php foreach($packages as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= old('package_id') == $p['id'] ? 'selected' : '' ?>><?= $p['name'] ?> (₹<?= number_format($p['price']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Dates -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Booking Dates</label>
                            <input type="text" id="booking_dates" name="booking_dates" required placeholder="Select dates..."
                                class="w-full bg-slate-900 border border-slate-600 rounded px-4 py-2 text-white outline-none focus:border-amber-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-6 border-t border-slate-700">
                        <div class="bg-slate-900/50 p-4 rounded-lg">
                            <p class="text-xs text-slate-500 uppercase font-bold mb-1">Total Amount</p>
                            <p id="display_total" class="text-2xl font-bold text-white">₹ 0</p>
                        </div>
                        <div class="bg-slate-900/50 p-4 rounded-lg">
                            <p class="text-xs text-slate-500 uppercase font-bold mb-1">Advance (Fixed)</p>
                            <p id="display_advance" class="text-2xl font-bold text-amber-500">₹ 0</p>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded shadow-lg transition-transform hover:scale-[1.02]">
                                Create Booking
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        const baseUrl = '<?= base_url() ?>';

        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#booking_dates", {
                mode: "multiple",
                dateFormat: "Y-m-d",
                minDate: "today",
                onChange: function() {
                    fetchPrice();
                }
            });
        });

        function fetchPrice() {
            const packageId = document.getElementById('package_id').value;
            const regionId = document.getElementById('region_id').value;
            const bookingDates = document.getElementById('booking_dates').value;

            if(!packageId) return;

            const formData = new FormData();
            formData.append('package_id', packageId);
            formData.append('region_id', regionId);
            formData.append('booking_dates', bookingDates);
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

            fetch(baseUrl + 'booking/get_price', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if(!data.error) {
                    document.getElementById('display_total').innerText = '₹ ' + data.total_price.toLocaleString('en-IN');
                    document.getElementById('display_advance').innerText = '₹ ' + data.advance_amount.toLocaleString('en-IN');
                }
            });
        }
    </script>
</body>
</html>
