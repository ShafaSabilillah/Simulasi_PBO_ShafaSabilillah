<?php
// PendaftaranKedinasan.php
require_once 'Pendaftaran.php';

class PendaftaranKedinasan extends Pendaftaran {
    // Properti tambahan
    private $skIkatanDinas;
    private $instansiSponsor;

    // Constructor untuk memetakan data dari database
    public function __construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biayaPendaftaranDasar, $skIkatanDinas, $instansiSponsor) {
        parent::__construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biayaPendaftaranDasar);
        $this->skIkatanDinas = $skIkatanDinas;
        $this->instansiSponsor = $instansiSponsor;
    }

    // Menggugurkan kewajiban abstract method (belum diisi logika biaya)
    public function hitungTotalBiaya() {
        return $this->biayaPendaftaranDasar * 1.25; 
    }

    public function tampilkanInfoJalur() {
        return "Instansi: {$this->instansiSponsor} | No SK: {$this->skIkatanDinas}"; 
    }

    // Metode Query Spesifik
    public static function getDaftarKedinasan($db) {
        $query = "SELECT id_pendaftaran, nama_calon, asal_sekolah, nilai_ujian, biaya_pendaftaran_dasar, sk_ikatan_dinas, instansi_sponsor 
                  FROM tabel_pendaftaran 
                  WHERE jalur_pendaftaran = 'kedinasan'";
        
        $stmt = $db->query($query);
        $result = [];
        
        while ($row = $stmt->fetch()) {
            $result[] = new self(
                $row->id_pendaftaran,
                $row->nama_calon,
                $row->asal_sekolah,
                $row->nilai_ujian,
                $row->biaya_pendaftaran_dasar,
                $row->sk_ikatan_dinas,
                $row->instansi_sponsor
            );
        }
        return $result;
    }
}