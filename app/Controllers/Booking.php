<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PackageModel;
use App\Models\BookingModel;
use App\Models\BookingEventModel;
use App\Models\BlockedDateModel;

class Booking extends BaseController
{
    public function index()
    {
        $packageModel = new PackageModel();
        $blockedModel = new BlockedDateModel();
        
        $regionModel = new \App\Models\RegionModel();
        $data['packages'] = $packageModel->findAll();
        $data['regions'] = $regionModel->where('status', 'active')->findAll();

        // Fetch blocked dates as simple array of strings
        $blocked = $blockedModel->select('date')->findAll();
        $data['blockedDates'] = array_column($blocked, 'date');
        
        return view('booking_form', $data);
    }

    public function store()
    {
        $bookingModel = new BookingModel();
        $bookingEventModel = new BookingEventModel();
        
        $rules = [
            'customer_name' => 'required',
            'customer_phone' => 'required',
            'package_id' => 'required|numeric',
            'booking_dates' => 'required', // Expecting comma separated string from Flatpickr
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please fill all required fields, including dates.');
        }

        // Process Dates
        $dateString = $this->request->getPost('booking_dates');
        $dates = explode(', ', $dateString); // Flatpickr uses ", " separator
        
        if (empty($dates)) {
            return redirect()->back()->withInput()->with('error', 'No dates selected');
        }

        // Validate Package
        $packageModel = new PackageModel();
        $priceModel = new \App\Models\PackageRegionPriceModel();
        $regionModel = new \App\Models\RegionModel();

        $package = $packageModel->find($this->request->getPost('package_id'));
        if (!$package) {
            return redirect()->back()->withInput()->with('error', 'Invalid Package');
        }

        // Region & Price Logic
        $regionId = $this->request->getPost('region_id');
        $regionName = '';
        $pricePerDay = $package['price']; // Default base price

        if($regionId) {
            $region = $regionModel->find($regionId);
            if($region) {
                $regionName = $region['name'];
                // Check for override price
                $regionalPrice = $priceModel->where('package_id', $package['id'])
                                            ->where('region_id', $regionId)
                                            ->first();
                if($regionalPrice) {
                    $pricePerDay = $regionalPrice['price'];
                }
            }
        }

        // Calculate Pricing (Price per day/event * number of dates)
        $numberOfEvents = count($dates);
        $totalAmount = $pricePerDay * $numberOfEvents;
        $advanceAmount = 3000 * $numberOfEvents; // Default 3000 per work (event)

        // Save Parent Booking
        // 'booking_date' field will store the First Date selected as primary reference
        $data = [
            'customer_name' => $this->request->getPost('customer_name'),
            'customer_email' => $this->request->getPost('customer_email'),
            'customer_phone' => $this->request->getPost('customer_phone'),
            'package_id' => $this->request->getPost('package_id'),
            'location_region' => $regionName, // Store selected region name
            'booking_date' => date('Y-m-d'), // Record date is today
            'booking_time' => $this->request->getPost('booking_time'),
            'total_amount' => $totalAmount,
            'advance_amount' => $advanceAmount,
            'status' => 'pending',
            'forecasted_balance' => $totalAmount - $advanceAmount
        ];

        if ($bookingModel->save($data)) {
            $bookingId = $bookingModel->getInsertID();
            
            // Save Event Dates
            foreach ($dates as $date) {
                $bookingEventModel->insert([
                    'booking_id' => $bookingId,
                    'event_date' => $date,
                    'status' => 'scheduled'
                ]);
            }

            return redirect()->to('/booking/success');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to save booking');
        }
    }

    public function getPrice()
    {
        $packageId = $this->request->getPost('package_id');
        $regionId = $this->request->getPost('region_id');
        $bookingDates = $this->request->getPost('booking_dates'); // Comma separated string

        $packageModel = new PackageModel();
        $priceModel = new \App\Models\PackageRegionPriceModel();

        $package = $packageModel->find($packageId);
        if (!$package) {
            return $this->response->setJSON(['error' => 'Invalid Package']);
        }

        // Base price default
        $pricePerDay = $package['price'];

        // Check for regional price override
        if ($regionId) {
            $regionalPrice = $priceModel->where('package_id', $packageId)
                                        ->where('region_id', $regionId)
                                        ->first();
            if ($regionalPrice) {
                $pricePerDay = $regionalPrice['price'];
            }
        }

        // Calculate total days
        $dayCount = 1;
        if($bookingDates) {
            $dates = explode(', ', $bookingDates);
            $dayCount = count($dates);
        }

        $totalPrice = $pricePerDay * $dayCount;
        $advanceAmount = 3000 * $dayCount; // Default 3000 per work (event)

        return $this->response->setJSON([
            'price_per_day' => (float)$pricePerDay,
            'total_price' => (float)$totalPrice,
            'advance_amount' => (float)$advanceAmount,
            'day_count' => $dayCount
        ]);
    }

    public function success()
    {
        return view('booking_success');
    }
}
