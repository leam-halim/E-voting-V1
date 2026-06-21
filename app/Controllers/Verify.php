<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\CandidateModel;
use App\Models\VoteModel;

class Verify extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth');
        }

        // Redirect unverified users to activation page
        if (session()->get('role') === 'user' && session()->get('is_verified') == 0) {
            return redirect()->to('/auth/activate');
        }

        $candidateModel = new CandidateModel();
        $voteModel = new VoteModel();

        $candidates = $candidateModel->findAll();
        $votes = $voteModel->findAll();

        $candidateResults = [];
        foreach ($candidates as $c) {
            $computedHash = hash('sha256', $c['name'] . $c['vision'] . $c['mission']);
            $candidateResults[] = [
                'id' => $c['id'],
                'data_type' => 'Candidate',
                'name_ref' => $c['name'],
                'stored_hash' => $c['hash_code'],
                'computed_hash' => $computedHash,
                'is_valid' => ($c['hash_code'] === $computedHash)
            ];
        }

        $voteResults = [];
        foreach ($votes as $v) {
            $computedHash = hash('sha256', $v['user_id'] . $v['candidate_id'] . $v['created_at']);
            $voteResults[] = [
                'id' => $v['id'],
                'data_type' => 'Vote',
                'name_ref' => 'User ID: ' . $v['user_id'] . ' -> Cand ID: ' . $v['candidate_id'],
                'stored_hash' => $v['hash_code'],
                'computed_hash' => $computedHash,
                'is_valid' => ($v['hash_code'] === $computedHash)
            ];
        }

        $data = [
            'title' => 'Verifikasi Integritas Data',
            'results' => array_merge($candidateResults, $voteResults)
        ];

        return view('verify/index', $data);
    }
}
