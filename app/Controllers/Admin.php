<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\BlockedDateModel;
use App\Models\BookingEventModel;

use App\Models\ArtistModel;
use App\Models\RegionModel;
use App\Models\PackageModel;
use App\Models\PackageRegionPriceModel;

class Admin extends BaseController
{
    // ... [Previous logic] ...

    public function viewArtists()
    {
        $artistModel = new ArtistModel();
        $regionModel = new RegionModel();
        $data['artists'] = $artistModel->where('artist_role', 'artist')->findAll();
        $data['regions'] = $regionModel->where('status', 'active')->findAll();
        $data['title'] = 'Lead Artists';
        $data['default_role'] = 'artist';
        return view('admin/masters/artists', $data);
    }

    public function viewAssistants()
    {
        $artistModel = new ArtistModel();
        $regionModel = new RegionModel();
        $data['artists'] = $artistModel->where('artist_role', 'assistant')->findAll();
        $data['regions'] = $regionModel->where('status', 'active')->findAll();
        $data['title'] = 'Assistants Management';
        $data['default_role'] = 'assistant';
        return view('admin/masters/artists', $data);
    }

    public function saveArtist()
    {
        $artistModel = new ArtistModel();
        $id = $this->request->getPost('id');
        $data = [
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'), // in-house, outsource
            'region_id' => $this->request->getPost('region_id'),
            'phone' => $this->request->getPost('phone'),
            'specialization' => $this->request->getPost('specialization'),
            'artist_role' => $this->request->getPost('artist_role'),
            'status' => $this->request->getPost('status')
        ];

        if($id) { $artistModel->update($id, $data); }
        else { $artistModel->insert($data); }

        return redirect()->to('/admin/artists')->with('success', 'Artist Saved');
    }

    public function deleteArtist($id)
    {
        $artistModel = new ArtistModel();
        $artistModel->delete($id);
        return redirect()->to('/admin/artists')->with('success', 'Artist Deleted');
    }

    // --- Master Management: Regions ---
    public function viewRegions()
    {
        $regionModel = new RegionModel();
        $data['regions'] = $regionModel->findAll();
        return view('admin/masters/regions', $data);
    }

    public function saveRegion()
    {
        $regionModel = new RegionModel();
        $id = $this->request->getPost('id');
        $data = [
            'name' => $this->request->getPost('name'),
            'status' => $this->request->getPost('status')
        ];

        if($id) { $regionModel->update($id, $data); }
        else { $regionModel->insert($data); }

        return redirect()->to('/admin/regions')->with('success', 'Region Saved');
    }
    
    public function deleteRegion($id)
    {
        $regionModel = new RegionModel();
        $regionModel->delete($id);
        return redirect()->to('/admin/regions')->with('success', 'Region Deleted');
    }

    // --- Master Management: Packages & Regional Pricing ---
    public function viewPackages()
    {
        $packageModel = new PackageModel();
        $data['packages'] = $packageModel->findAll();
        return view('admin/masters/packages_list', $data);
    }

    public function editPackage($id)
    {
        $packageModel = new PackageModel();
        $regionModel = new RegionModel();
        $priceModel = new PackageRegionPriceModel();

        $data['package'] = $packageModel->find($id) ?: ['id'=>0, 'name'=>'', 'price'=>0, 'advance_percentage'=>20, 'description'=>''];
        $data['regions'] = $regionModel->where('status', 'active')->findAll();
        $data['prices'] = [];
        
        if($id) {
            $prices = $priceModel->where('package_id', $id)->findAll();
            foreach($prices as $p) {
                $data['prices'][$p['region_id']] = $p['price'];
            }
        }
        
        return view('admin/masters/package_form', $data);
    }

    public function savePackage()
    {
        $packageModel = new PackageModel();
        $priceModel = new PackageRegionPriceModel();

        $id = $this->request->getPost('id');
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'), // Base Price
        ];

        if($id) {
            $packageModel->update($id, $data);
        } else {
            $packageModel->insert($data);
            $id = $packageModel->getInsertID();
        }

        // Save Regional Prices
        $regionPrices = $this->request->getPost('region_price'); // Array [region_id => price]
        if($regionPrices) {
            foreach($regionPrices as $regionId => $price) {
                // Check if exists
                if ($price !== '') {
                   $existing = $priceModel->where('package_id', $id)->where('region_id', $regionId)->first();
                   if($existing) {
                       $priceModel->update($existing['id'], ['price' => $price]);
                   } else {
                       $priceModel->insert(['package_id' => $id, 'region_id' => $regionId, 'price' => $price]);
                   }
                }
            }
        }

