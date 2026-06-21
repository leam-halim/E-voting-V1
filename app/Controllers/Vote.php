<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\CandidateModel;
use App\Models\VoteModel;
use App\Models\SettingModel;

class Vote extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'user') {
            return redirect()->to('/dashboard');
        }

        $candidateModel = new CandidateModel();
        $voteModel      = new VoteModel();
        $settingModel   = new SettingModel();

        // Enforce account verification
        if (session()->get('is_verified') == 0) {
            return redirect()->to('/auth/activate');
        }

        // Get scheduling settings
        $votingStart = $settingModel->getVal('voting_start', '');
        $votingEnd   = $settingModel->getVal('voting_end', '');

        $now = date('Y-m-d H:i:s');
        $votingStatus = 'active'; // active, pending, ended
        
        if (!empty($votingStart) && $now < $votingStart) {
            $votingStatus = 'pending';
        } elseif (!empty($votingEnd) && $now > $votingEnd) {
            $votingStatus = 'ended';
        }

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
            'title'         => 'E-Voting',
            'candidates'    => $candidateModel->findAll(),
            'hasVoted'      => (bool) $myVote,
            'myVote'        => $myVote,
            'myCandidate'   => $myCandidate,
            'voting_start'  => $votingStart,
            'voting_end'    => $votingEnd,
            'voting_status' => $votingStatus,
        ];

        return view('vote/index', $data);
    }

    public function store()
    {
        if (session()->get('role') !== 'user') {
            return redirect()->to('/dashboard');
        }

        // Enforce account verification
        if (session()->get('is_verified') == 0) {
            return redirect()->to('/auth/activate');
        }

        $settingModel = new SettingModel();
        $votingStart = $settingModel->getVal('voting_start', '');
        $votingEnd   = $settingModel->getVal('voting_end', '');

        $now = date('Y-m-d H:i:s');
        if (!empty($votingStart) && $now < $votingStart) {
            session()->setFlashdata('pesan', 'Gagal: Pemilihan belum dimulai.');
            return redirect()->to('/vote');
        }
        if (!empty($votingEnd) && $now > $votingEnd) {
            session()->setFlashdata('pesan', 'Gagal: Pemilihan telah berakhir.');
            return redirect()->to('/vote');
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

        session()->setFlashdata('pesan', 'Terima kasih atas suara Anda! Pilihan Anda berhasil dienkripsi dan disimpan.');
        return redirect()->to('/vote');
    }
}
