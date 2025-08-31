<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;
use PhpParser\Node\Expr\AssignOp\Mod;
use SebastianBergmann\CodeUnit\Mapper;

class MahasiswaController extends BaseController
{
    public function index()
    {
        $keyword = $this->request->getGet("keyword");
        $mahasiswa = model(MahasiswaModel::class)->like("nama_lengkap", $keyword ?? "")->findAll();
        
        return view("mahasiswa/index", ["mahasiswa" => $mahasiswa]);
    }

    public function create() {
        return view("mahasiswa/create");
    }

    public function store() {
        $data = $this->request->getPost();
        
        $mahasiswaModel = model(MahasiswaModel::class);
        
        $mahasiswaModel->insert($data);

        return redirect()->to("/mahasiswa");
    }

    public function edit($nim) {
        $mahasiswa = model(MahasiswaModel::class)->find($nim);

        return view("mahasiswa/edit", ["mahasiswa" => $mahasiswa]);
    }

    public function update($nim) {
        $mahasiswaModel = model(MahasiswaModel::class);
        $mahasiswaModel->update($nim, $this->request->getPost());

        return redirect()->to("/mahasiswa");
    }

    public function delete($nim) {
        $mahasiswaModel = model(MahasiswaModel::class);
        $mahasiswaModel->delete($nim);

        return redirect()->to("/mahasiswa");
    }

    public function show($nim) {
          $mahasiswa = model(MahasiswaModel::class)->find($nim);

        return view("mahasiswa/detail", ["mahasiswa" => $mahasiswa]);
    }
}
