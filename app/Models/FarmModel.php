<?php

namespace App\Models;

use CodeIgniter\Model;

class FarmModel extends Model
{
    protected $table            = 'farms';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'name',
        'location',
        'area_hectares',
        'established_date',
        'notes',
        'status',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name'          => 'required|min_length[3]|max_length[255]',
        'location'      => 'required|max_length[255]',
        'area_hectares' => 'required|numeric',
    ];

    protected array $casts = [
        'area_hectares' => 'float',
    ];

    // Helper: Total Kebun
    public function getTotalFarms()
    {
        return $this->countAllResults();
    }

    // Helper: Total Luas Lahan (Hektar)
    public function getTotalAreaHectares()
    {
        $builder = $this->builder();
        $builder->selectSum('area_hectares');
        $query = $builder->get();
        $row = $query->getRow();
        return $row ? (float) ($row->area_hectares ?? 0) : 0;
    }
}
