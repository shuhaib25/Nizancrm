<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Makeover | Nizan Makeovers</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    <style>
        body {
            font-family: 'Lato', sans-serif;
            background-color: #0f172a; /* Slate 900 */
            color: #e2e8f0;
        }
        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }
        .gold-gradient {
            background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .card-glass {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        /* Hide Default Date Input Icon */
        input[type="date"]::-webkit-inner-spin-button,
        input[type="date"]::-webkit-calendar-picker-indicator {
            display: none;
            -webkit-appearance: none;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-[url('https://images.unsplash.com/photo-1487412947132-232984501435?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center">
    <div class="absolute inset-0 bg-black/70"></div>

    <div class="relative w-full max-w-4xl grid md:grid-cols-2 gap-8 p-4">
        
        <!-- Left Side: Hero Text -->
        <div class="hidden md:flex flex-col justify-center space-y-6">
            <h1 class="text-5xl font-bold text-white leading-tight">
                Enhance Your <br/>
                <span class="gold-gradient">Natural Beauty</span>
            </h1>
            <p class="text-slate-300 text-lg">
                Experience the art of makeup with our exclusive packages. <br> 
                Book your session today and shine like a star.
            </p>
            <div class="flex items-center space-x-4 text-amber-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Premium Products</span>
            </div>
            <div class="flex items-center space-x-4 text-amber-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Professional Artists</span>
            </div>
        </div>

        <!-- Right Side: Booking Form -->
        <div class="card-glass rounded-2xl p-8 shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-amber-400 to-amber-600"></div>
            
            <h2 class="text-2xl font-bold mb-6 text-white">Book Appointment</h2>
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="bg-red-500/20 text-red-200 p-3 rounded-lg mb-4 text-sm border border-red-500/50">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('booking/store') ?>" method="POST" class="space-y-4">
                <?= csrf_field() ?>
                
                <!-- Personal Info -->
                <div class="space-y-2">
                    <input type="text" name="customer_name" placeholder="Full Name" required value="<?= old('customer_name') ?>"
                        class="w-full bg-slate-800/50 border border-slate-600 rounded-lg px-4 py-3 outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all placeholder:text-slate-500">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <input type="email" name="customer_email" placeholder="Email (Optional)" value="<?= old('customer_email') ?>"
                        class="w-full bg-slate-800/50 border border-slate-600 rounded-lg px-4 py-3 outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all placeholder:text-slate-500">
                    <input type="tel" name="customer_phone" placeholder="Phone Number" required value="<?= old('customer_phone') ?>"
                        class="w-full bg-slate-800/50 border border-slate-600 rounded-lg px-4 py-3 outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all placeholder:text-slate-500">
                </div>

                <!-- Region Selection -->
                <div class="space-y-2">
                    <label class="text-xs uppercase tracking-wider text-slate-400 font-bold">Select Region (Events Location)</label>
                    <select name="region_id" id="region_id" onchange="fetchPrice()"
                        class="w-full bg-slate-800/50 border border-slate-600 rounded-lg px-4 py-3 outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all">
                        <option value="">Select Region...</option>
                        <?php foreach($regions as $region): ?>
                            <option value="<?= $region['id'] ?>"><?= $region['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Package Selection -->
                <div class="space-y-2 pt-2">
                    <label class="text-xs uppercase tracking-wider text-slate-400 font-bold">Select Package</label>
                    <select name="package_id" id="package_id" required onchange="fetchPrice()"
                        class="w-full bg-slate-800/50 border border-slate-600 rounded-lg px-4 py-3 outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all">
                        <option value="">Choose a package...</option>
                        <?php foreach($packages as $pkg): ?>
                            <option value="<?= $pkg['id'] ?>"><?= $pkg['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Date & Time -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs uppercase tracking-wider text-slate-400 font-bold">Event Dates</label>
                        <!-- Updated Input for Flatpickr -->
                        <input type="text" id="booking_dates" name="booking_dates" required placeholder="Select dates..."
                        class="w-full bg-slate-800/50 border border-slate-600 rounded-lg px-4 py-3 outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all text-slate-300">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs uppercase tracking-wider text-slate-400 font-bold">Time</label>
                        <input type="time" name="booking_time" value="<?= old('booking_time') ?>"
                        class="w-full bg-slate-800/50 border border-slate-600 rounded-lg px-4 py-3 outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all text-slate-300">
                    </div>
                </div>

                <!-- Pricing Breakdown -->
                <div class="bg-slate-900/50 p-4 rounded-xl space-y-2 border border-slate-700 mt-4">
                    <div class="flex justify-between items-center text-slate-400 text-sm">
                        <span>Package Price (x<span id="day_count">1</span> days)</span>
                        <span id="display_price" class="font-mono">₹ 0.00</span>
                    </div>
                    <div class="flex justify-between items-center text-amber-400 font-bold text-lg border-t border-slate-700 pt-2">
                        <span>Advance Payable</span>
                        <span id="display_advance" class="font-mono">₹ 0.00</span>
                    </div>
                     <p class="text-xs text-slate-500 text-right mt-1">* Pay advance to confirm booking</p>
                </div>

                <button type="submit" 
                    class="w-full bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white font-bold py-4 rounded-xl shadow-lg transform transition hover:-translate-y-1">
                    Confirm & Pay Advance
                </button>

            </form>
        </div>
    </div>

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Pass PHP blocked dates to JS
        const blockedDates = <?= json_encode($blockedDates ?? []) ?>;
        
        // Base URL for AJAX
        const baseUrl = '<?= base_url() ?>';

        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#booking_dates", {
                mode: "multiple",
                dateFormat: "Y-m-d",
                minDate: "today",
                disable: blockedDates,
                onChange: function(selectedDates, dateStr, instance) {
                    fetchPrice();
                }
            });
        });

        function fetchPrice() {
            const packageId = document.getElementById('package_id').value;
            const regionId = document.getElementById('region_id').value;
            const bookingDates = document.getElementById('booking_dates').value; // comma separated string

            if(!packageId) return;

            // Form Data
            const formData = new FormData();
            formData.append('package_id', packageId);
            formData.append('region_id', regionId);
            formData.append('booking_dates', bookingDates);
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

            fetch(baseUrl + 'booking/get_price', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.error) {
                    // Handle error (optional)
                } else {
                    document.getElementById('day_count').innerText = data.day_count > 0 ? data.day_count : 0;
                    document.getElementById('display_price').innerText = '₹ ' + data.total_price.toLocaleString('en-IN', {minimumFractionDigits: 2});
                    document.getElementById('display_advance').innerText = '₹ ' + data.advance_amount.toLocaleString('en-IN', {minimumFractionDigits: 2});
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>
