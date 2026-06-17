<?php
// index.php

require_once 'database.php';
require_once 'Pendaftaran.php';
require_once 'pendaftaran_reguler.php';
require_once 'pendaftaran_prestasi.php';
require_once 'pendaftaran_kedinasan.php';

$daftarReguler   = PendaftaranReguler::getDaftarReguler($db);
$daftarPrestasi  = PendaftaranPrestasi::getDaftarPrestasi($db);
$daftarKedinasan = PendaftaranKedinasan::getDaftarKedinasan($db);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pendaftaran Mahasiswa Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

    <div class="max-w-7xl mx-auto px-4 py-10">
        
        <header class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight mb-2">
                Sistem Informasi Akademik
            </h1>
            <p class="text-lg text-slate-500 font-medium">
                Panel Pemantauan Data Pendaftaran Mahasiswa Baru
            </p>
            <div class="w-24 h-1 bg-indigo-600 mx-auto mt-4 rounded-full"></div>
        </header>

        <section class="mb-14">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-3 h-8 bg-blue-600 rounded-full"></div>
                <h2 class="text-2xl font-bold text-slate-800">Jalur Reguler</h2>
                <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-blue-200">
                    <?= count($daftarReguler); ?> Calon Mahasiswa
                </span>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden transition-all duration-300 hover:shadow-md">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-4 px-6">ID</th>
                                <th class="py-4 px-6">Nama Calon</th>
                                <th class="py-4 px-6">Asal Sekolah</th>
                                <th class="py-4 px-6 text-center">Nilai Ujian</th>
                                <th class="py-4 px-6">Program Studi & Lokasi</th>
                                <th class="py-4 px-6 text-right">Biaya Dasar</th>
                                <th class="py-4 px-6 text-right text-blue-700">Total Biaya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <?php if (empty($daftarReguler)): ?>
                                <tr><td colspan="7" class="py-8 text-center text-slate-400 bg-slate-50/50">Belum ada data pendaftaran untuk jalur ini.</td></tr>
                            <?php else: ?>
                                <?php foreach ($daftarReguler as $mhs): ?>
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="py-4 px-6 text-slate-400 font-mono">#<?= $mhs->getIdPendaftaran(); ?></td>
                                        <td class="py-4 px-6 font-semibold text-slate-900"><?= htmlspecialchars($mhs->getNamaCalon()); ?></td>
                                        <td class="py-4 px-6 text-slate-600"><?= htmlspecialchars($mhs->getAsalSekolah()); ?></td>
                                        <td class="py-4 px-6 text-center font-medium text-slate-700"><?= $mhs->getNilaiUjian(); ?></td>
                                        <td class="py-4 px-6 text-slate-600 italic"><?= htmlspecialchars($mhs->tampilkanInfoJalur()); ?></td>
                                        <td class="py-4 px-6 text-right text-slate-500">Rp <?= number_format($mhs->getBiayaPendaftaranDasar(), 0, ',', '.'); ?></td>
                                        <td class="py-4 px-6 text-right font-bold text-blue-600">Rp <?= number_format($mhs->hitungTotalBiaya(), 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>


        <section class="mb-14">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-3 h-8 bg-emerald-500 rounded-full"></div>
                <h2 class="text-2xl font-bold text-slate-800">Jalur Prestasi</h2>
                <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-emerald-200">
                    <?= count($daftarPrestasi); ?> Calon Mahasiswa
                </span>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden transition-all duration-300 hover:shadow-md">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-4 px-6">ID</th>
                                <th class="py-4 px-6">Nama Calon</th>
                                <th class="py-4 px-6">Asal Sekolah</th>
                                <th class="py-4 px-6 text-center">Nilai Ujian</th>
                                <th class="py-4 px-6">Kategori & Tingkat Prestasi</th>
                                <th class="py-4 px-6 text-right">Biaya Dasar</th>
                                <th class="py-4 px-6 text-right text-emerald-700">Total Biaya (Diskon)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <?php if (empty($daftarPrestasi)): ?>
                                <tr><td colspan="7" class="py-8 text-center text-slate-400 bg-slate-50/50">Belum ada data pendaftaran untuk jalur ini.</td></tr>
                            <?php else: ?>
                                <?php foreach ($daftarPrestasi as $mhs): ?>
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="py-4 px-6 text-slate-400 font-mono">#<?= $mhs->getIdPendaftaran(); ?></td>
                                        <td class="py-4 px-6 font-semibold text-slate-900"><?= htmlspecialchars($mhs->getNamaCalon()); ?></td>
                                        <td class="py-4 px-6 text-slate-600"><?= htmlspecialchars($mhs->getAsalSekolah()); ?></td>
                                        <td class="py-4 px-6 text-center font-medium text-slate-700"><?= $mhs->getNilaiUjian(); ?></td>
                                        <td class="py-4 px-6 text-slate-600 italic">
                                            <span class="inline-block bg-emerald-50 text-emerald-800 text-xs px-2 py-0.5 rounded font-medium border border-emerald-100">
                                                <?= htmlspecialchars($mhs->tampilkanInfoJalur()); ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-right text-slate-500">Rp <?= number_format($mhs->getBiayaPendaftaranDasar(), 0, ',', '.'); ?></td>
                                        <td class="py-4 px-6 text-right font-bold text-emerald-600">Rp <?= number_format($mhs->hitungTotalBiaya(), 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>


        <section class="mb-10">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-3 h-8 bg-amber-500 rounded-full"></div>
                <h2 class="text-2xl font-bold text-slate-800">Jalur Kedinasan</h2>
                <span class="bg-amber-50 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-amber-200">
                    <?= count($daftarKedinasan); ?> Calon Mahasiswa
                </span>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden transition-all duration-300 hover:shadow-md">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-4 px-6">ID</th>
                                <th class="py-4 px-6">Nama Calon</th>
                                <th class="py-4 px-6">Asal Sekolah</th>
                                <th class="py-4 px-6 text-center">Nilai Ujian</th>
                                <th class="py-4 px-6">Instansi & Dokumen SK</th>
                                <th class="py-4 px-6 text-right">Biaya Dasar</th>
                                <th class="py-4 px-6 text-right text-amber-700">Total Biaya (+25%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <?php if (empty($daftarKedinasan)): ?>
                                <tr><td colspan="7" class="py-8 text-center text-slate-400 bg-slate-50/50">Belum ada data pendaftaran untuk jalur ini.</td></tr>
                            <?php else: ?>
                                <?php foreach ($daftarKedinasan as $mhs): ?>
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="py-4 px-6 text-slate-400 font-mono">#<?= $mhs->getIdPendaftaran(); ?></td>
                                        <td class="py-4 px-6 font-semibold text-slate-900"><?= htmlspecialchars($mhs->getNamaCalon()); ?></td>
                                        <td class="py-4 px-6 text-slate-600"><?= htmlspecialchars($mhs->getAsalSekolah()); ?></td>
                                        <td class="py-4 px-6 text-center font-medium text-slate-700"><?= $mhs->getNilaiUjian(); ?></td>
                                        <td class="py-4 px-6 text-slate-600 italic text-xs"><?= htmlspecialchars($mhs->tampilkanInfoJalur()); ?></td>
                                        <td class="py-4 px-6 text-right text-slate-500">Rp <?= number_format($mhs->getBiayaPendaftaranDasar(), 0, ',', '.'); ?></td>
                                        <td class="py-4 px-6 text-right font-bold text-amber-600">Rp <?= number_format($mhs->hitungTotalBiaya(), 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </div>

</body>
</html>