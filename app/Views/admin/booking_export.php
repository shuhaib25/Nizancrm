<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Summary #<?= $booking['id'] ?> | Nizan Makeovers</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white !important; color: black !important; }
            .print-border { border: 1px solid #ccc !important; }
        }
        body { font-family: 'Lato', sans-serif; }
        h1, h2 { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 p-4 md:p-8">

    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-slate-200 print:shadow-none print:border-none">
        <!-- Header -->
        <div class="flex justify-between items-start border-b-2 border-amber-500 pb-6 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-slate-800 uppercase tracking-wide">Event Summary</h1>
                <p class="text-slate-500 font-bold">Booking Reference: #<?= $booking['id'] ?></p>
            </div>
            <div class="text-right">
                <h2 class="text-2xl text-amber-600 font-bold uppercase">Nizan Makeovers</h2>
                <p class="text-xs text-slate-400">Professional Bridal Makeup Artist</p>
                <p class="text-xs text-slate-400">CRM Export / Artist Copy</p>
            </div>
        </div>

        <!-- Section: Essential Logistics -->
        <div class="grid grid-cols-2 gap-8 mb-8">
            <div class="space-y-4">
                <h3 class="font-bold text-slate-400 text-xs uppercase tracking-widest border-b border-slate-100 pb-1">Timings & Location</h3>
                <div>
                   <label class="block text-[10px] text-slate-400 font-bold uppercase">Starting Time</label>
                   <p class="text-xl font-bold text-slate-900"><?= $booking['start_time'] ?: 'TBA' ?></p>
                </div>
                 <div>
                   <label class="block text-[10px] text-slate-400 font-bold uppercase">Completion Time</label>
                   <p class="text-lg font-bold text-slate-700"><?= $booking['completion_time'] ?: 'TBA' ?></p>
                </div>
                <div>
                   <label class="block text-[10px] text-slate-400 font-bold uppercase">Location/Region</label>
                   <p class="text-lg font-bold text-slate-700"><?= $booking['location_region'] ?: 'Not Specified' ?></p>
                   <?php if($booking['location_map_url']): ?>
                    <a href="<?= $booking['location_map_url'] ?>" target="_blank" class="text-blue-500 text-xs underline font-bold">Open Google Maps &rarr;</a>
                   <?php endif; ?>
                </div>
            </div>
            <div class="space-y-4">
                <h3 class="font-bold text-slate-400 text-xs uppercase tracking-widest border-b border-slate-100 pb-1">Contact & Staffing</h3>
                <div>
                   <label class="block text-[10px] text-slate-400 font-bold uppercase">POC / Contact at Venue</label>
                   <p class="text-lg font-bold text-slate-900"><?= $booking['poc_name'] ?: ($booking['customer_name'] . ' (Client)') ?></p>
                   <p class="text-sm font-bold text-slate-500"><?= $booking['customer_phone'] ?></p>
                   <?php if($booking['secondary_phone']): ?>
                    <p class="text-xs text-slate-400 font-bold">Alt: <?= $booking['secondary_phone'] ?></p>
                   <?php endif; ?>
                </div>
                <div>
                   <label class="block text-[10px] text-slate-400 font-bold uppercase">Travel & Logistics</label>
                   <p class="text-sm font-bold text-slate-700"><?= $booking['mode_of_travel'] ?: 'Private' ?></p>
                   <?php if($booking['travel_driver']): ?>
                    <p class="text-xs text-slate-500">Driver/Travel POC: <span class="font-bold"><?= $booking['travel_driver'] ?></span></p>
                   <?php endif; ?>
                   <p class="text-[10px] text-slate-400 italic">Est. Travel Time: <?= $booking['travel_time'] ?: 'N/A' ?></p>
                </div>
                <div>
                   <label class="block text-[10px] text-slate-400 font-bold uppercase">Room & Staff Needs</label>
                   <p class="text-sm font-bold text-slate-700"><?= $booking['required_room'] ?: 'NIL' ?></p>
                   <?php if($booking['staff_needs']): ?>
                    <p class="text-xs text-slate-500 border-t border-slate-100 mt-1 pt-1"><?= $booking['staff_needs'] ?></p>
                   <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Section: Event Dates & Package -->
        <div class="bg-amber-50 p-6 rounded-lg mb-8">
            <h3 class="font-bold text-amber-800 text-xs uppercase tracking-widest border-b border-amber-200 pb-1 mb-4">Event Date(s) & Services</h3>
            <div class="flex flex-wrap gap-2 mb-4">
                <?php foreach($events as $evt): ?>
                    <span class="bg-amber-600 text-white px-4 py-2 rounded-md font-bold text-sm shadow-sm"><?= date('d M Y', strtotime($evt['event_date'])) ?></span>
                <?php endforeach; ?>
            </div>
            <div>
               <label class="block text-[10px] text-amber-600 font-bold uppercase">Selected Package</label>
               <p class="text-xl font-bold text-slate-800"><?= $booking['package_name'] ?></p>
               <p class="text-sm text-amber-700/70"><?= $booking['addon_services'] ?: 'Standard Package Services' ?></p>
            </div>
        </div>

        <!-- Section: Assigned Artists -->
        <div class="mb-8">
            <h3 class="font-bold text-slate-400 text-xs uppercase tracking-widest border-b border-slate-100 pb-1 mb-4">Assigned Team</h3>
            <div class="grid grid-cols-1 gap-4">
                <?php foreach($assignments as $assign): ?>
                <div class="p-4 bg-slate-50 rounded border border-slate-200">
                    <div class="flex justify-between items-center mb-2">
                        <p class="font-black text-slate-900 leading-tight"><?= $assign['artist_name'] ?></p>
                        <span class="text-[9px] font-black text-amber-700 bg-amber-100 px-2 py-0.5 rounded uppercase border border-amber-200">Lead Artist</span>
                    </div>
                    <p class="text-xs text-slate-500 font-bold uppercase tracking-tight mb-3">Role: <?= $assign['role'] ?: 'Main' ?></p>
                    
                    <?php if(!empty($assign['assistants'])): ?>
                    <div class="ml-6 space-y-2 border-l-2 border-slate-200 pl-4">
                        <?php foreach($assign['assistants'] as $assistant): ?>
                        <div class="flex justify-between items-center bg-white p-2 rounded border border-slate-100 shadow-sm">
                            <div>
                                <p class="text-sm font-bold text-slate-800"><?= $assistant['artist_name'] ?></p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase"><?= $assistant['role'] ?: 'Assistant' ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php if(empty($assignments)): ?>
                    <p class="text-slate-400 italic text-sm">No artists assigned to this event.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Section: Service Specifics -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div>
                <h3 class="font-bold text-slate-400 text-xs uppercase tracking-widest border-b border-slate-100 pb-1 mb-2">Outfit Details</h3>
                <p class="text-slate-700 font-medium"><?= $booking['outfit_details'] ?: 'Standard' ?></p>
            </div>
            <div>
                <h3 class="font-bold text-slate-400 text-xs uppercase tracking-widest border-b border-slate-100 pb-1 mb-2">Photo/Video Staff</h3>
                <p class="text-slate-700 font-medium"><?= $booking['capture_staff'] ?: 'NIL' ?></p>
                <?php if($booking['content_required']): ?>
                    <span class="inline-block mt-2 bg-indigo-100 text-indigo-700 text-[10px] font-bold px-2 py-0.5 rounded border border-indigo-200 uppercase">Content Required</span>
                <?php endif; ?>
            </div>
        </div>

        <?php if($booking['crm_remarks']): ?>
        <div class="border-l-4 border-amber-500 pl-4 py-2 bg-slate-50 mb-8">
            <h3 class="font-bold text-amber-600 text-[10px] uppercase">Special Instructions / Remarks</h3>
            <p class="text-slate-700 italic"><?= $booking['crm_remarks'] ?></p>
        </div>
        <?php endif; ?>

        <!-- Footer -->
        <div class="border-t border-slate-100 pt-6 mt-12 flex justify-between items-end">
            <div class="text-[10px] text-slate-400 font-bold uppercase space-y-1">
                <p>Confidential: For internal circulation only</p>
                <p>Generated on: <?= date('d M Y, h:i A') ?></p>
            </div>
            <div class="no-print">
                <button onclick="window.print()" class="bg-slate-800 hover:bg-slate-700 text-white px-6 py-2 rounded-full font-bold shadow-lg flex items-center gap-2 transition-transform hover:scale-105">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Download / Print PDF
                </button>
            </div>
        </div>
    </div>

</body>
</html>
