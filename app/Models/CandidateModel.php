<?php

namespace App\Models;

use CodeIgniter\Model;

class CandidateModel extends Model
{
    protected $table            = 'candidates';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'vision', 'mission', 'photo', 'hash_code'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = false; // We want to force hash update if data changes

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['generateHash'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = ['generateHash'];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    protected function generateHash(array $data)
    {
        if (!isset($data['data'])) {
            return $data;
        }

        $name = $data['data']['name'] ?? '';
        $vision = $data['data']['vision'] ?? '';
        $mission = $data['data']['mission'] ?? '';

        // If it's an update, fetch missing data from db
        if (isset($data['id']) && (empty($name) || empty($vision) || empty($mission))) {
            $id = is_array($data['id']) ? $data['id'][0] : $data['id'];
            $existing = $this->db->table($this->table)->where($this->primaryKey, $id)->get()->getRowArray();
            if ($existing) {
                $name = $data['data']['name'] ?? $existing['name'];
                $vision = $data['data']['vision'] ?? $existing['vision'];
                $mission = $data['data']['mission'] ?? $existing['mission'];
            }
        }

        $data['data']['hash_code'] = hash('sha256', $name . $vision . $mission);

        return $data;
    }
}
