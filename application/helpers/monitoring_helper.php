<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('get_total_gangguan')) {
    /**
     * Ambil total gangguan (12 bulan terakhir)
     * @return int
     */
    function get_total_gangguan()
    {
        $CI = &get_instance();
        $CI->load->database();

        $tglMulai = date('Y-m-d', strtotime('-12 months'));
        $CI->db->where('tanggal >=', $tglMulai);
        $CI->db->where('tutup IS NOT NULL', null, false);
        $CI->db->where('deleted_at', null);

        return $CI->db->count_all_results('gangguan');
    }
}

if (!function_exists('get_rata_pemulihan')) {
    /**
     * Ambil rata-rata lama pemulihan (12 bulan terakhir)
     * @return float
     */
    function get_rata_pemulihan()
    {
        $CI = &get_instance();
        $CI->load->database();

        $tglMulai = date('Y-m-d', strtotime('-12 months'));
        $CI->db->where('buka >=', $tglMulai);
        $CI->db->where('tutup IS NOT NULL', null, false);
        $CI->db->where('deleted_at', null);
        $query = $CI->db->get('gangguan');

        $durasiList = [];
        foreach ($query->result() as $row) {
            $start = new DateTime($row->buka);
            $end = new DateTime($row->tutup);
            $diff = $end->getTimestamp() - $start->getTimestamp();
            if ($end > $start) {
                $diff = $end->getTimestamp() - $start->getTimestamp();
                $durasiList[] = $diff / 3600;
            }
        }

        return !empty($durasiList) ? round(array_sum($durasiList) / count($durasiList), 1) : 0;
    }
}

if (!function_exists('get_gangguan_tertinggi')) {
    /**
     * Ambil bulan dengan gangguan terbanyak
     * @return array ['jumlah' => int, 'bulan' => string]
     */
    function get_gangguan_tertinggi()
    {
        $CI = &get_instance();
        $CI->load->database();


        $CI->db->where('deleted_at', null);
        $query = $CI->db->get('gangguan');
        $perBulan = [];

        foreach ($query->result() as $row) {
            $key = date('Y-m', strtotime($row->tanggal));
            if (!isset($perBulan[$key])) {
                $perBulan[$key] = 0;
            }
            $perBulan[$key]++;
        }

        if (empty($perBulan)) {
            return ['jumlah' => 0, 'bulan' => '-'];
        }

        arsort($perBulan);
        $topKey = key($perBulan);

        return (object) [
            'jumlah' => $perBulan[$topKey],
            'bulan'  => date('F Y', strtotime($topKey . '-01'))
        ];
    }
}

if (!function_exists('get_gangguan_terlama')) {
    /**
     * Ambil gangguan dengan durasi terlama
     * @return array ['durasi' => float, 'tanggal' => string]
     */
    function get_gangguan_terlama()
    {
        $CI = &get_instance();
        $CI->load->database();

        $CI->db->where('tutup IS NOT NULL', null, false);
        $CI->db->where('deleted_at', null);
        $query = $CI->db->get('gangguan');

        $maxDurasi = 0;
        $tanggalTerlama = '-';

        foreach ($query->result() as $row) {
            $start = new DateTime($row->buka);
            $end = new DateTime($row->tutup);
            $diff = ($end->getTimestamp() - $start->getTimestamp()) / 3600;

            if ($diff > $maxDurasi) {
                $maxDurasi = $diff;
                $tanggalTerlama = date('d F Y', strtotime($row->tanggal));
            }
        }

        return (object) [
            'durasi'  => round($maxDurasi, 1),
            'tanggal' => $tanggalTerlama
        ];
    }

    if (!function_exists('tren_pemulihan')) {
        /**
         * Hitung rata-rata waktu pemulihan per bulan (12 bulan terakhir)
         * @param object $ci
         * @return array
         */
        function tren_pemulihan($ci)
        {
            // Pastikan model dimuat
            $ci->load->database();

            $result = [];
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

            foreach (range(1, 12) as $month) {
                $year = date('Y');
                $query = $ci->db->select("
                        AVG(TIMESTAMPDIFF(SECOND, buka, tutup)/3600) AS avg_hours
                    ")
                    ->from('gangguan')
                    ->where('MONTH(tutup)', $month)
                    ->where('YEAR(tanggal)', $year)
                    ->where('tutup IS NOT NULL', null, false)
                    ->where('deleted_at', null)
                    ->get()
                    ->row();

                $avg = $query->avg_hours ? round($query->avg_hours, 1) : 0;
                $result[] = $avg;
            }

            return [
                'labels' => $months,
                'data'   => $result
            ];
        }
    }
}
