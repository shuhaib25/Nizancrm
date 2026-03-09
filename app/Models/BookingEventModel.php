<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingEventModel extends Model
{
    protected $table            = 'booking_events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['booking_id', 'event_date', 'status'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
}
