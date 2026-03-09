<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table            = 'bookings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'customer_name',
        'customer_email',
        'customer_phone',
        'package_id',
        'booking_date',
        'booking_time',
        'total_amount',
        'advance_amount',
        'status',
        'location_region',
        'addon_services',
        'checklist_completed',
        'forecasted_balance',
        'travel_time', 'required_room', 'mode_of_travel', 'outfit_details',
        'staff_needs', 'location_map_url', 'start_time', 'completion_time',
        'secondary_phone', 'poc_name', 'travel_driver', 'capture_staff',
        'crm_remarks', 'content_required'
    ];

    protected $useTimestamps = true; // Created at
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}
