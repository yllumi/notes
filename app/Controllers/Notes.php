<?php

namespace App\Controllers;

use App\Models\NoteModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Notes extends BaseController
{
    protected $noteModel;

    public function __construct()
    {
        $this->noteModel = new NoteModel();
    }

    /**
     * Display all notes
     */
    public function index()
    {
        $keyword = $this->request->getGet('search');
        
        if ($keyword) {
            $notes = $this->noteModel->searchNotes($keyword);
            $data['keyword'] = $keyword;
        } else {
            $notes = $this->noteModel->getAllNotes();
            $data['keyword'] = '';
        }

        $data = [
            'title' => 'Daftar Catatan',
            'notes' => $notes,
            'pager' => $this->noteModel->pager,
            'keyword' => $data['keyword'] ?? ''
        ];

        return view('notes/index', $data);
    }

    /**
     * Display a single note
     */
    public function show($id = null)
    {
        $note = $this->noteModel->getNote($id);

        if (!$note) {
            throw new PageNotFoundException('Catatan tidak ditemukan.');
        }

        $data = [
            'title' => $note['title'],
            'note' => $note
        ];

        return view('notes/show', $data);
    }

    /**
     * Display form to create new note
     */
    public function create()
    {
        $data = [
            'title' => 'Buat Catatan Baru',
            'validation' => \Config\Services::validation()
        ];

        return view('notes/create', $data);
    }

    /**
     * Store new note
     */
    public function store()
    {
        $data = [
            'title' => $this->request->getPost('title'),
            'content' => $this->request->getPost('content')
        ];

        if (!$this->noteModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->noteModel->errors());
        }

        return redirect()->to('/notes')->with('success', 'Catatan berhasil dibuat.');
    }

    /**
     * Display form to edit note
     */
    public function edit($id = null)
    {
        $note = $this->noteModel->getNote($id);

        if (!$note) {
            throw new PageNotFoundException('Catatan tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Catatan',
            'note' => $note,
            'validation' => \Config\Services::validation()
        ];

        return view('notes/edit', $data);
    }

    /**
     * Update note
     */
    public function update($id = null)
    {
        $note = $this->noteModel->getNote($id);

        if (!$note) {
            throw new PageNotFoundException('Catatan tidak ditemukan.');
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'content' => $this->request->getPost('content')
        ];

        if (!$this->noteModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->noteModel->errors());
        }

        return redirect()->to('/notes')->with('success', 'Catatan berhasil diupdate.');
    }

    /**
     * Delete note
     */
    public function delete($id = null)
    {
        $note = $this->noteModel->getNote($id);

        if (!$note) {
            throw new PageNotFoundException('Catatan tidak ditemukan.');
        }

        if ($this->noteModel->delete($id)) {
            return redirect()->to('/notes')->with('success', 'Catatan berhasil dihapus.');
        }

        return redirect()->to('/notes')->with('error', 'Gagal menghapus catatan.');
    }
}