        return redirect()->to('/admin/packages')->with('success', 'Package Saved');
    }
    // --- Dashboard & General ---
    // --- Dashboard & General ---
    public function index()
    {
        $bookingModel = new BookingModel();
        
        $currentMonthStart = date('Y-m-01');
        $currentMonthEnd = date('Y-m-t');

        // Monthly Stats
        $monthlyBookings = $bookingModel->where('status', 'confirmed')
                                        ->where('created_at >=', $currentMonthStart)
                                        ->where('created_at <=', $currentMonthEnd)
                                        ->countAllResults();

        // Forecast Amount (Balance amount for confirmed bookings this month)
        // Note: For simplicity, checking 'created_at' in current month. 
        // Ideally should check 'event_date' in current month, but sticking to booking creation for sales tracking.
        $monthlyRevenueData = $bookingModel->where('status', 'confirmed')
                                           ->where('created_at >=', $currentMonthStart)
                                           ->where('created_at <=', $currentMonthEnd)
                                           ->findAll();
        
        $forecastAmount = 0;
        $totalServices = 0;

        foreach ($monthlyRevenueData as $row) {
            $balance = $row['total_amount'] - $row['advance_amount'];
            $forecastAmount += $balance;
            $totalServices++;
        }

        $data = [
            'totalBookings' => $bookingModel->countAllResults(),
            'pendingBookings' => $bookingModel->where('status', 'pending')->countAllResults(),
            'revenue' => $bookingModel->selectSum('advance_amount')->first()['advance_amount'] ?? 0,
            'recentBookings' => $bookingModel->orderBy('created_at', 'DESC')->findAll(5),
            
            // New Monthly Stats
            'monthlyBookings' => $monthlyBookings,
            'forecastAmount' => $forecastAmount,
            'totalServices' => $totalServices
        ];

        return view('admin/dashboard', $data);
    }

    public function bookings()
    {
        $bookingModel = new BookingModel();
        
        $data = [
            'bookings' => $bookingModel->select('bookings.*, packages.name as package_name, (SELECT GROUP_CONCAT(event_date ORDER BY event_date ASC SEPARATOR ", ") FROM booking_events WHERE booking_id = bookings.id) as all_event_dates')
                                     ->join('packages', 'packages.id = bookings.package_id', 'left')
                                     ->orderBy('bookings.created_at', 'DESC')
                                     ->findAll()
        ];

        return view('admin/bookings_list', $data);
    }

    public function createBooking()
    {
        $packageModel = new PackageModel();
        $regionModel = new \App\Models\RegionModel();
        
        $data['packages'] = $packageModel->findAll();
        $data['regions'] = $regionModel->where('status', 'active')->findAll();
        
        return view('admin/booking_create', $data);
    }

    public function storeBooking()
    {
        $bookingModel = new BookingModel();
        $bookingEventModel = new BookingEventModel();
        $packageModel = new PackageModel();
        $priceModel = new \App\Models\PackageRegionPriceModel();
        $regionModel = new \App\Models\RegionModel();

        $rules = [
            'customer_name' => 'required',
            'customer_phone' => 'required',
            'package_id' => 'required|numeric',
            'booking_dates' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please fill all required fields.');
        }

        $dateString = $this->request->getPost('booking_dates');
        $dates = explode(', ', $dateString);
        
        $package = $packageModel->find($this->request->getPost('package_id'));
        $regionId = $this->request->getPost('region_id');
        $regionName = '';
        $pricePerDay = $package['price'];

        if($regionId) {
            $region = $regionModel->find($regionId);
            if($region) {
                $regionName = $region['name'];
                $regionalPrice = $priceModel->where('package_id', $package['id'])->where('region_id', $regionId)->first();
                if($regionalPrice) $pricePerDay = $regionalPrice['price'];
            }
        }

        $numberOfEvents = count($dates);
        $totalAmount = $pricePerDay * $numberOfEvents;
        $advanceAmount = 3000 * $numberOfEvents;

        $data = [
            'customer_name' => $this->request->getPost('customer_name'),
            'customer_email' => $this->request->getPost('customer_email'),
            'customer_phone' => $this->request->getPost('customer_phone'),
            'package_id' => $this->request->getPost('package_id'),
            'location_region' => $regionName,
            'booking_date' => $this->request->getPost('booking_date'), 
            'booking_time' => $this->request->getPost('booking_time'),
            'total_amount' => $totalAmount,
            'advance_amount' => $advanceAmount,
            'status' => 'confirmed', // Admin bookings are confirmed by default
            'forecasted_balance' => $totalAmount - $advanceAmount
        ];

        if ($bookingModel->save($data)) {
            $bookingId = $bookingModel->getInsertID();
            foreach ($dates as $date) {
                $bookingEventModel->insert([
                    'booking_id' => $bookingId,
                    'event_date' => $date,
                    'status' => 'scheduled'
                ]);
            }
            return redirect()->to('/admin/bookings')->with('success', 'Booking created successfully');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to create booking');
    }

    public function updateStatus($id, $status)
    {
        $bookingModel = new BookingModel();
        
        if (in_array($status, ['confirmed', 'cancelled', 'completed'])) {
            $bookingModel->update($id, ['status' => $status]);
        }
        
        return redirect()->back();
    }

    // --- Calendar Management ---
    public function calendar()
    {
        $db = \Config\Database::connect();
        $monthlyReport = [];
        
        for ($i = 0; $i < 3; $i++) {
            $monthStart = date('Y-m-01', strtotime("+$i month"));
            $monthEnd = date('Y-m-t', strtotime("+$i month"));
            $monthName = date('M Y', strtotime("+$i month"));
            
            $builder = $db->table('booking_events be');
            $builder->select('b.status as booking_status, b.total_amount, b.advance_amount, (SELECT COUNT(*) FROM booking_events WHERE booking_id = b.id) as total_booking_dates');
            $builder->join('bookings b', 'b.id = be.booking_id');
            $builder->where('be.event_date >=', $monthStart);
            $builder->where('be.event_date <=', $monthEnd);
            
            $results = $builder->get()->getResultArray();
            
            $totalActive = 0;
            $cancelled = 0;
            $forecastAmount = 0;
            
            foreach($results as $row) {
                if($row['booking_status'] == 'cancelled') {
                    $cancelled++;
                } else {
                    $totalActive++;
                    // Pro-rate the forecasted balance for this specific date
                    $totalBalance = $row['total_amount'] - $row['advance_amount'];
                    $perDayBalance = $row['total_booking_dates'] > 0 ? ($totalBalance / $row['total_booking_dates']) : 0;
                    $forecastAmount += $perDayBalance;
                }
            }
            
            $monthlyReport[] = [
                'name' => $monthName,
                'total' => $totalActive,
                'cancelled' => $cancelled,
                'forecast' => $forecastAmount
            ];
        }
        
        $data['monthlyReport'] = $monthlyReport;
        return view('admin/calendar', $data);
    }

    public function getEvents()
    {
        $bookingModel = new BookingModel();
        $blockedDateModel = new BlockedDateModel();
        $bookingEventModel = new BookingEventModel();

        $events = [];

        // 1. Fetch Bookings (from booking_events joined with bookings)
        // If booking_events is empty (legacy), fall back to booking_date
        
        // Let's get all booking_events first
        $bgEvents = $bookingEventModel->select('booking_events.event_date, bookings.customer_name, bookings.status, bookings.id as booking_id')
                                      ->join('bookings', 'bookings.id = booking_events.booking_id')
                                      ->where('booking_events.status !=', 'cancelled')
                                      ->findAll();

        foreach ($bgEvents as $evt) {
            $events[] = [
                'id' => 'booking_' . $evt['booking_id'] . '_' . $evt['event_date'],
                'title' => $evt['customer_name'] . ' (' . ucfirst($evt['status']) . ')',
                'start' => $evt['event_date'],
                'color' => $evt['status'] == 'confirmed' ? '#22c55e' : '#f59e0b', // Green or Amber
                'url' => base_url('admin/bookings/edit/' . $evt['booking_id'])
            ];
        }

        // 2. Fetch Blocked Dates
        $blocked = $blockedDateModel->findAll();
        foreach ($blocked as $blk) {
            $events[] = [
                'id' => 'blocked_' . $blk['id'],
                'title' => 'BLOCKED: ' . $blk['reason'],
                'start' => $blk['date'],
                'color' => '#ef4444', // Red
                'display' => 'background' // Optional: show as background or event
            ];
        }

        return $this->response->setJSON($events);
    }

    public function export($id)
    {
        $bookingModel = new BookingModel();
        $bookingEventModel = new BookingEventModel();
        
        $booking = $bookingModel->select('bookings.*, packages.name as package_name')
                                ->join('packages', 'packages.id = bookings.package_id', 'left')
                                ->find($id);

        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found');
        }

        $events = $bookingEventModel->where('booking_id', $id)->findAll();
        
        $db = \Config\Database::connect();
        $rawAssignments = $db->table('booking_assignments')
                          ->select('booking_assignments.*, artists.name as artist_name, artists.type')
                          ->join('artists', 'artists.id = booking_assignments.artist_id')
                          ->where('booking_id', $id)
                          ->get()->getResultArray();

        $assignments = [];
        foreach($rawAssignments as $ra) {
            if(!$ra['parent_assignment_id']) {
                $ra['assistants'] = [];
                $assignments[$ra['id']] = $ra;
            }
        }
        foreach($rawAssignments as $ra) {
            if($ra['parent_assignment_id'] && isset($assignments[$ra['parent_assignment_id']])) {
                $assignments[$ra['parent_assignment_id']]['assistants'][] = $ra;
            } elseif($ra['parent_assignment_id']) {
                $ra['assistants'] = [];
                $assignments[$ra['id']] = $ra;
            }
        }

        $data = [
            'booking' => $booking,
            'events' => $events,
            'assignments' => $assignments
        ];

        return view('admin/booking_export', $data);
    }

    public function edit($id)
    {
        $bookingModel = new BookingModel();
        $bookingEventModel = new BookingEventModel();
        
        $booking = $bookingModel->select('bookings.*, packages.name as package_name')
                                ->join('packages', 'packages.id = bookings.package_id', 'left')
                                ->find($id);

        if (!$booking) {
            return redirect()->to('/admin/bookings')->with('error', 'Booking not found');
        }

        $events = $bookingEventModel->where('booking_id', $id)->findAll();
        
        // Calculate Forecast if not set
        if ($booking['forecasted_balance'] == 0 && $booking['total_amount'] > 0) {
            $booking['forecasted_balance'] = $booking['total_amount'] - $booking['advance_amount'];
        }

        // Fetch Active Artists & Assistants separately
        $artistModel = new ArtistModel();
        $data['availableArtists'] = $artistModel->where(['status' => 'active', 'artist_role' => 'artist'])->findAll();
        $data['availableAssistants'] = $artistModel->where(['status' => 'active', 'artist_role' => 'assistant'])->findAll();

        // Fetch Assignments & Group by hierarchy
        $db = \Config\Database::connect();
        $rawAssignments = $db->table('booking_assignments')
                                  ->select('booking_assignments.*, artists.name as artist_name, artists.type')
                                  ->join('artists', 'artists.id = booking_assignments.artist_id')
                                  ->where('booking_id', $id)
                                  ->get()->getResultArray();
        
        $assignments = [];
        $leads = [];
        foreach($rawAssignments as $ra) {
            if(!$ra['parent_assignment_id']) {
                $ra['assistants'] = [];
                $assignments[$ra['id']] = $ra;
                $leads[] = ['id' => $ra['id'], 'name' => $ra['artist_name']];
            }
        }
        foreach($rawAssignments as $ra) {
            if($ra['parent_assignment_id'] && isset($assignments[$ra['parent_assignment_id']])) {
                $assignments[$ra['parent_assignment_id']]['assistants'][] = $ra;
            } elseif($ra['parent_assignment_id']) {
                // If parent not found (shouldn't happen with good data), treat as lead
                $ra['assistants'] = [];
                $assignments[$ra['id']] = $ra;
            }
        }

        $data['assignments'] = $assignments;
        $data['leads'] = $leads;
        $data['booking'] = $booking;
        $data['events'] = $events;

        return view('admin/booking_edit', $data);
    }

    public function update($id)
    {
        $bookingModel = new BookingModel();
        
        // Handle Artist Assignment
        $newArtistId = $this->request->getPost('new_artist_id');
        if($newArtistId) {
            $db = \Config\Database::connect();
            $parentAssignmentId = $this->request->getPost('parent_assignment_id') ?: null;
            
            // Check if artist already assigned to this booking (to avoid duplicates unless it's a different role/parent)
            $db->table('booking_assignments')->insert([
                'booking_id' => $id,
                'artist_id' => $newArtistId,
                'role' => $this->request->getPost('new_artist_role'),
                'parent_assignment_id' => $parentAssignmentId
            ]);
        }

        $data = [
            'customer_name' => $this->request->getPost('customer_name'),
            'customer_phone' => $this->request->getPost('customer_phone'),
            'customer_email' => $this->request->getPost('customer_email'),
            'booking_date' => $this->request->getPost('booking_date'),
            'status' => $this->request->getPost('status'),
            'total_amount' => $this->request->getPost('total_amount'),
            'advance_amount' => $this->request->getPost('advance_amount'),

            'location_region' => $this->request->getPost('location_region'),
            'location_map_url' => $this->request->getPost('location_map_url'),
            'travel_time' => $this->request->getPost('travel_time'),
            'required_room' => $this->request->getPost('required_room'),
            'mode_of_travel' => $this->request->getPost('mode_of_travel'),
            'outfit_details' => $this->request->getPost('outfit_details'),
            'staff_needs' => $this->request->getPost('staff_needs'),
            'addon_services' => $this->request->getPost('addon_services'),
            'start_time' => $this->request->getPost('start_time'),
            'completion_time' => $this->request->getPost('completion_time'),
            'secondary_phone' => $this->request->getPost('secondary_phone'),
            'poc_name' => $this->request->getPost('poc_name'),
            'travel_driver' => $this->request->getPost('travel_driver'),
            'capture_staff' => $this->request->getPost('capture_staff'),
            'crm_remarks' => $this->request->getPost('crm_remarks'),
            'content_required' => $this->request->getPost('content_required') ? 1 : 0,
            
            'checklist_completed' => $this->request->getPost('checklist_completed') ? 1 : 0,
            'forecasted_balance' => $this->request->getPost('forecasted_balance')
        ];

        $bookingModel->update($id, $data);
        return redirect()->to('/admin/bookings/edit/'.$id)->with('success', 'Details updated');
    }

    public function removeArtist($assignmentId)
    {
        $db = \Config\Database::connect();
        // Remove assistants first (or rely on DB, but doing it here for clarity)
        $db->table('booking_assignments')->where('parent_assignment_id', $assignmentId)->delete();
        $db->table('booking_assignments')->delete(['id' => $assignmentId]);
        return redirect()->back()->with('success', 'Artist and their assistants removed');
    }
    
    // --- Block Date Actions ---
    public function blockDate()
    {
        $blockedDateModel = new BlockedDateModel();
        $date = $this->request->getPost('date');
        $reason = $this->request->getPost('reason') ?? 'Fully Booked';

        // Check if already blocked
        if (!$blockedDateModel->where('date', $date)->first()) {
            $blockedDateModel->insert(['date' => $date, 'reason' => $reason]);
            return $this->response->setJSON(['status' => 'success']);
        }
        return $this->response->setJSON(['status' => 'error', 'message' => 'Already blocked']);
    }

    public function unblockDate()
    {
         $blockedDateModel = new BlockedDateModel();
         $date = $this->request->getPost('date');
         $blockedDateModel->where('date', $date)->delete();
         return $this->response->setJSON(['status' => 'success']);
    }

    // --- Reports ---
    public function artistWorkload()
    {
        $artistModel = new ArtistModel();
        $db = \Config\Database::connect();

        $artistId = $this->request->getVar('artist_id');
        $startDate = $this->request->getVar('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getVar('end_date') ?? date('Y-m-t');

        $builder = $db->table('booking_assignments ba');
        $builder->select('ba.*, b.customer_name, b.status, b.location_region, a.name as artist_name, a.type as artist_type, be.event_date, b.booking_date');
        $builder->join('bookings b', 'ba.booking_id = b.id');
        $builder->join('artists a', 'ba.artist_id = a.id');
        $builder->join('booking_events be', 'b.id = be.booking_id', 'left'); // Show specific dates if available
        
        if($artistId) {
            $builder->where('ba.artist_id', $artistId);
        }
        
        // Date Filter (using event_date if available, else booking_date)
        // This is tricky with mixed data. Let's filter by event_date if present.
        $builder->groupStart()
                ->where('be.event_date >=', $startDate)
                ->where('be.event_date <=', $endDate)
                ->orGroupStart()
                    ->where('be.event_date IS NULL')
                    ->where('b.booking_date >=', $startDate)
                    ->where('b.booking_date <=', $endDate)
                ->groupEnd()
        ->groupEnd();

        $builder->orderBy('be.event_date', 'ASC');

        $data = [
            'artists' => $artistModel->findAll(),
            'assignments' => $builder->get()->getResultArray(),
            'selectedArtist' => $artistId,
            'startDate' => $startDate,
            'endDate' => $endDate
        ];

        return view('admin/reports/artist_work', $data);
    }
}
