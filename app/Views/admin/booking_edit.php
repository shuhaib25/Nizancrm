<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Booking #<?= $booking['id'] ?> | Nizan Makeovers CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-900 text-slate-200 font-lato">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <?= view('admin/partials/sidebar') ?>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold font-playfair text-white">Manage Booking #<?= $booking['id'] ?></h2>
                <a href="<?= base_url('admin/bookings') ?>" class="text-slate-400 hover:text-white">&larr; Back to List</a>
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="bg-green-500/20 text-green-200 p-4 rounded-lg mb-6 border border-green-500/50">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <div class="max-w-5xl mx-auto">
                <form action="<?= base_url('admin/bookings/update/'.$booking['id']) ?>" method="POST" class="space-y-6">
                    <?= csrf_field() ?>

                    <!-- 1. Core Management Header -->
                    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-700 pb-4 mb-6">
                            <div>
                                <h3 class="text-xl font-bold text-amber-500 uppercase tracking-wider">Core Booking Management</h3>
                                <p class="text-xs text-slate-500 font-bold uppercase mt-1">Status, Customer & Financials</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <?php if($booking['checklist_completed']): ?>
                                    <a href="<?= base_url('admin/bookings/export/'.$booking['id']) ?>" target="_blank"
                                       class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-2 rounded-full text-xs font-bold uppercase flex items-center gap-2 shadow-lg transition-all hover:scale-105">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                        Share With Artist
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div class="md:col-span-1">
                                <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Status</label>
                                <select name="status" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white font-bold focus:border-amber-500 outline-none">
                                    <option value="pending" <?= $booking['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="confirmed" <?= $booking['status'] == 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                    <option value="completed" <?= $booking['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                    <option value="cancelled" <?= $booking['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Customer Name</label>
                                <input type="text" name="customer_name" value="<?= esc($booking['customer_name']) ?>" required
                                    class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white focus:border-amber-500 outline-none">
                            </div>
                             <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Contact Number</label>
                                <input type="text" name="customer_phone" value="<?= esc($booking['customer_phone']) ?>" required
                                    class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white focus:border-amber-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Booking Date</label>
                                <input type="date" name="booking_date" value="<?= $booking['booking_date'] ?>" required
                                    class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white focus:border-amber-500 outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6 pt-6 border-t border-slate-700">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Package</label>
                                <p class="text-white font-bold h-10 flex items-center bg-slate-900/50 px-3 rounded border border-slate-700"><?= $booking['package_name'] ?></p>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Total Amount</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2 text-slate-500">₹</span>
                                    <input type="number" step="0.01" name="total_amount" value="<?= $booking['total_amount'] ?>" required
                                        class="w-full bg-slate-900 border border-slate-600 rounded pl-7 pr-3 py-2 text-white font-bold focus:border-amber-500 outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Advance Paid</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2 text-slate-500">₹</span>
                                    <input type="number" step="0.01" name="advance_amount" value="<?= $booking['advance_amount'] ?>" required
                                        class="w-full bg-slate-900 border border-slate-600 rounded pl-7 pr-3 py-2 text-green-400 font-bold focus:border-amber-500 outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Forecast Balance</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2 text-slate-500">₹</span>
                                    <input type="number" step="0.01" name="forecasted_balance" value="<?= $booking['forecasted_balance'] ?>" required
                                        class="w-full bg-slate-900 border border-slate-600 rounded pl-7 pr-3 py-2 text-amber-500 font-bold focus:border-amber-500 outline-none">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Logistics & Event Flow -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Left Sub-col: Timings & Location (Logistics) -->
                        <div class="lg:col-span-2 space-y-6">
                            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg flex flex-col h-full">
                                <h4 class="text-sm font-bold text-slate-300 uppercase tracking-widest border-b border-slate-700 pb-2 mb-6">Logistics & Location</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Location / Region</label>
                                        <input type="text" name="location_region" value="<?= esc($booking['location_region']) ?>"
                                            class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white focus:border-amber-500 outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Map URL / Coordinates</label>
                                        <input type="text" name="location_map_url" value="<?= esc($booking['location_map_url']) ?>" placeholder="Google Maps Link"
                                            class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white focus:border-amber-500 outline-none text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Travel Mode & Driver</label>
                                        <div class="grid grid-cols-2 gap-2">
                                            <input type="text" name="mode_of_travel" value="<?= esc($booking['mode_of_travel']) ?>" placeholder="Mode"
                                                class="bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white focus:border-amber-500 outline-none text-sm">
                                            <input type="text" name="travel_driver" value="<?= esc($booking['travel_driver']) ?>" placeholder="Driver POC"
                                                class="bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white focus:border-amber-500 outline-none text-sm">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Travel Time / POC Name</label>
                                         <div class="grid grid-cols-2 gap-2">
                                            <input type="text" name="travel_time" value="<?= esc($booking['travel_time']) ?>" placeholder="Time"
                                                class="bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white focus:border-amber-500 outline-none text-sm">
                                            <input type="text" name="poc_name" value="<?= esc($booking['poc_name']) ?>" placeholder="POC At Venue"
                                                class="bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white focus:border-amber-500 outline-none text-sm">
                                        </div>
                                    </div>
                                     <div class="md:col-span-2">
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Required Room Detail</label>
                                        <input type="text" name="required_room" value="<?= esc($booking['required_room']) ?>" placeholder="e.g. NIL or Room 202"
                                            class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white focus:border-amber-500 outline-none">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 pt-6 border-t border-slate-700">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Service Start Time</label>
                                        <input type="text" name="start_time" value="<?= esc($booking['start_time']) ?>" placeholder="4.00 AM"
                                            class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-amber-500 font-bold focus:border-amber-500 outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Required Completion Time</label>
                                        <input type="text" name="completion_time" value="<?= esc($booking['completion_time']) ?>" placeholder="7.00 AM"
                                            class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-amber-500 font-bold focus:border-amber-500 outline-none">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Sub-col: Event Dates (Reference) -->
                        <div class="lg:col-span-1">
                             <div class="bg-indigo-900/20 p-6 rounded-xl border border-indigo-500/30 shadow-lg h-full">
                                <h4 class="text-sm font-bold text-indigo-400 uppercase tracking-widest border-b border-indigo-500/20 pb-2 mb-4">Scheduled Dates</h4>
                                <div class="space-y-2">
                                    <?php foreach($events as $evt): ?>
                                        <div class="flex items-center justify-between bg-slate-800 p-3 rounded border border-indigo-500/20">
                                            <span class="text-white font-bold"><?= date('d M Y', strtotime($evt['event_date'])) ?></span>
                                            <span class="bg-indigo-500/20 text-indigo-400 px-2 py-0.5 rounded text-[10px] font-bold uppercase"><?= $evt['status'] ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="mt-6 pt-6 border-t border-indigo-500/20">
                                     <label class="block text-[10px] font-bold text-indigo-400/50 mb-1 uppercase tracking-widest">Secondary Contact</label>
                                     <input type="text" name="secondary_phone" value="<?= esc($booking['secondary_phone']) ?>" placeholder="Alternative Phone"
                                            class="w-full bg-slate-900 border border-indigo-500/20 rounded px-3 py-2 text-white focus:border-amber-500 outline-none">
                                </div>
                             </div>
                        </div>
                    </div>

                    <!-- 3. Artist Assignments -->
                    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                        <h4 class="text-sm font-bold text-slate-300 uppercase tracking-widest border-b border-slate-700 pb-2 mb-6">Artist Assignment Flow</h4>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Current Team -->
                            <div class="space-y-4">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Current Assigned Team</label>
                                <div class="grid grid-cols-1 gap-4">
                                    <?php if(!empty($assignments)): ?>
                                        <?php foreach($assignments as $assign): ?>
                                            <div class="space-y-2">
                                                <!-- Lead Artist -->
                                                <div class="flex justify-between items-center bg-slate-900/80 p-3 rounded-lg border-l-4 border-amber-500 shadow-sm">
                                                    <div>
                                                        <span class="text-white font-bold"><?= $assign['artist_name'] ?></span>
                                                        <span class="text-[10px] text-amber-500 ml-2 font-black uppercase tracking-tighter bg-amber-500/10 px-2 py-0.5 rounded">LEAD</span>
                                                        <span class="block text-[10px] text-slate-400 font-bold mt-1"><?= $assign['role'] ?: 'Main Artist' ?> <span class="mx-1">•</span> <?= $assign['type'] ?></span>
                                                    </div>
                                                    <a href="<?= base_url('admin/bookings/remove_artist/'.$assign['id']) ?>" 
                                                       class="text-red-500 hover:text-red-400 text-[10px] uppercase font-black px-3 py-1 rounded bg-red-500/5 hover:bg-red-500/20 transition-all"
                                                       onclick="return confirm('Remove this artist and all their assistants?')">Remove</a>
                                                </div>
                                                
                                                <!-- Assistants -->
                                                <?php if(!empty($assign['assistants'])): ?>
                                                    <div class="ml-8 space-y-2 border-l-2 border-slate-700 pl-4">
                                                        <?php foreach($assign['assistants'] as $assistant): ?>
                                                            <div class="flex justify-between items-center bg-slate-900/40 p-2 rounded border border-slate-700/50">
                                                                <div>
                                                                    <span class="text-slate-100 text-sm font-medium"><?= $assistant['artist_name'] ?></span>
                                                                    <span class="text-[9px] text-indigo-400 ml-2 font-bold uppercase tracking-tighter bg-indigo-500/10 px-1.5 py-0.5 rounded">ASSISTANT</span>
                                                                    <p class="text-[10px] text-slate-500 italic"><?= $assistant['role'] ?: 'Support' ?></p>
                                                                </div>
                                                                <a href="<?= base_url('admin/bookings/remove_artist/'.$assistant['id']) ?>" 
                                                                   class="text-red-500/70 hover:text-red-400 text-[9px] uppercase font-bold"
                                                                   onclick="return confirm('Remove this assistant?')">Remove</a>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="p-8 border-2 border-dashed border-slate-700 rounded-xl text-center text-slate-500 text-xs uppercase font-bold tracking-widest">
                                            No artists assigned yet
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Add Team Member -->
                            <div class="bg-slate-900/30 p-6 rounded-2xl border border-slate-700/50">
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-6 border-l-2 border-indigo-500 pl-2">Assign Team Member</label>
                                
                                <div class="space-y-6">
                                    <!-- 1. Assign Main Artist (Only if none assigned) -->
                                    <?php if(empty($assignments)): ?>
                                    <div class="p-4 bg-amber-500/5 rounded-xl border border-amber-500/20">
                                        <label class="block text-[9px] font-black text-amber-500 mb-3 uppercase tracking-widest">Assign Lead Artist</label>
                                        <div class="flex gap-2">
                                            <select name="new_artist_id" class="flex-1 bg-slate-800 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:border-amber-500 outline-none">
                                                <option value="">Select Lead...</option>
                                                <?php foreach($availableArtists as $a): ?>
                                                    <option value="<?= $a['id'] ?>"><?= $a['name'] ?> (<?= ucfirst($a['type']) ?>)</option>
                                                <?php endforeach; ?>
                                            </select>
                                            <input type="hidden" name="parent_assignment_id" value="">
                                            <button type="submit" name="action" value="assign_artist" class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-bold px-4 py-2 rounded-lg text-xs uppercase transition-all">Assign</button>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <!-- 2. Assign Assistants (Only if Lead exists) -->
                                    <div class="p-4 bg-indigo-500/5 rounded-xl border border-indigo-500/20">
                                        <label class="block text-[9px] font-black text-indigo-400 mb-3 uppercase tracking-widest">Add Assistant(s)</label>
                                        <div class="space-y-3">
                                            <div class="flex gap-2">
                                                <select name="new_artist_id" class="flex-1 bg-slate-800 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:border-indigo-500 outline-none">
                                                    <option value="">Select Assistant...</option>
                                                    <?php foreach($availableAssistants as $a): ?>
                                                        <option value="<?= $a['id'] ?>"><?= $a['name'] ?> (<?= ucfirst($a['type']) ?>)</option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <!-- Automatically assign to the current lead -->
                                                <?php $firstLead = reset($assignments); ?>
                                                <input type="hidden" name="parent_assignment_id" value="<?= $firstLead['id'] ?>">
                                            </div>
                                            <div>
                                                <label class="block text-[9px] font-bold text-slate-500 mb-1 uppercase">Specific Role (Optional)</label>
                                                <div class="flex gap-2">
                                                    <input type="text" name="new_artist_role" placeholder="e.g. Saree / Hair Support" class="flex-1 bg-slate-800 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:border-indigo-500 outline-none">
                                                    <button type="submit" name="action" value="assign_artist" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-4 py-2 rounded-lg text-xs uppercase transition-all">Add</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <div class="text-[10px] text-slate-500 italic bg-slate-900/50 p-3 rounded-lg border border-slate-700">
                                        Note: A booking must have one Lead Artist before Assistants can be added. 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Service Specifics & Remarks -->
                    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 shadow-lg">
                        <h4 class="text-sm font-bold text-slate-300 uppercase tracking-widest border-b border-slate-700 pb-2 mb-6">Service Specifics & Media</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Outfit Details</label>
                                    <input type="text" name="outfit_details" value="<?= esc($booking['outfit_details']) ?>" placeholder="e.g. Red Lehengha / Heavy Saree"
                                        class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white focus:border-amber-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Capture Staff (Photo/Video)</label>
                                    <input type="text" name="capture_staff" value="<?= esc($booking['capture_staff']) ?>" placeholder="Name or Team Name"
                                        class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white focus:border-amber-500 outline-none">
                                </div>
                                <div class="flex items-center space-x-3 bg-slate-900 p-3 rounded border border-slate-700">
                                    <input type="checkbox" id="content_required" name="content_required" value="1" 
                                        <?= $booking['content_required'] ? 'checked' : '' ?>
                                        class="w-5 h-5 text-amber-500 rounded focus:ring-amber-500 bg-slate-950 border-slate-600">
                                    <label for="content_required" class="text-xs font-bold text-white uppercase tracking-tighter">Content Creation Required (Social Media)</label>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Package / Add-on Details</label>
                                    <textarea name="addon_services" rows="2" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white text-sm focus:border-amber-500 outline-none"><?= esc($booking['addon_services']) ?></textarea>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">Staff Instructions / Needs</label>
                                    <textarea name="staff_needs" rows="2" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white text-sm focus:border-amber-500 outline-none"><?= esc($booking['staff_needs']) ?></textarea>
                                </div>
                            </div>
                        </div>

                         <div class="mt-6 pt-6 border-t border-slate-700">
                            <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-widest">CRM Internal Remarks</label>
                            <textarea name="crm_remarks" rows="2" class="w-full bg-slate-900 border border-slate-600 rounded px-3 py-2 text-white text-sm focus:border-amber-500 outline-none" placeholder="Any private notes for team..."><?= esc($booking['crm_remarks']) ?></textarea>
                        </div>
                    </div>

                    <!-- 5. Completion & Final Save -->
                    <div class="bg-gradient-to-r from-slate-800 to-slate-900 p-8 rounded-xl border border-amber-500/20 shadow-2xl flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="flex items-center space-x-4">
                            <input type="checkbox" id="checklist_completed" name="checklist_completed" value="1" 
                            <?= $booking['checklist_completed'] ? 'checked' : '' ?>
                            class="w-8 h-8 text-green-500 rounded-lg focus:ring-green-500 bg-slate-950 border-slate-600 cursor-pointer">
                            <div>
                                <label for="checklist_completed" class="text-lg font-bold text-white uppercase tracking-widest cursor-pointer">Mark Checklist Complete</label>
                                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-tighter">Verifies all logistics and staffing for export</p>
                            </div>
                        </div>
                        <button type="submit" class="w-full md:w-64 bg-amber-500 hover:bg-amber-600 text-slate-900 font-black py-4 rounded-xl text-lg uppercase tracking-widest transition-all shadow-xl hover:-translate-y-1">
                            Save Changes
                        </button>
                    </div>

                </form>
            </div>
        </main>
    </div>

</body>
</html>
