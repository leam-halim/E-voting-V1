<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;
use App\Models\CandidateModel;
use App\Models\VoteModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth');
        }

        $userModel      = new UserModel();
        $candidateModel = new CandidateModel();
        $voteModel      = new VoteModel();

        // Vote count per candidate
        $db = \Config\Database::connect();
        $voteResults = $db->table('votes')
            ->select('candidates.name, COUNT(votes.id) as total')
            ->join('candidates', 'candidates.id = votes.candidate_id')
            ->groupBy('votes.candidate_id')
            ->orderBy('total', 'DESC')
            ->get()
            ->getResultArray();

        $data = [
            'title'             => 'Dashboard',
            'total_users'       => $userModel->countAllResults(),
            'total_candidates'  => $candidateModel->countAllResults(),
            'total_votes'       => $voteModel->countAllResults(),
            'vote_results'      => $voteResults,
        ];

        return view('dashboard/index', $data);
    }
}
