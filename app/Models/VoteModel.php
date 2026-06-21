<?php

namespace App\Models;

use CodeIgniter\Model;

class VoteModel extends Model
{
    protected $table            = 'votes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'candidate_id', 'hash_code'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = false;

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
    protected $beforeUpdate   = []; // Votes are usually not updated, but we'll leave it empty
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

        $userId = $data['data']['user_id'] ?? '';
        $candidateId = $data['data']['candidate_id'] ?? '';
        $createdAt = date('Y-m-d H:i:s'); 

        $data['data']['hash_code'] = hash('sha256', $userId . $candidateId . $createdAt);
        $data['data']['created_at'] = $createdAt;
        $data['data']['updated_at'] = $createdAt;

        return $data;
    }
}
