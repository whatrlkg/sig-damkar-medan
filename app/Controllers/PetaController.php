<?php

namespace App\Controllers;

use App\Models\FasilitasModel;
use App\Models\KecamatanModel;
use App\Models\UlasanModel;
use App\Models\RuteModel;

class PetaController extends BaseController
{
    public function index()
    {
        $kecamatanModel = new KecamatanModel();
        $data['kecamatan'] = $kecamatanModel->semuaDenganGeoJSON();
        return view('peta/index', $data);
    }

    // API: semua fasilitas dengan filter
    public function apiFasilitas()
    {
        $model = new FasilitasModel();
        $kec   = $this->request->getGet('kecamatan_id');
        $tipe  = $this->request->getGet('tipe');
        $data  = $model->denganFilter($kec, $tipe);
        return $this->response->setJSON($data);
    }

    // API: detail fasilitas + ulasan
    public function apiDetail($id)
    {
        $fasModel    = new FasilitasModel();
        $ulasanModel = new UlasanModel();

        $fasilitas = $fasModel->detailById($id);
        if (!$fasilitas) {
            return $this->response->setJSON(['error' => 'Not found'])->setStatusCode(404);
        }

        $ulasan = $ulasanModel->getByFasilitas($id);
        $rata   = $ulasanModel->ratingRata($id);

        return $this->response->setJSON([
            'fasilitas' => $fasilitas,
            'rating'    => $rata,
            'ulasan'    => $ulasan,
        ]);
    }

    // API: semua kecamatan + GeoJSON polygon
    public function apiKecamatan()
    {
        $model = new KecamatanModel();
        return $this->response->setJSON($model->semuaDenganGeoJSON());
    }

    // API: semua rute
    public function apiRute()
    {
        $model = new RuteModel();
        return $this->response->setJSON($model->semuaDenganKoordinat());
    }

    // API: simpan ulasan
    public function apiSimpanUlasan()
    {
        $model = new UlasanModel();
        $data  = [
            'fasilitas_id'  => $this->request->getPost('fasilitas_id'),
            'nama_pengguna' => $this->request->getPost('nama_pengguna'),
            'rating'        => $this->request->getPost('rating'),
            'komentar'      => $this->request->getPost('komentar'),
        ];
        $model->insert($data);
        return $this->response->setJSON(['success' => true]);
    }

    // API: cari fasilitas dalam radius
    public function apiRadius()
    {
        $model  = new FasilitasModel();
        $lat    = $this->request->getGet('lat');
        $lng    = $this->request->getGet('lng');
        $radius = $this->request->getGet('radius') ?? 10000;
        $data   = $model->dalamRadius($lat, $lng, $radius);
        return $this->response->setJSON($data);
    }

    // API: cari fasilitas terdekat
    public function apiTerdekat()
    {
        $model = new FasilitasModel();
        $lat   = $this->request->getGet('lat');
        $lng   = $this->request->getGet('lng');
        $data  = $model->terdekat($lat, $lng);
        return $this->response->setJSON($data);
    }
    public function landing()
{
    return view('landing');
}
}