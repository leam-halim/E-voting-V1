<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\CandidateModel;

class Candidate extends BaseController
{
    protected $candidateModel;

    public function __construct()
    {
        $this->candidateModel = new CandidateModel();
    }

    public function index()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $keyword = $this->request->getVar('keyword');
        if ($keyword) {
            $candidates = $this->candidateModel->like('name', $keyword);
        } else {
            $candidates = $this->candidateModel;
        }

        $data = [
            'title' => 'Manajemen Kandidat',
            'candidates' => $candidates->paginate(5, 'candidates'),
            'pager' => $this->candidateModel->pager,
            'keyword' => $keyword
        ];

        return view('candidate/index', $data);
    }

    public function create()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title' => 'Tambah Kandidat',
            'validation' => \Config\Services::validation()
        ];

        return view('candidate/form', $data);
    }

    public function store()
    {
        if (!$this->validate([
            'name'    => 'required',
            'vision'  => 'required',
            'mission' => 'required',
            'photo'   => 'is_image[photo]|max_size[photo,2048]',
        ])) {
            return redirect()->to('/candidate/create')->withInput();
        }

        $photoName = null;
        $photoFile = $this->request->getFile('photo');
        if ($photoFile && $photoFile->isValid() && !$photoFile->hasMoved()) {
            $photoName = $photoFile->getRandomName();
            $photoFile->move(ROOTPATH . 'public/uploads/candidates', $photoName);
        }

        $this->candidateModel->save([
            'name'    => $this->request->getVar('name'),
            'vision'  => $this->request->getVar('vision'),
            'mission' => $this->request->getVar('mission'),
            'photo'   => $photoName,
        ]);

        session()->setFlashdata('pesan', 'Data berhasil ditambahkan.');
        return redirect()->to('/candidate');
    }

    public function edit($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title' => 'Ubah Kandidat',
            'validation' => \Config\Services::validation(),
            'candidate' => $this->candidateModel->find($id)
        ];

        return view('candidate/form', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'name'    => 'required',
            'vision'  => 'required',
            'mission' => 'required',
            'photo'   => 'is_image[photo]|max_size[photo,2048]',
        ])) {
            return redirect()->to('/candidate/edit/' . $id)->withInput();
        }

        $existing = $this->candidateModel->find($id);
        $photoName = $existing['photo']; // keep existing photo by default

        $photoFile = $this->request->getFile('photo');
        if ($photoFile && $photoFile->isValid() && !$photoFile->hasMoved()) {
            // Delete old photo if exists
            if ($photoName && file_exists(ROOTPATH . 'public/uploads/candidates/' . $photoName)) {
                unlink(ROOTPATH . 'public/uploads/candidates/' . $photoName);
            }
            $photoName = $photoFile->getRandomName();
            $photoFile->move(ROOTPATH . 'public/uploads/candidates', $photoName);
        }

        $this->candidateModel->save([
            'id'      => $id,
            'name'    => $this->request->getVar('name'),
            'vision'  => $this->request->getVar('vision'),
            'mission' => $this->request->getVar('mission'),
            'photo'   => $photoName,
        ]);

        session()->setFlashdata('pesan', 'Data berhasil diubah.');
        return redirect()->to('/candidate');
    }

    public function delete($id)
    {
        $candidate = $this->candidateModel->find($id);
        if ($candidate && $candidate['photo'] && file_exists(ROOTPATH . 'public/uploads/candidates/' . $candidate['photo'])) {
            unlink(ROOTPATH . 'public/uploads/candidates/' . $candidate['photo']);
        }
        $this->candidateModel->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus.');
        return redirect()->to('/candidate');
    }
}
