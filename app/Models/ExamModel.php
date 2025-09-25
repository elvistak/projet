<?php

namespace App\Models;

use CodeIgniter\Model;

class ExamModel extends Model
{
    protected $table            = 'exams';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title', 'subject', 'level', 'year', 'session', 
        'university', 'file_name', 'file_path', 'file_size', 
        'uploaded_by', 'downloads', 'description'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'title'      => 'required|min_length[3]|max_length[255]',
        'subject'    => 'required|max_length[100]',
        'level'      => 'required|max_length[50]',
        'year'       => 'required|integer|greater_than[1999]|less_than[2031]',
        'session'    => 'required|max_length[50]',
        'university' => 'required|max_length[255]',
        'file_name'  => 'required|max_length[255]',
        'file_path'  => 'required|max_length[500]',
        'uploaded_by'=> 'required|integer',
    ];

    protected $validationMessages = [
        'title' => [
            'required'   => 'Le titre est requis',
            'min_length' => 'Le titre doit contenir au moins 3 caractères',
        ],
        'subject' => [
            'required' => 'La matière est requise',
        ],
        'level' => [
            'required' => 'Le niveau est requis',
        ],
        'year' => [
            'required'     => 'L\'année est requise',
            'integer'      => 'L\'année doit être un nombre',
            'greater_than' => 'L\'année doit être supérieure à 1999',
            'less_than'    => 'L\'année doit être inférieure à 2031',
        ],
    ];

    // Méthodes personnalisées
    public function getExamsWithUploader($filters = [])
    {
        $builder = $this->db->table('exams e')
                        ->select('e.*, u.name as uploader_name, u.username as uploader_username')
                        ->join('users u', 'u.id = e.uploaded_by', 'left');

        // Appliquer les filtres
        if (!empty($filters['subject'])) {
            $builder->where('e.subject', $filters['subject']);
        }
        if (!empty($filters['level'])) {
            $builder->where('e.level', $filters['level']);
        }
        if (!empty($filters['university'])) {
            $builder->where('e.university', $filters['university']);
        }
        if (!empty($filters['search'])) {
            $builder->like('e.title', $filters['search']);
        }

        return $builder->orderBy('e.created_at', 'DESC')
                    ->limit(50)
                    ->get()
                    ->getResultArray();
    }

    public function getSubjects()
    {
        return $this->distinct()
                ->select('subject')
                ->orderBy('subject', 'ASC')
                ->findColumn('subject');
    }

    public function getLevels()
    {
        return $this->distinct()
                ->select('level')
                ->orderBy('level', 'ASC')
                ->findColumn('level');
    }

    public function getUniversities()
    {
        return $this->distinct()
                ->select('university')
                ->orderBy('university', 'ASC')
                ->findColumn('university');
    }

    public function incrementDownloads($id)
    {
        return $this->set('downloads', 'downloads + 1', false)
                ->where('id', $id)
                ->update();
    }
}
