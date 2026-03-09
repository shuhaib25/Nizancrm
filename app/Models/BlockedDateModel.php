<?php

namespace App\Models;

use CodeIgniter\Model;

class BlockedDateModel extends Model
{
    protected $table            = 'blocked_dates';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['date', 'reason'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
}
