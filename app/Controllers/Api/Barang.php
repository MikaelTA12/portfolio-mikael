<?php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class Barang extends ResourceController
{
    protected $format = 'json';

    // Data contoh - nanti ganti ke MySQL, strukturnya udah sama
    private $barang = [
    ['id' => 1, 'nama' => 'Oli Yamalube', 'harga' => 45000, 'stok' => 20],
    ['id' => 2, 'nama' => 'Kampas Rem', 'harga' => 60000, 'stok' => 15],
    ['id' => 3, 'nama' => 'Ban Belakang', 'harga' => 180000, 'stok' => 8],
    ['id' => 4, 'nama' => 'Rantai Kit', 'harga' => 150000, 'stok' => 10],
    ['id' => 5, 'nama' => 'Busi', 'harga' => 25000, 'stok' => 30],
];

    // GET /api/barang - Ambil semua barang
    public function index()
    {
        return $this->respond([
            'status' => true,
            'message' => 'Data barang berhasil diambil',
            'data' => $this->barang
        ]);
    }

    // GET /api/barang/1 - Ambil 1 barang
    public function show($id = null)
    {
        foreach ($this->barang as $b) {
            if ($b['id'] == $id) {
                return $this->respond([
                    'status' => true,
                    'message' => 'Data ditemukan',
                    'data' => $b
                ]);
            }
        }
        return $this->failNotFound('Barang tidak ditemukan');
    }

    // POST /api/barang - Tambah barang
    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        if (empty($data['nama']) || empty($data['harga'])) {
            return $this->failValidationErrors('Nama dan harga wajib diisi');
        }
        $new = [
            'id' => 4,
            'nama' => $data['nama'],
            'harga' => (int)$data['harga'],
            'stok' => (int)($data['stok'] ?? 0)
        ];
        return $this->respondCreated([
            'status' => true,
            'message' => 'Barang berhasil ditambah',
            'data' => $new
        ]);
    }

    // PUT /api/barang/1 - Update barang
    public function update($id = null)
    {
        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();
        return $this->respond([
            'status' => true,
            'message' => "Barang ID $id berhasil diupdate",
            'data' => $data
        ]);
    }

    // DELETE /api/barang/1 - Hapus barang
    public function delete($id = null)
    {
        return $this->respondDeleted([
            'status' => true,
            'message' => "Barang ID $id berhasil dihapus"
        ]);
    }
}