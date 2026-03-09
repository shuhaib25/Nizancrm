<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Calendar | Nizan Makeovers CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* CustomScroll */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #1e293b; }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #64748b; }
        .fc-theme-standard .fc-scrollgrid { border: 1px solid #334155; }
        .fc-daygrid-day { border: 1px solid #334155; }
    </style>
</head>
<body class="bg-slate-900 text-slate-200 font-lato">

    <div class="flex min-h-screen">
        <!-- Sidebar (Reused) -->
        <!-- Sidebar -->
        <?= view('admin/partials/sidebar') ?>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-y-auto">
            <h2 class="text-3xl font-bold font-playfair text-white mb-6">Calendar Management</h2>

            <!-- 3-Month Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <?php foreach($monthlyReport as $report): ?>
                <div class="bg-slate-800 p-5 rounded-xl border border-slate-700 shadow-lg relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-2 opacity-10 group-hover:opacity-20 transition-opacity">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-3"><?= $report['name'] ?></h3>
                    <div class="space-y-4">
                        <div class="flex items-end justify-between">
                            <div>
                                <p class="text-3xl font-bold text-white"><?= $report['total'] ?></p>
                                <p class="text-[10px] text-slate-500 uppercase font-bold tracking-tight">Active Works</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xl font-bold text-red-400"><?= $report['cancelled'] ?></p>
                                <p class="text-[10px] text-slate-500 uppercase font-bold">Cancelled</p>
                            </div>
                        </div>
                        <div class="pt-2 border-t border-slate-700/50">
                            <p class="text-xs text-slate-500 uppercase font-bold mb-1">Forecasted Balance</p>
                            <p class="text-2xl font-bold text-green-400">₹ <?= number_format($report['forecast']) ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                <div id="calendar" class="text-slate-200"></div>
            </div>

        </main>
    </div>

    <!-- Block Date Modal -->
    <div id="blockModal" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-50">
        <div class="bg-slate-800 p-8 rounded-xl w-full max-w-sm border border-slate-600">
            <h3 class="text-xl font-bold text-white mb-4">Manage Date</h3>
            <p id="selectedDateText" class="text-slate-400 mb-4"></p>
            
            <div class="flex flex-col space-y-3">
                <button onclick="performAction('block')" class="w-full bg-red-600 hover:bg-red-500 py-2 rounded text-white font-bold">Block Date</button>
                <button onclick="performAction('unblock')" class="w-full bg-green-600 hover:bg-green-500 py-2 rounded text-white font-bold">Unblock Date</button>
                <button onclick="closeModal()" class="w-full bg-slate-700 hover:bg-slate-600 py-2 rounded text-slate-300">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        let calendar;
        let selectedDateStr = '';

        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek'
                },
                events: '<?= base_url("admin/getEvents") ?>',
                dateClick: function(info) {
                    selectedDateStr = info.dateStr;
                    document.getElementById('selectedDateText').innerText = "Selected: " + selectedDateStr;
                    document.getElementById('blockModal').classList.remove('hidden');
                },
                eventClick: function(info) {
                    if (info.event.display === 'background') {
                        // Clicked on a blocked background event
                        selectedDateStr = info.event.startStr; // Assuming startStr is correct date
                         document.getElementById('selectedDateText').innerText = "Blocked Date: " + selectedDateStr;
                        document.getElementById('blockModal').classList.remove('hidden');
                    } else if (info.event.url) {
                        // Let default behavior happen (navigate to URL)
                    }
                }
            });
            calendar.render();
        });

        function closeModal() {
            document.getElementById('blockModal').classList.add('hidden');
        }

        function performAction(type) {
            const url = type === 'block' ? '<?= base_url("admin/calendar/block") ?>' : '<?= base_url("admin/calendar/unblock") ?>';
            const formData = new FormData();
            formData.append('date', selectedDateStr);
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>'); // CSRF might fail if token refreshed? AJAX handling... simplified here.
            
            // Note: CSRF for AJAX in CI4 needs care. 
            // For simplicity in this demo, assumes CSRF configured or ignored for this internal tool, 
            // will try to fetch if enabled.
            
            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    calendar.refetchEvents();
                    closeModal();
                } else {
                    alert(data.message || 'Error');
                }
            });
        }
    </script>
</body>
</html>
