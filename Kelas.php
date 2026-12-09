<?php

declare(strict_types=1);

require_once __DIR__ . '/Siswa.php';

class Kelas
{
    /** @var array<int, Siswa> */
    private array $daftarSiswa = [];

    public function __construct(
        private string $nama
    ) {
    }

    public function tambahSiswa(Siswa $siswa): void
    {
        $this->daftarSiswa[] = $siswa;
    }

    public function jumlahSiswa(): int
    {
        return count($this->daftarSiswa);
    }

    /** @return array<int, string> */
    public function daftarNama(): array
    {
        return array_map(
            static fn(Siswa $siswa): string => $siswa->getNama(),
            $this->daftarSiswa
        );
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}
