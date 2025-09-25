<?php

namespace App\Controllers;

use App\Models\ExamModel;
use CodeIgniter\Controller;

class Exams extends Controller
{
    protected $examModel;

    public function __construct()
    {
        $this->examModel = new ExamModel();
        helper(['form', 'url', 'filesystem']);
    }

    public function index()
    {
        $filters = [
            'subject'    => $this->request->getGet('subject'),
            'level'      => $this->request->getGet('level'),
            'university' => $this->request->getGet('university'),
            'search'     => $this->request->getGet('search'),
        ];

        $data = [
            'exams'        => $this->examModel->getExamsWithUploader($filters),
            'subjects'     => $this->examModel->getSubjects(),
            'levels'       => $this->examModel->getLevels(),
            'universities' => $this->examModel->getUniversities(),
            'filters'      => $filters,
        ];

        return view('exams/index', $data);
    }

    public function upload()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login')->with('error', 'Vous devez être connecté pour uploader une épreuve');
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'title'      => 'required|min_length[3]|max_length[255]',
                'subject'    => 'required|max_length[100]',
                'level'      => 'required|max_length[50]',
                'year'       => 'required|integer|greater_than[1999]|less_than[2031]',
                'session'    => 'required|max_length[50]',
                'university' => 'required|max_length[255]',
                'exam_file'  => 'uploaded[exam_file]|max_size[exam_file,10240]|ext_in[exam_file,pdf,doc,docx,jpg,jpeg,png]',
            ];

            if ($this->validate($rules)) {
                $file = $this->request->getFile('exam_file');

                if ($file->isValid() && !$file->hasMoved()) {
                    // Créer le dossier uploads s'il n'existe pas
                    $uploadPath = WRITEPATH . 'uploads/exams/';
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0755, true);
                    }

                    // Générer un nom unique pour le fichier
                    $newName = $file->getRandomName();
                    
                    if ($file->move($uploadPath, $newName)) {
                        $data = [
                            'title'       => $this->request->getPost('title'),
                            'subject'     => $this->request->getPost('subject'),
                            'level'       => $this->request->getPost('level'),
                            'year'        => $this->request->getPost('year'),
                            'session'     => $this->request->getPost('session'),
                            'university'  => $this->request->getPost('university'),
                            'description' => $this->request->getPost('description'),
                            'file_name'   => $file->getClientName(),
                            'file_path'   => $uploadPath . $newName,
                            'file_size'   => $file->getSize(),
                            'uploaded_by' => session()->get('user_id'),
                        ];

                        if ($this->examModel->insert($data)) {
                            return redirect()->to('/dashboard')->with('success', 'Épreuve uploadée avec succès !');
                        } else {
                            // Supprimer le fichier en cas d'erreur
                            unlink($uploadPath . $newName);
                            return redirect()->back()->withInput()->with('error', 'Erreur lors de l\'enregistrement');
                        }
                    } else {
                        return redirect()->back()->withInput()->with('error', 'Erreur lors de l\'upload du fichier');
                    }
                } else {
                    return redirect()->back()->withInput()->with('error', 'Fichier invalide');
                }
            } else {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }

        return view('Exams/upload');
    }

    public function download($id)
    {
        $exam = $this->examModel->find($id);

        if (!$exam) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Épreuve non trouvée');
        }

        $filePath = $exam['file_path'];

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'Fichier non trouvé');
        }

        // Incrémenter le compteur de téléchargements
        $this->examModel->incrementDownloads($id);

        // Forcer le téléchargement
        return $this->response->download($filePath, null);
    }

    public function dashboard()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $filters = [
            'subject'    => $this->request->getGet('subject'),
            'level'      => $this->request->getGet('level'),
            'university' => $this->request->getGet('university'),
            'search'     => $this->request->getGet('search'),
        ];

        $data = [
            'exams'        => $this->examModel->getExamsWithUploader($filters),
            'subjects'     => $this->examModel->getSubjects(),
            'levels'       => $this->examModel->getLevels(),
            'universities' => $this->examModel->getUniversities(),
            'filters'      => $filters,
        ];

        return view('dashboard', $data);
    }
}
