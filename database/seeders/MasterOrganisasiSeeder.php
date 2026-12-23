<?php

namespace Database\Seeders;

use App\Models\MasterBagian;
use App\Models\MasterDepartemen;
use App\Models\MasterJabatan;
use Illuminate\Database\Seeder;

class MasterOrganisasiSeeder extends Seeder
{
    public function run(): void
    {
        $departemens = [
            ['kode' => 'QCB', 'nama' => 'Quality Control (QC)', 'deskripsi' => 'Departemen Penjaminan & Pengendalian Mutu'],
            ['kode' => 'PRD', 'nama' => 'Produksi', 'deskripsi' => 'Departemen Operasional Produksi'],
            ['kode' => 'ITE', 'nama' => 'ITE', 'deskripsi' => 'Information Technology Engineering'],
        ];

        $deptMap = [];
        foreach ($departemens as $d) {
            $dept = MasterDepartemen::updateOrCreate(
                ['kode' => $d['kode']],
                [
                    'nama' => $d['nama'],
                    'deskripsi' => $d['deskripsi'],
                    'is_active' => true,
                ]
            );
            $deptMap[$d['kode']] = $dept->id;
        }

        $bagians = [
            ['dept' => 'QCB', 'kode' => 'QCRM', 'nama' => 'QC RM', 'deskripsi' => 'Raw Material Lab'],
            ['dept' => 'QCB', 'kode' => 'QCFRM', 'nama' => 'QC Field RM', 'deskripsi' => 'Sampling & Field Raw Material'],
            ['dept' => 'QCB', 'kode' => 'QCPM', 'nama' => 'QC PM', 'deskripsi' => 'Packaging Material'],
            ['dept' => 'QCB', 'kode' => 'QCRMPM', 'nama' => 'QC RMPM', 'deskripsi' => 'Raw Material & Packaging Material'],
            ['dept' => 'QCB', 'kode' => 'QCLAB', 'nama' => 'QC Lab', 'deskripsi' => 'Laboratorium Kimia & Mikro'],
            ['dept' => 'QCB', 'kode' => 'QCPRS', 'nama' => 'QC Proses', 'deskripsi' => 'QC Area Proses Masak'],
            ['dept' => 'QCB', 'kode' => 'QCRTL', 'nama' => 'QC Retail', 'deskripsi' => 'QC Filling & Finish Good Retail'],
            ['dept' => 'PRD', 'kode' => 'PRD', 'nama' => 'Produksi', 'deskripsi' => 'General Produksi'],
            ['dept' => 'ITE', 'kode' => 'ITE', 'nama' => 'ITE', 'deskripsi' => 'Information Technology'],
        ];

        foreach ($bagians as $b) {
            MasterBagian::updateOrCreate(
                ['kode' => $b['kode']],
                [
                    'departemen_id' => $deptMap[$b['dept']],
                    'nama' => $b['nama'],
                    'deskripsi' => $b['deskripsi'],
                    'is_active' => true,
                ]
            );
        }

        $jabatans = [
            ['kode' => 'DH', 'nama' => 'Head Of Department', 'legacy_role_id' => '0', 'deskripsi' => 'Kepala departemen'],
            ['kode' => 'SPV', 'nama' => 'Supervisor', 'legacy_role_id' => '1', 'deskripsi' => 'Penyelia bagian / shift'],
            ['kode' => 'FRM', 'nama' => 'Foreman', 'legacy_role_id' => '2', 'deskripsi' => 'Pengawas lini kerja'],
            ['kode' => 'AKM', 'nama' => 'Analis Kimia', 'legacy_role_id' => '3', 'deskripsi' => 'Analis laboratorium kimia'],
            ['kode' => 'AMK', 'nama' => 'Analis Mikro', 'legacy_role_id' => '4', 'deskripsi' => 'Analis laboratorium mikrobiologi'],
            ['kode' => 'ARM', 'nama' => 'Analis RM', 'legacy_role_id' => '5', 'deskripsi' => 'Analis raw material'],
            ['kode' => 'AFL', 'nama' => 'Analis Field', 'legacy_role_id' => '6', 'deskripsi' => 'Petugas sampling & inspeksi lapangan'],
            ['kode' => 'OPR', 'nama' => 'Operator', 'legacy_role_id' => '7', 'deskripsi' => 'Pelaksana teknis lapangan'],
        ];

        foreach ($jabatans as $j) {
            MasterJabatan::updateOrCreate(
                ['kode' => $j['kode']],
                [
                    'nama' => $j['nama'],
                    'legacy_role_id' => $j['legacy_role_id'],
                    'deskripsi' => $j['deskripsi'],
                    'is_active' => true,
                ]
            );
        }
    }
}
