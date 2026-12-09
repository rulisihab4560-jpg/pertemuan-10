<?php

declare(strict_types=1);

require_once __DIR__ . '/Siswa.php';
require_once __DIR__ . '/Kelas.php';

$kelas = new Kelas('TI-1B');
$kelas->tambahSiswa(new Siswa('2424032834', 'Andi'));
$kelas->tambahSiswa(new Siswa('2424032835', 'Budi'));

echo "Kelas: {$kelas->getNama()}\n";
echo "Jumlah Siswa: {$kelas->jumlahSiswa()}\n";
echo "Daftar Nama: " . implode(', ', $kelas->daftarNama()) . "\n";
