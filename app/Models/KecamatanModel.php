<?php

namespace App\Models;
use CodeIgniter\Model;

class KecamatanModel extends Model
{
    protected $table      = 'kecamatan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama', 'luas_km2', 'jumlah_penduduk', 'warna'
    ];

    public function semuaDenganGeoJSON()
    {
        return $this->db->query("
            SELECT k.*,
                   ST_AsGeoJSON(k.geom) as geojson,
                   COUNT(f.id) as jumlah_fasilitas,
                   ROUND(ST_Area(k.geom::geography)::numeric / 1000000, 2) as luas_aktual_km2
            FROM kecamatan k
            LEFT JOIN fasilitas f ON f.kecamatan_id = k.id
            GROUP BY k.id
            ORDER BY k.nama
        ")->getResultArray();
    }

    public function detailById($id)
    {
        return $this->db->query("
            SELECT k.*,
                   ST_AsGeoJSON(k.geom) as geojson,
                   COUNT(f.id) as jumlah_fasilitas,
                   ROUND(ST_Area(k.geom::geography)::numeric / 1000000, 2) as luas_aktual_km2
            FROM kecamatan k
            LEFT JOIN fasilitas f ON f.kecamatan_id = k.id
            WHERE k.id = $id
            GROUP BY k.id
        ")->getRowArray();
    }
}