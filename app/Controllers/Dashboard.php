<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;
use App\Models\CandidateModel;
use App\Models\VoteModel;
use App\Models\SettingModel;

class Dashboard extends BaseController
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

        $userModel      = new UserModel();
        $candidateModel = new CandidateModel();
        $voteModel      = new VoteModel();
        $settingModel   = new SettingModel();

        // Get scheduling & results visibility settings
        $votingStart = $settingModel->getVal('voting_start', '');
        $votingEnd   = $settingModel->getVal('voting_end', '');
        $showResultsSetting = $settingModel->getVal('show_results', '0');

        $now = date('Y-m-d H:i:s');
        $votingStatus = 'active'; // active, pending, ended
        
        if (!empty($votingStart) && $now < $votingStart) {
            $votingStatus = 'pending';
        } elseif (!empty($votingEnd) && $now > $votingEnd) {
            $votingStatus = 'ended';
        }

        // Determine if results should be hidden for normal users
        $hideResultsForUser = false;
        if (session()->get('role') === 'user') {
            // Hide if admin has marked "hide" and voting has not ended yet
            if ($showResultsSetting === '0' && $votingStatus !== 'ended') {
                $hideResultsForUser = true;
            }
        }

        // Vote count per candidate
        $db = \Config\Database::connect();
        $voteResults = [];
        if (!$hideResultsForUser) {
            $voteResults = $db->table('votes')
                ->select('candidates.name, COUNT(votes.id) as total')
                ->join('candidates', 'candidates.id = votes.candidate_id')
                ->groupBy('votes.candidate_id')
                ->orderBy('total', 'DESC')
                ->get()
                ->getResultArray();
        }

        $data = [
            'title'             => 'Dashboard',
            'total_users'       => $userModel->countAllResults(),
            'total_candidates'  => $candidateModel->countAllResults(),
            'total_votes'       => $voteModel->countAllResults(),
            'vote_results'      => $voteResults,
            'voting_start'      => $votingStart,
            'voting_end'        => $votingEnd,
            'show_results'      => $showResultsSetting,
            'voting_status'     => $votingStatus,
            'hide_results'      => $hideResultsForUser,
        ];

        return view('dashboard/index', $data);
    }

    public function saveSettings()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $settingModel = new SettingModel();
        
        $start = $this->request->getVar('voting_start');
        $end = $this->request->getVar('voting_end');
        $show = $this->request->getVar('show_results') ? '1' : '0';

        // Convert ISO 8601 from datetime-local input to MySQL format
        if ($start) {
            $start = date('Y-m-d H:i:s', strtotime($start));
        }
        if ($end) {
            $end = date('Y-m-d H:i:s', strtotime($end));
        }

        $settingModel->setVal('voting_start', $start ?? '');
        $settingModel->setVal('voting_end', $end ?? '');
        $settingModel->setVal('show_results', $show);

        session()->setFlashdata('pesan', 'Jadwal dan pengaturan pemilihan berhasil disimpan.');
        return redirect()->to('/dashboard');
    }

    public function downloadReport()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $db = \Config\Database::connect();
        $voteResults = $db->table('votes')
            ->select('candidates.name, COUNT(votes.id) as total')
            ->join('candidates', 'candidates.id = votes.candidate_id')
            ->groupBy('votes.candidate_id')
            ->orderBy('total', 'DESC')
            ->get()
            ->getResultArray();

        // Generate CSV file
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Laporan_Hasil_E-Voting_' . date('Ymd_His') . '.csv');
        
        $output = fopen('php://output', 'w');
        
        // Add UTF-8 BOM for Excel compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, ['LAPORAN HASIL AKHIR PEMUNGUTAN SUARA E-VOTING']);
        fputcsv($output, ['Tanggal Cetak:', date('d M Y H:i:s')]);
        fputcsv($output, []);
        fputcsv($output, ['Peringkat', 'Nama Kandidat / Paslon', 'Jumlah Suara']);
        
        $rank = 1;
        foreach ($voteResults as $row) {
            fputcsv($output, [$rank++, $row['name'], $row['total']]);
        }
        
        fclose($output);
        exit();
    }
}
