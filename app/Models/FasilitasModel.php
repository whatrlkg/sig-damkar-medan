<?php

namespace App\Models;
use CodeIgniter\Model;

class FasilitasModel extends Model
{
    protected $table      = 'fasilitas';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama', 'tipe', 'alamat', 'telepon',
        'deskripsi', 'foto', 'latitude', 'longitude', 'kecamatan_id'
    ];

    public function denganKecamatan()
    {
        return $this->db->query("
            SELECT f.*,
                   k.nama as nama_kecamatan,
                   ST_AsGeoJSON(f.geom) as geojson
            FROM fasilitas f
            LEFT JOIN kecamatan k ON k.id = f.kecamatan_id
        ")->getResultArray();
    }

    public function denganFilter($kecamatan_id = null, $tipe = null)
    {
        $where = [];
        if ($kecamatan_id) $where[] = "f.kecamatan_id = $kecamatan_id";
        if ($tipe) $where[] = "f.tipe = '$tipe'";
        $whereStr = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        return $this->db->query("
            SELECT f.*,
                   k.nama as nama_kecamatan,
                   ST_AsGeoJSON(f.geom) as geojson,
                   ROUND(AVG(u.rating)::numeric, 1) as rating_rata,
                   COUNT(u.id) as jumlah_ulasan
            FROM fasilitas f
            LEFT JOIN kecamatan k ON k.id = f.kecamatan_id
            LEFT JOIN ulasan u ON u.fasilitas_id = f.id
            $whereStr
            GROUP BY f.id, k.nama
            ORDER BY f.id
        ")->getResultArray();
    }

    public function detailById($id)
    {
        return $this->db->query("
            SELECT f.*,
                   k.nama as nama_kecamatan,
                   ST_AsGeoJSON(f.geom) as geojson,
                   ROUND(AVG(u.rating)::numeric, 1) as rating_rata,
                   COUNT(u.id) as jumlah_ulasan
            FROM fasilitas f
            LEFT JOIN kecamatan k ON k.id = f.kecamatan_id
            LEFT JOIN ulasan u ON u.fasilitas_id = f.id
            WHERE f.id = $id
            GROUP BY f.id, k.nama
        ")->getRowArray();
    }

    // Query spasial ST_DWithin — cari dalam radius (meter)
    public function dalamRadius($lat, $lng, $radius = 10000)
    {
        return $this->db->query("
            SELECT f.*, k.nama as nama_kecamatan,
                   ROUND(ST_Distance(
                       f.geom::geography,
                       ST_SetSRID(ST_MakePoint($lng, $lat), 4326)::geography
                   )::numeric, 2) as jarak_meter
            FROM fasilitas f
            LEFT JOIN kecamatan k ON k.id = f.kecamatan_id
            WHERE ST_DWithin(
                f.geom::geography,
                ST_SetSRID(ST_MakePoint($lng, $lat), 4326)::geography,
                $radius
            )
            ORDER BY jarak_meter
        ")->getResultArray();
    }

    // Query spasial Nearest Neighbor
    public function terdekat($lat, $lng, $limit = 3)
    {
        return $this->db->query("
            SELECT f.*, k.nama as nama_kecamatan,
                   ROUND(ST_Distance(
                       f.geom::geography,
                       ST_SetSRID(ST_MakePoint($lng, $lat), 4326)::geography
                   )::numeric, 2) as jarak_meter
            FROM fasilitas f
            LEFT JOIN kecamatan k ON k.id = f.kecamatan_id
            ORDER BY f.geom <-> ST_SetSRID(ST_MakePoint($lng, $lat), 4326)
            LIMIT $limit
        ")->getResultArray();
    }
}