<?php

namespace App\Models;
use CodeIgniter\Model;

class UlasanModel extends Model
{
    protected $table      = 'ulasan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'fasilitas_id', 'nama_pengguna', 'rating', 'komentar'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    public function getByFasilitas($fasilitas_id)
    {
        return $this->db->query("
            SELECT *
            FROM ulasan
            WHERE fasilitas_id = $fasilitas_id
            ORDER BY created_at DESC
        ")->getResultArray();
    }

    public function ratingRata($fasilitas_id)
    {
        $result = $this->db->query("
            SELECT ROUND(AVG(rating)::numeric, 1) as rata
            FROM ulasan
            WHERE fasilitas_id = $fasilitas_id
        ")->getRowArray();

        return $result['rata'] ?? 0;
    }
}