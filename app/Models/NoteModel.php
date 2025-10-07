<?php

namespace App\Models;

use CodeIgniter\Model;

class NoteModel extends Model
{
    protected $table = 'notes';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['title', 'content'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'title' => 'required|max_length[255]',
        'content' => 'permit_empty'
    ];
    protected $validationMessages = [
        'title' => [
            'required' => 'Judul catatan harus diisi.',
            'max_length' => 'Judul catatan maksimal 255 karakter.'
        ]
    ];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Get all notes with pagination
     */
    public function getAllNotes($limit = 10)
    {
        return $this->orderBy('created_at', 'DESC')->paginate($limit);
    }

    /**
     * Get a single note by ID
     */
    public function getNote($id)
    {
        return $this->where('id', $id)->first();
    }

    /**
     * Search notes by title or content
     */
    public function searchNotes($keyword, $limit = 10)
    {
        return $this->like('title', $keyword)
                    ->orLike('content', $keyword)
                    ->orderBy('created_at', 'DESC')
                    ->paginate($limit);
    }
}