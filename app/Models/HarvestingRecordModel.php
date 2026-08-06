<?php

namespace App\Models;

use CodeIgniter\Model;

class HarvestingRecordModel extends Model
{
    protected $table            = 'harvesting_records';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'farm_id',
        'zone_id',
        'harvest_date',
        'weight_harvested_kg',
        'bunches_harvested',
        'notes',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'farm_id'             => 'required|integer',
        'zone_id'             => 'required|integer',
        'harvest_date'        => 'required|valid_date[Y-m-d]',
        'weight_harvested_kg' => 'required|numeric',
    ];

    protected array $casts = [
        'farm_id'             => 'integer',
        'zone_id'             => 'integer',
        'weight_harvested_kg' => 'float',
        'bunches_harvested'   => 'integer',
    ];

    // Get panen with details kebun & blok
    public function getHarvestsWithDetails()
    {
        return $this->select('harvesting_records.*, farms.name as farm_name, zones.name as zone_name, zones.zone_code')
                    ->join('farms', 'farms.id = harvesting_records.farm_id', 'left')
                    ->join('zones', 'zones.id = harvesting_records.zone_id', 'left')
                    ->orderBy('harvesting_records.harvest_date', 'DESC')
                    ->findAll();
    }

    public function getHarvestWithDetailsById($id)
    {
        return $this->select('harvesting_records.*, farms.name as farm_name, zones.name as zone_name, zones.zone_code')
                    ->join('farms', 'farms.id = harvesting_records.farm_id', 'left')
                    ->join('zones', 'zones.id = harvesting_records.zone_id', 'left')
                    ->where('harvesting_records.id', $id)
                    ->first();
    }

    // Helper: Total Produksi Bulan Ini (Kg) - Standar ANSI SQL Lintas Database
    public function getTotalProductionThisMonth()
    {
        $firstDay = date('Y-m-01');
        $lastDay  = date('Y-m-t');

        $builder = $this->builder();
        $builder->selectSum('weight_harvested_kg');
        $builder->where('harvest_date >=', $firstDay);
        $builder->where('harvest_date <=', $lastDay);
        $query = $builder->get();
        $row = $query->getRow();

        return $row ? (float) ($row->weight_harvested_kg ?? 0) : 0;
    }

    // Helper: Data Grafik Produksi per Bulan / Tanggal untuk Chart.js (Dual Support MySQL & SQLite3)
    public function getMonthlyHarvestChartData()
    {
        $dbDriver = strtolower($this->db->DBDriver ?? 'mysqli');
        $builder  = $this->builder();

        if ($dbDriver === 'sqlite3') {
            $builder->select("strftime('%d/%m', harvest_date) as label_date, SUM(weight_harvested_kg) as total_kg");
        } else {
            $builder->select("DATE_FORMAT(harvest_date, '%d %b') as label_date, SUM(weight_harvested_kg) as total_kg");
        }

        $builder->groupBy("harvest_date");
        $builder->orderBy("harvest_date", "ASC");
        $builder->limit(10);
        $query = $builder->get();

        return $query->getResultArray();
    }
}
