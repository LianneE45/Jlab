<?php

namespace Database\Seeders;

use App\Models\AlamatIp;
use App\Models\InsidenJaringan;
use App\Models\PerangkatJaringan;
use App\Models\RiwayatPemeriksaan;
use App\Models\Topologi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan data simulasi lama agar struktur topologi benar-benar rapi
        Schema::disableForeignKeyConstraints();
        RiwayatPemeriksaan::truncate();
        InsidenJaringan::truncate();
        Topologi::truncate();
        AlamatIp::truncate();
        PerangkatJaringan::truncate();
        Schema::enableForeignKeyConstraints();

        // Akun Administrator
        User::updateOrCreate(
            ['email' => 'admin@jlab.ac.id'],
            ['name' => 'Admin Lab Jaringan', 'password' => Hash::make('admin123')]
        );

        // ==========================================
        // 1. PUSAT UTAMA (RUANG KAPRODI)
        // ==========================================
        $routerUtama = PerangkatJaringan::create([
            'kode_perangkat' => 'RTR-CORE-01',
            'nama_perangkat' => 'Router Utama',
            'jenis_perangkat' => 'Router',
            'merek_model' => 'MikroTik CCR2004-16G-2S+',
            'lokasi' => 'Rak Server Utama - Ruang Kaprodi',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Normal',
            'catatan_konfigurasi' => "[22/11/2026 23:00] Konfigurasi awal:\nGateway utama 10.10.0.1/16, manajemen bandwidth & routing antar-VLAN Ruang Kelas (VLAN 10) dan Laboratorium (VLAN 20, 30, 40).",
        ]);

        $coreSwitch = PerangkatJaringan::create([
            'kode_perangkat' => 'SW-CORE-01',
            'nama_perangkat' => 'Core Switch Utama',
            'jenis_perangkat' => 'Switch',
            'merek_model' => 'Cisco Catalyst 9200L-24T',
            'lokasi' => 'Rak Server Utama - Ruang Kaprodi',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Normal',
            'catatan_konfigurasi' => "[22/11/2026 23:02] Konfigurasi awal:\nCore distribution switch menuju Access Point ruang kelas IT 1-3 dan Switch 3 Laboratorium.",
        ]);

        // ==========================================
        // 2. RUANG KELAS (IT 1, IT 2, IT 3 - HANYA ACCESS POINT)
        // ==========================================
        $apIt1 = PerangkatJaringan::create([
            'kode_perangkat' => 'AP-IT1-01',
            'nama_perangkat' => 'AP Ruang Kelas IT 1',
            'jenis_perangkat' => 'Access Point',
            'merek_model' => 'UniFi U6 Lite',
            'lokasi' => 'Ruang Kelas IT 1',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Normal',
            'catatan_konfigurasi' => "[22/11/2026 23:05] Konfigurasi awal:\nSSID: Kelas_IT1 (VLAN 10), mode Bridge.",
        ]);

        $apIt2 = PerangkatJaringan::create([
            'kode_perangkat' => 'AP-IT2-01',
            'nama_perangkat' => 'AP Ruang Kelas IT 2',
            'jenis_perangkat' => 'Access Point',
            'merek_model' => 'UniFi U6 Lite',
            'lokasi' => 'Ruang Kelas IT 2',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Gangguan Layanan',
            'catatan_konfigurasi' => "[22/11/2026 23:06] Konfigurasi awal:\nSSID: Kelas_IT2 (VLAN 10), mode Bridge.",
        ]);

        $apIt3 = PerangkatJaringan::create([
            'kode_perangkat' => 'AP-IT3-01',
            'nama_perangkat' => 'AP Ruang Kelas IT 3',
            'jenis_perangkat' => 'Access Point',
            'merek_model' => 'UniFi U6 Lite',
            'lokasi' => 'Ruang Kelas IT 3',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Normal',
            'catatan_konfigurasi' => "[22/11/2026 23:07] Konfigurasi awal:\nSSID: Kelas_IT3 (VLAN 10), mode Bridge.",
        ]);

        // ==========================================
        // 3. LABORATORIUM AI
        // ==========================================
        $swAi = PerangkatJaringan::create([
            'kode_perangkat' => 'SW-LAB-AI',
            'nama_perangkat' => 'Switch Distribusi Lab AI',
            'jenis_perangkat' => 'Switch',
            'merek_model' => 'Cisco Catalyst 2960-24TT',
            'lokasi' => 'Laboratorium AI',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Normal',
            'catatan_konfigurasi' => "[22/11/2026 23:10] Konfigurasi awal:\nVLAN 20 - Lab Kecerdasan Buatan, uplink 1 Gbps ke Core Switch Utama.",
        ]);

        $srvAi = PerangkatJaringan::create([
            'kode_perangkat' => 'SRV-AI-01',
            'nama_perangkat' => 'Server Komputasi GPU AI',
            'jenis_perangkat' => 'Server',
            'merek_model' => 'Dell PowerEdge R750xa',
            'lokasi' => 'Laboratorium AI',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Normal',
            'catatan_konfigurasi' => "[22/11/2026 23:11] Konfigurasi awal:\nUbuntu Server + JupyterHub & CUDA untuk training model machine learning.",
        ]);

        $pcAi = PerangkatJaringan::create([
            'kode_perangkat' => 'PC-AI-01',
            'nama_perangkat' => 'PC Workstation AI 01',
            'jenis_perangkat' => 'PC',
            'merek_model' => 'Lenovo ThinkStation P3',
            'lokasi' => 'Laboratorium AI',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Normal',
            'catatan_konfigurasi' => "[22/11/2026 23:12] Konfigurasi awal:\nPython, TensorFlow, PyTorch terpasang.",
        ]);

        // ==========================================
        // 4. LABORATORIUM JARINGAN
        // ==========================================
        $swJar = PerangkatJaringan::create([
            'kode_perangkat' => 'SW-LAB-JAR',
            'nama_perangkat' => 'Switch Distribusi Lab Jaringan',
            'jenis_perangkat' => 'Switch',
            'merek_model' => 'MikroTik CSS326-24G-2S+',
            'lokasi' => 'Laboratorium Jaringan',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Normal',
            'catatan_konfigurasi' => "[22/11/2026 23:15] Konfigurasi awal:\nVLAN 30 - Lab Jaringan Komputer & Trunking Praktikum.",
        ]);

        $rtrJar = PerangkatJaringan::create([
            'kode_perangkat' => 'RTR-JAR-01',
            'nama_perangkat' => 'Router Praktikum MikroTik',
            'jenis_perangkat' => 'Router',
            'merek_model' => 'MikroTik RB750Gr3',
            'lokasi' => 'Laboratorium Jaringan',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Normal',
            'catatan_konfigurasi' => "[22/11/2026 23:16] Konfigurasi awal:\nRouter praktikum routing statis, OSPF, dan Hotspot.",
        ]);

        $pcJar = PerangkatJaringan::create([
            'kode_perangkat' => 'PC-JAR-01',
            'nama_perangkat' => 'PC Praktikum Jaringan 01',
            'jenis_perangkat' => 'PC',
            'merek_model' => 'ASUS ExpertCenter D5',
            'lokasi' => 'Laboratorium Jaringan',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Normal',
            'catatan_konfigurasi' => "[22/11/2026 23:17] Konfigurasi awal:\nWinBox, Cisco Packet Tracer, Wireshark.",
        ]);

        // ==========================================
        // 5. LABORATORIUM RPL
        // ==========================================
        $swRpl = PerangkatJaringan::create([
            'kode_perangkat' => 'SW-LAB-RPL',
            'nama_perangkat' => 'Switch Distribusi Lab RPL',
            'jenis_perangkat' => 'Switch',
            'merek_model' => 'TP-Link TL-SG3428',
            'lokasi' => 'Laboratorium RPL',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Normal',
            'catatan_konfigurasi' => "[22/11/2026 23:20] Konfigurasi awal:\nVLAN 40 - Lab Rekayasa Perangkat Lunak.",
        ]);

        $pcRpl1 = PerangkatJaringan::create([
            'kode_perangkat' => 'PC-RPL-01',
            'nama_perangkat' => 'PC Developer RPL 01',
            'jenis_perangkat' => 'PC',
            'merek_model' => 'Lenovo ThinkCentre M70q',
            'lokasi' => 'Laboratorium RPL',
            'status_konektivitas' => 'Online',
            'status_fungsi' => 'Normal',
            'catatan_konfigurasi' => "[22/11/2026 23:21] Konfigurasi awal:\nVS Code, Laragon, Docker, Git.",
        ]);

        $pcRpl2 = PerangkatJaringan::create([
            'kode_perangkat' => 'PC-RPL-02',
            'nama_perangkat' => 'PC Developer RPL 02',
            'jenis_perangkat' => 'PC',
            'merek_model' => 'Lenovo ThinkCentre M70q',
            'lokasi' => 'Laboratorium RPL',
            'status_konektivitas' => 'Offline',
            'status_fungsi' => 'Maintenance',
            'catatan_konfigurasi' => "[22/11/2026 23:22] Konfigurasi awal:\nSedang pembaruan OS dan instalasi SDK.",
        ]);

        // ==========================================
        // ALOKASI ALAMAT IP (TERSEGMENTASI PER VLAN)
        // ==========================================
        $ips = [
            ['ip' => '10.10.0.1',   'id' => $routerUtama->id, 'vlan' => 'Core Backbone',       'mac' => '48:8F:5A:00:01:01', 'status' => 'Terpakai', 'ket' => 'Gateway Utama'],
            ['ip' => '10.10.0.2',   'id' => $coreSwitch->id,  'vlan' => 'Core Backbone',       'mac' => '00:1B:54:00:01:02', 'status' => 'Terpakai', 'ket' => 'Management Core Switch'],
            ['ip' => '10.10.10.11', 'id' => $apIt1->id,       'vlan' => 'VLAN 10 - Kelas IT',  'mac' => '74:83:C2:10:01:11', 'status' => 'Terpakai', 'ket' => 'Access Point Ruang IT 1'],
            ['ip' => '10.10.10.12', 'id' => $apIt2->id,       'vlan' => 'VLAN 10 - Kelas IT',  'mac' => '74:83:C2:10:01:12', 'status' => 'Terpakai', 'ket' => 'Access Point Ruang IT 2'],
            ['ip' => '10.10.10.13', 'id' => $apIt3->id,       'vlan' => 'VLAN 10 - Kelas IT',  'mac' => '74:83:C2:10:01:13', 'status' => 'Terpakai', 'ket' => 'Access Point Ruang IT 3'],
            ['ip' => '10.10.20.1',  'id' => $swAi->id,        'vlan' => 'VLAN 20 - Lab AI',    'mac' => '00:1B:54:20:02:01', 'status' => 'Terpakai', 'ket' => 'Switch Lab AI'],
            ['ip' => '10.10.20.10', 'id' => $srvAi->id,       'vlan' => 'VLAN 20 - Lab AI',    'mac' => 'D4:BE:D9:20:02:10', 'status' => 'Terpakai', 'ket' => 'Server GPU Lab AI'],
            ['ip' => '10.10.20.21', 'id' => $pcAi->id,        'vlan' => 'VLAN 20 - Lab AI',    'mac' => '98:FA:9B:20:02:21', 'status' => 'Terpakai', 'ket' => 'Workstation Lab AI 01'],
            ['ip' => '10.10.30.1',  'id' => $swJar->id,       'vlan' => 'VLAN 30 - Lab Jar',   'mac' => '48:8F:5A:30:03:01', 'status' => 'Terpakai', 'ket' => 'Switch Lab Jaringan'],
            ['ip' => '10.10.30.2',  'id' => $rtrJar->id,      'vlan' => 'VLAN 30 - Lab Jar',   'mac' => '48:8F:5A:30:03:02', 'status' => 'Terpakai', 'ket' => 'Router Praktikum MikroTik'],
            ['ip' => '10.10.30.21', 'id' => $pcJar->id,       'vlan' => 'VLAN 30 - Lab Jar',   'mac' => 'B0:6E:BF:30:03:21', 'status' => 'Terpakai', 'ket' => 'PC Praktikum Jaringan 01'],
            ['ip' => '10.10.40.1',  'id' => $swRpl->id,       'vlan' => 'VLAN 40 - Lab RPL',   'mac' => '50:C7:BF:40:04:01', 'status' => 'Terpakai', 'ket' => 'Switch Lab RPL'],
            ['ip' => '10.10.40.21', 'id' => $pcRpl1->id,      'vlan' => 'VLAN 40 - Lab RPL',   'mac' => '98:FA:9B:40:04:21', 'status' => 'Terpakai', 'ket' => 'PC Developer RPL 01'],
            ['ip' => '10.10.40.22', 'id' => $pcRpl2->id,      'vlan' => 'VLAN 40 - Lab RPL',   'mac' => '98:FA:9B:40:04:22', 'status' => 'Terpakai', 'ket' => 'PC Developer RPL 02'],
            ['ip' => '10.10.40.50', 'id' => null,             'vlan' => 'VLAN 40 - Lab RPL',   'mac' => null,                'status' => 'Tersedia', 'ket' => 'IP Cadangan Lab RPL'],
        ];

        foreach ($ips as $row) {
            AlamatIp::create([
                'perangkat_id' => $row['id'],
                'ip_address' => $row['ip'],
                'subnet_mask' => '255.255.255.0',
                'vlan_segmen' => $row['vlan'],
                'mac_address' => $row['mac'],
                'status_ip' => $row['status'],
                'keterangan' => $row['ket'],
            ]);
        }

        // ==========================================
        // TOPOLOGI POHON (CORE -> KELAS IT 1-3 & 3 LAB)
        // ==========================================
        $links = [
            // Pusat Utama
            ['segmen' => 'Core Backbone Utama',     'asal' => $routerUtama->id, 'p_asal' => 'sfp-sfpplus1', 'tujuan' => $coreSwitch->id, 'p_tujuan' => 'Te1/1/1',  'media' => 'Fiber Optic', 'bw' => '10 Gbps', 'status' => 'Up'],

            // Distribusi ke 3 Ruang Kelas (Hanya Access Point)
            ['segmen' => 'Segmen Kelas IT 1',       'asal' => $coreSwitch->id,  'p_asal' => 'Gi1/0/1',      'tujuan' => $apIt1->id,      'p_tujuan' => 'eth0',     'media' => 'UTP Cat6',    'bw' => '1 Gbps',  'status' => 'Up'],
            ['segmen' => 'Segmen Kelas IT 2',       'asal' => $coreSwitch->id,  'p_asal' => 'Gi1/0/2',      'tujuan' => $apIt2->id,      'p_tujuan' => 'eth0',     'media' => 'UTP Cat6',    'bw' => '1 Gbps',  'status' => 'Up'],
            ['segmen' => 'Segmen Kelas IT 3',       'asal' => $coreSwitch->id,  'p_asal' => 'Gi1/0/3',      'tujuan' => $apIt3->id,      'p_tujuan' => 'eth0',     'media' => 'UTP Cat6',    'bw' => '1 Gbps',  'status' => 'Up'],

            // Distribusi ke 3 Switch Laboratorium
            ['segmen' => 'Uplink Lab AI',           'asal' => $coreSwitch->id,  'p_asal' => 'Gi1/0/10',     'tujuan' => $swAi->id,       'p_tujuan' => 'Gi0/1',    'media' => 'Fiber Optic', 'bw' => '1 Gbps',  'status' => 'Up'],
            ['segmen' => 'Uplink Lab Jaringan',     'asal' => $coreSwitch->id,  'p_asal' => 'Gi1/0/11',     'tujuan' => $swJar->id,      'p_tujuan' => 'sfp1',     'media' => 'Fiber Optic', 'bw' => '1 Gbps',  'status' => 'Up'],
            ['segmen' => 'Uplink Lab RPL',          'asal' => $coreSwitch->id,  'p_asal' => 'Gi1/0/12',     'tujuan' => $swRpl->id,      'p_tujuan' => 'Port 25',  'media' => 'Fiber Optic', 'bw' => '1 Gbps',  'status' => 'Up'],

            // Perangkat di dalam Lab AI
            ['segmen' => 'Koneksi Server AI',       'asal' => $swAi->id,        'p_asal' => 'Gi0/2',        'tujuan' => $srvAi->id,      'p_tujuan' => 'eno1',     'media' => 'UTP Cat6',    'bw' => '1 Gbps',  'status' => 'Up'],
            ['segmen' => 'Koneksi PC AI 01',        'asal' => $swAi->id,        'p_asal' => 'Fa0/5',        'tujuan' => $pcAi->id,       'p_tujuan' => 'NIC-1',    'media' => 'UTP Cat6',    'bw' => '1 Gbps',  'status' => 'Up'],

            // Perangkat di dalam Lab Jaringan
            ['segmen' => 'Koneksi Router Lab Jar',  'asal' => $swJar->id,       'p_asal' => 'ether1',       'tujuan' => $rtrJar->id,     'p_tujuan' => 'ether1',   'media' => 'UTP Cat5e',   'bw' => '100 Mbps','status' => 'Up'],
            ['segmen' => 'Koneksi PC Lab Jar 01',   'asal' => $swJar->id,       'p_asal' => 'ether2',       'tujuan' => $pcJar->id,      'p_tujuan' => 'NIC-1',    'media' => 'UTP Cat5e',   'bw' => '100 Mbps','status' => 'Up'],

            // Perangkat di dalam Lab RPL
            ['segmen' => 'Koneksi PC RPL 01',       'asal' => $swRpl->id,       'p_asal' => 'Port 1',       'tujuan' => $pcRpl1->id,     'p_tujuan' => 'NIC-1',    'media' => 'UTP Cat6',    'bw' => '1 Gbps',  'status' => 'Up'],
            ['segmen' => 'Koneksi PC RPL 02',       'asal' => $swRpl->id,       'p_asal' => 'Port 2',       'tujuan' => $pcRpl2->id,     'p_tujuan' => 'NIC-1',    'media' => 'UTP Cat6',    'bw' => '1 Gbps',  'status' => 'Down'],
        ];

        foreach ($links as $l) {
            Topologi::create([
                'nama_segmen' => $l['segmen'],
                'perangkat_asal_id' => $l['asal'],
                'port_asal' => $l['p_asal'],
                'perangkat_tujuan_id' => $l['tujuan'],
                'port_tujuan' => $l['p_tujuan'],
                'media_koneksi' => $l['media'],
                'bandwidth' => $l['bw'],
                'status_link' => $l['status'],
            ]);
        }

        // ==========================================
        // INSIDEN & RIWAYAT PEMERIKSAAN
        // ==========================================
        InsidenJaringan::create([
            'kode_tiket' => 'INC-2026-001',
            'perangkat_id' => $apIt2->id,
            'judul_gangguan' => 'SSID Wi-Fi Ruang Kelas IT 2 tidak memancarkan sinyal meski perangkat Online',
            'deskripsi_gangguan' => 'AP Ruang Kelas IT 2 merespons ping ke 10.10.10.12 namun radio wireless tidak muncul di perangkat mahasiswa.',
            'tingkat_keparahan' => 'High',
            'status_insiden' => 'In Progress',
            'tindakan_pemulihan' => 'Re-provisioning channel radio pada UniFi Controller.',
            'waktu_kejadian' => now()->subHours(2),
        ]);

        RiwayatPemeriksaan::create([
            'perangkat_id' => $routerUtama->id,
            'ip_diperiksa' => '10.10.0.1',
            'status_hasil' => 'Reachable',
            'waktu_respon_ms' => 1,
            'catatan_pemeriksaan' => 'Router Utama aktif normal.',
            'waktu_periksa' => now()->subMinutes(15),
        ]);

        RiwayatPemeriksaan::create([
            'perangkat_id' => $pcRpl2->id,
            'ip_diperiksa' => '10.10.40.22',
            'status_hasil' => 'Unreachable',
            'waktu_respon_ms' => null,
            'catatan_pemeriksaan' => 'PC Developer RPL 02 sedang dimatikan untuk maintenance.',
            'waktu_periksa' => now()->subMinutes(5),
        ]);
    }
}