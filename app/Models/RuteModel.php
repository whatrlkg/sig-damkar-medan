<?php

namespace App\Models;
use CodeIgniter\Model;

class RuteModel extends Model
{
    protected $table      = 'rute';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_rute', 'dari_id', 'ke_id', 'jarak_km'
    ];

    public function semuaDenganKoordinat()
    {
        return $this->db->query("
            SELECT r.*,
                   f1.nama as dari_nama,
                   f1.latitude as dari_lat,
                   f1.longitude as dari_lng,
                   f2.nama as ke_nama,
                   f2.latitude as ke_lat,
                   f2.longitude as ke_lng,
                   ST_AsGeoJSON(r.geom) as geojson
            FROM rute r
            LEFT JOIN fasilitas f1 ON f1.id = r.dari_id
            LEFT JOIN fasilitas f2 ON f2.id = r.ke_id
            ORDER BY r.id
        ")->getResultArray();
    }
}