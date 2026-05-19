<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\CandidateModel;
use App\Models\VoteModel;

class Vote extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'user') {
            return redirect()->to('/dashboard');
        }

        $candidateModel = new CandidateModel();
        $voteModel      = new VoteModel();

        // Check if user already voted
        $myVote = $voteModel->where('user_id', session()->get('id'))->first();

        $myCandidate = null;
        if ($myVote) {
            // Join to get candidate details
            $db = \Config\Database::connect();
            $myCandidate = $db->table('candidates')
                ->where('id', $myVote['candidate_id'])
                ->get()
                ->getRowArray();
        }

        $data = [
            'title'       => 'E-Voting',
            'candidates'  => $candidateModel->findAll(),
            'hasVoted'    => (bool) $myVote,
            'myVote'      => $myVote,
            'myCandidate' => $myCandidate,
        ];

        return view('vote/index', $data);
    }

    public function store()
    {
        if (session()->get('role') !== 'user') {
            return redirect()->to('/dashboard');
        }

        $voteModel = new VoteModel();
        
        // Ensure user hasn't voted yet
        if ($voteModel->where('user_id', session()->get('id'))->first()) {
            session()->setFlashdata('pesan', 'Anda sudah memberikan suara.');
            return redirect()->to('/vote');
        }

        $candidateId = $this->request->getVar('candidate_id');

        if (!$candidateId) {
            session()->setFlashdata('pesan', 'Pilih kandidat terlebih dahulu.');
            return redirect()->to('/vote');
        }

        $voteModel->save([
            'user_id' => session()->get('id'),
            'candidate_id' => $candidateId
        ]);

        session()->setFlashdata('pesan', 'Terima kasih atas suara Anda!');
        return redirect()->to('/vote');
    }
}
