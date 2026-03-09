<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageRegionPriceModel extends Model
{
    protected $table            = 'package_region_prices';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['package_id', 'region_id', 'price'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
}
