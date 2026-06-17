<?php
// PendaftaranPrestasi.php
require_once 'Pendaftaran.php';

class PendaftaranPrestasi extends Pendaftaran {
    // Properti tambahan
    private $jenisPrestasi;
    private $tingkatPrestasi;

    // Constructor untuk memetakan data dari database
    public function __construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biayaPendaftaranDasar, $jenisPrestasi, $tingkatPrestasi) {
        parent::__construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biayaPendaftaranDasar);
        $this->jenisPrestasi = $jenisPrestasi;
        $this->tingkatPrestasi = $tingkatPrestasi;
    }

    // Menggugurkan kewajiban abstract method (belum diisi logika biaya)
    public function hitungTotalBiaya() {
        return $this->biayaPendaftaranDasar - 50000; 
    }

    public function tampilkanInfoJalur() {
        return "Prestasi: {$this->jenisPrestasi} ({$this->tingkatPrestasi})"; 
    }

    // Metode Query Spesifik
    public static function getDaftarPrestasi($db) {
        $query = "SELECT id_pendaftaran, nama_calon, asal_sekolah, nilai_ujian, biaya_pendaftaran_dasar, jenis_prestasi, tingkat_prestasi 
                  FROM tabel_pendaftaran 
                  WHERE jalur_pendaftaran = 'prestasi'";
        
        $stmt = $db->query($query);
        $result = [];
        
        while ($row = $stmt->fetch()) {
            $result[] = new self(
                $row->id_pendaftaran,
                $row->nama_calon,
                $row->asal_sekolah,
                $row->nilai_ujian,
                $row->biaya_pendaftaran_dasar,
                $row->jenis_prestasi,
                $row->tingkat_prestasi
            );
        }
        return $result;
    }
}