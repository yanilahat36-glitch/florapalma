<?php

namespace App\Models;

use CodeIgniter\Model;

class ZoneModel extends Model
{
    protected $table            = 'zones';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'farm_id',
        'zone_code',
        'name',
        'area_hectares',
        'tree_count',
        'status',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'farm_id'       => 'required|integer',
        'zone_code'     => 'required|max_length[50]',
        'name'          => 'required|max_length[255]',
        'area_hectares' => 'required|numeric',
        'tree_count'    => 'required|integer',
    ];

    protected array $casts = [
        'farm_id'       => 'integer',
        'area_hectares' => 'float',
        'tree_count'    => 'integer',
    ];

    // Get zones with farm details
    public function getZonesWithFarm()
    {
        return $this->select('zones.*, farms.name as farm_name, farms.location as farm_location')
                    ->join('farms', 'farms.id = zones.farm_id', 'left')
                    ->orderBy('zones.id', 'DESC')
                    ->findAll();
    }

    public function getZoneWithFarmById($id)
    {
        return $this->select('zones.*, farms.name as farm_name')
                    ->join('farms', 'farms.id = zones.farm_id', 'left')
                    ->where('zones.id', $id)
                    ->first();
    }
}
