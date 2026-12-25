<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

//untuk menghilangkan tanda , pada number
if (! function_exists('replacecoma')) {
	function replacecoma($number)
	{
		return str_replace(',', '', $number);
	}
}

if (! function_exists('replacecomadot')) {
	function replacecomadot($number)
	{
		return str_replace(',', '.', $number);
	}
}

// untuk menghilangkan tanda . pada number
if (! function_exists('replacedot')) {
	function replacedot($number)
	{
		return str_replace('.', '', $number);
	}
}

// Menambahkan tanda titik pada number
if (! function_exists('dotnumber')) {
	function dotnumber($value)
	{
		if ($value < 0) {
			return number_format(abs($value), 0, '', '.') . ' )';
		} else {
			return number_format($value, 0, '', '.') . '  ';
		}
	}
}

// Menambahkan tanda koma pada number
if (! function_exists('comanumber')) {
	function comanumber($value)
	{
		if ($value < 0) {
			return number_format(abs($value), 0, '', ',') . ' )';
		} else {
			return number_format($value, 0, '', ',') . '  ';
		}
	}
}

// untuk memotong paragraf ketika ketemu <!--more-->
if (! function_exists('readmore')) {
	function readmore($article)
	{
		$i = strpos($article, '<!--more-->');
		if ($i !== FALSE) {
			$i += strlen('<!--more-->');
			return substr($article, 0, $i);
		} else {
			return $article;
		}
	}
}

if (!function_exists('tgl_default')) {
	function tgl_default($tgl)
	{
		if ($tgl != null) {
			$ubah = gmdate($tgl, time() + 60 * 60 * 8);
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[0];
			$bulan = $pecah[1];
			$tahun = $pecah[2];
			return $tahun . '-' . $bulan . '-' . $tanggal;
		}
	}
}

if (!function_exists('tgl_indo')) {
	function tgl_indo($tgl)
	{
		if ($tgl != null) {
			$ubah = date("Y-m-d", strtotime($tgl));
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[2];
			$bulan = $pecah[1];
			$tahun = $pecah[0];
			return $tanggal . '-' . $bulan . '-' . $tahun;
		}
	}
}

// untuk tanggal indonesia 01 Januari 2015
if (! function_exists('ddMMMyyyy')) {
	function ddMMMyyyy($tgl)
	{
		if ($tgl != null) {
			$ubah = date("Y-m-d", strtotime($tgl));
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[2];
			$bulan = bulan($pecah[1]);
			$tahun = $pecah[0];
			return strtoupper($tanggal . ' ' . $bulan . ' ' . $tahun);
		}
	}
}

// untuk tanggal indonesia 31-12-2015
if (! function_exists('ddmmyyyy')) {
	function ddmmyyyy($tgl)
	{
		if ($tgl != null) {
			$ubah = date("Y-m-d", strtotime($tgl));
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[2];
			$bulan = $pecah[1];
			$tahun = $pecah[0];
			return $tanggal . '-' . $bulan . '-' . $tahun;
		}
	}
}

// untuk tanggal standart iso 2015-12-31
if (! function_exists('yyyymmdd')) {
	function yyyymmdd($tgl)
	{
		if ($tgl != null) {
			$ubah = gmdate($tgl, time() + 60 * 60 * 8);
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[0];
			$bulan = $pecah[1];
			$tahun = $pecah[2];
			return $tahun . '-' . $bulan . '-' . $tanggal;
		}
	}
}

// untuk tanggal saja
if (! function_exists('dd')) {
	function dd($tgl)
	{
		if ($tgl != null) {
			$ubah = date("Y-m-d", strtotime($tgl));
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[2];
			$bulan = $pecah[1];
			$tahun = $pecah[0];
			return number_format($tanggal);
		}
	}
}

// untuk bulan saja
if (! function_exists('mm')) {
	function mm($tgl)
	{
		if ($tgl != null) {
			$ubah = date("Y-m-d", strtotime($tgl));
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[2];
			$bulan = $pecah[1];
			$tahun = $pecah[0];
			return number_format($bulan);
		}
	}
}

// untuk tahun saja
if (! function_exists('yyyy')) {
	function yyyy($tgl)
	{
		if ($tgl != null) {
			$ubah = date("Y-m-d", strtotime($tgl));
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[2];
			$bulan = $pecah[1];
			$tahun = $pecah[0];
			return $tahun;
		}
	}
}

// untuk bulan bahasa indonesia
if (! function_exists('bulan')) {
	function bulan($bln)
	{
		switch ($bln) {
			case 1:
				return "Januari";
				break;
			case 2:
				return "Februari";
				break;
			case 3:
				return "Maret";
				break;
			case 4:
				return "April";
				break;
			case 5:
				return "Mei";
				break;
			case 6:
				return "Juni";
				break;
			case 7:
				return "Juli";
				break;
			case 8:
				return "Agustus";
				break;
			case 9:
				return "September";
				break;
			case 10:
				return "Oktober";
				break;
			case 11:
				return "November";
				break;
			case 12:
				return "Desember";
				break;
		}
	}
}


// untuk nama hari
if (! function_exists('hari')) {
	function hari($tanggal)
	{
		//$ubah = gmdate($tanggal, time()+60*60*8);
		$ubah = date("Y-m-d", strtotime($tanggal));
		$pecah = explode("-", $ubah);
		$tgl = $pecah[2];
		$bln = $pecah[1];
		$thn = $pecah[0];

		$nama = date("l", mktime(0, 0, 0, $bln, $tgl, $thn));
		$nama_hari = "";
		if ($nama == "Sunday") {
			$nama_hari = "Minggu";
		} else if ($nama == "Monday") {
			$nama_hari = "Senin";
		} else if ($nama == "Tuesday") {
			$nama_hari = "Selasa";
		} else if ($nama == "Wednesday") {
			$nama_hari = "Rabu";
		} else if ($nama == "Thursday") {
			$nama_hari = "Kamis";
		} else if ($nama == "Friday") {
			$nama_hari = "Jumat";
		} else if ($nama == "Saturday") {
			$nama_hari = "Sabtu";
		}
		return $nama_hari;
	}
}


// untuk hitung mundur
if (! function_exists('countdown')) {
	function countdown($wkt)
	{
		$waktu = array(
			365 * 24 * 60 * 60	=> "tahun",
			30 * 24 * 60 * 60		=> "bulan",
			7 * 24 * 60 * 60		=> "minggu",
			24 * 60 * 60		=> "hari",
			60 * 60			=> "jam",
			60				=> "menit",
			1				=> "detik"
		);

		$hitung = strtotime(gmdate("Y-m-d H:i:s", time() + 60 * 60 * 8)) - $wkt;
		$hasil = array();
		if ($hitung < 5) {
			$hasil = 'kurang dari 5 detik yang lalu';
		} else {
			$stop = 0;
			foreach ($waktu as $periode => $satuan) {
				if ($stop >= 6 || ($stop > 0 && $periode < 60)) break;
				$bagi = floor($hitung / $periode);
				if ($bagi > 0) {
					$hasil[] = $bagi . ' ' . $satuan;
					$hitung -= $bagi * $periode;
					$stop++;
				} else if ($stop > 0) $stop++;
			}
			$hasil = implode(' ', $hasil) . ' yang lalu';
		}
		return $hasil;
	}
}

// untuk cek usia
if (! function_exists('age')) {
	function age($tgl)
	{
		if ($tgl != null) {
			$tanggal['lahir'] = $tgl;
			$tanggal['sekarang'] = date('Y-m-d');
			$lahir = $tanggal['lahir'];
			$selisih = time() - strtotime($lahir);
			$tahun = floor($selisih / 31536000);
			$bulan = floor(($selisih % 31536000) / 2592000);
			return $tahun . ' THN, ' . $bulan . ' BLN';
		}
	}
}

if (! function_exists('usia')) {
	function usia($tgl)
	{
		if ($tgl != null) {
			$tanggal['lahir'] = $tgl;
			$tanggal['sekarang'] = date('Y-m-d');
			$lahir = $tanggal['lahir'];
			$selisih = time() - strtotime($lahir);
			$tahun = floor($selisih / 31536000);
			$bulan = floor(($selisih % 31536000) / 2592000);
			return $tahun;
		}
	}
}

if (!function_exists('date_only')) {
	function date_only($datetime)
	{
		if (!$datetime) {
			return null; // Return null if no datetime provided
		}

		// Split the datetime string and return the date part
		$parts = explode(' ', $datetime);
		return isset($parts[0]) ? $parts[0] : null;
	}
}

if (!function_exists('time_only')) {
	function time_only($datetime)
	{
		if (!$datetime) {
			return null;
		}

		$parts = explode(' ', $datetime);
		if (isset($parts[1])) {
			$time_parts = explode(':', $parts[1]);
			return isset($time_parts[0], $time_parts[1]) ? $time_parts[0] . ':' . $time_parts[1] : null;
		}

		return null;
	}
}

if (!function_exists('time_only_wib')) {
	function time_only_wib($datetime, $from_timezone = 'Asia/Makassar', $to_timezone = 'Asia/Jakarta')
	{
		if (!$datetime) {
			return null;
		}

		try {
			$datetime_obj = new DateTime($datetime, new DateTimeZone($from_timezone));

			$datetime_obj->setTimezone(new DateTimeZone($to_timezone));

			return $datetime_obj->format('H:i');
		} catch (Exception $e) {
			return null;
		}
	}
}


if (!function_exists('durasi_berlalu')) {
	function durasi_berlalu($buka, $tutup)
	{
		if (!$buka || !$tutup) {
			return null;
		}

		// Buat objek DateTime
		$datetime_start = new DateTime($buka);
		$datetime_end   = new DateTime($tutup);

		// Hitung total detik
		$selisih_detik = $datetime_end->getTimestamp() - $datetime_start->getTimestamp();

		// Jika waktu tutup lebih awal dari buka (negatif), berikan 0 durasi
		if ($selisih_detik < 0) {
			return "0 Hari 0 Jam 0 Menit";
		}

		// Konversi detik ke hari, jam, menit
		$hari   = floor($selisih_detik / 86400); // 86400 = 60*60*24
		$sisa   = $selisih_detik % 86400;

		$jam    = floor($sisa / 3600);
		$sisa   = $sisa % 3600;

		$menit  = floor($sisa / 60);
		// $detik  = $sisa % 60; // jika perlu detik

		// Format akhir
		return "{$hari} Hari {$jam} Jam {$menit} Menit";
	}
}

if (!function_exists('parse_durasi_to_minutes')) {
	function parse_durasi_to_minutes($durasi)
	{
		// Contoh input: "1 Hari 2 Jam 30 Menit"
		$menit = 0;

		if (preg_match('/(\d+)\s*Hari/i', $durasi, $match)) {
			$menit += ((int)$match[1]) * 1440;
		}
		if (preg_match('/(\d+)\s*Jam/i', $durasi, $match)) {
			$menit += ((int)$match[1]) * 60;
		}
		if (preg_match('/(\d+)\s*Menit/i', $durasi, $match)) {
			$menit += (int)$match[1];
		}

		return $menit;
	}
}


if (!function_exists('rata_rata_durasi_per_kategori')) {
	function rata_rata_durasi_per_kategori($data)
	{
		$data_durasi = [];

		foreach ($data as $row) {
			if (!empty($row->buka) && !empty($row->tutup)) {
				$start = new DateTime($row->buka);
				$end   = new DateTime($row->tutup);
				$selisih = $end->getTimestamp() - $start->getTimestamp();

				if ($selisih >= 0) {
					$kategori = kategori_gangguan($row->kategori_gangguan_id)->kategori;
					$data_durasi[$kategori][] = $selisih;
				}
			}
		}

		$durasi_rata2 = [];
		foreach ($data_durasi as $kategori => $list_detik) {
			$avg = array_sum($list_detik) / count($list_detik);

			$hari = floor($avg / 86400); // 1 hari = 86400 detik
			$sisa = $avg % 86400;

			$jam = floor($sisa / 3600);
			$menit = floor(($sisa % 3600) / 60);
			$detik = round($sisa % 60);

			$durasi_rata2[$kategori] = "{$hari} hari {$jam} jam {$menit} menit";
		}

		return $durasi_rata2;
	}
}

if (!function_exists('rata_rata_durasi_per_penyulang')) {
	function rata_rata_durasi_per_penyulang($data)
	{
		$data_durasi = [];

		foreach ($data as $row) {
			if (!empty($row->buka) && !empty($row->tutup)) {
				$start = new DateTime($row->buka);
				$end   = new DateTime($row->tutup);
				$selisih = $end->getTimestamp() - $start->getTimestamp();

				if ($selisih >= 0) {
					$penyulang = penyulang($row->penyulang_id);
					$data_durasi[$penyulang][] = $selisih;
				}
			}
		}

		$durasi_rata2 = [];
		foreach ($data_durasi as $penyulang => $list_detik) {
			$avg = array_sum($list_detik) / count($list_detik);

			$hari = floor($avg / 86400); // 1 hari = 86400 detik
			$sisa = $avg % 86400;

			$jam = floor($sisa / 3600);
			$menit = floor(($sisa % 3600) / 60);
			$detik = round($sisa % 60);

			$durasi_rata2[$penyulang] = "{$hari} hari {$jam} jam {$menit} menit";
		}

		return $durasi_rata2;
	}
}



// untuk angka terbilang
if (! function_exists('terbilang')) {
	function terbilang($number)
	{
		$before_comma = trim(to_word($number));
		//$after_comma = trim(comma($number));
		//return ucwords($results = $before_comma.' koma '.$after_comma);
		return ucwords($results = $before_comma);
	}

	function to_word($number)
	{
		$words = "";
		$arr_number = array(
			"",
			"satu",
			"dua",
			"tiga",
			"empat",
			"lima",
			"enam",
			"tujuh",
			"delapan",
			"sembilan",
			"sepuluh",
			"sebelas"
		);

		if ($number < 12) {
			$words = " " . $arr_number[$number];
		} else if ($number < 20) {
			$words = to_word($number - 10) . " belas";
		} else if ($number < 100) {
			$words = to_word($number / 10) . " puluh " . to_word($number % 10);
		} else if ($number < 200) {
			$words = "seratus " . to_word($number - 100);
		} else if ($number < 1000) {
			$words = to_word($number / 100) . " ratus " . to_word($number % 100);
		} else if ($number < 2000) {
			$words = "seribu " . to_word($number - 1000);
		} else if ($number < 1000000) {
			$words = to_word($number / 1000) . " ribu " . to_word($number % 1000);
		} else if ($number < 1000000000) {
			$words = to_word($number / 1000000) . " juta " . to_word($number % 1000000);
		} else if ($number < 1000000000000) {
			$words = to_word($number / 1000000000) . " miliyar " . to_word($number % 1000000000);
		} else {
			$words = "undefined";
		}
		return $words;
	}

	function comma($number)
	{
		$after_comma = stristr($number, ',');
		$arr_number = array(
			"nol",
			"satu",
			"dua",
			"tiga",
			"empat",
			"lima",
			"enam",
			"tujuh",
			"delapan",
			"sembilan"
		);

		$results = "";
		$length = strlen($after_comma);
		$i = 1;
		while ($i < $length) {
			$get = substr($after_comma, $i, 1);
			$results .= " " . $arr_number[$get];
			$i++;
		}
		return $results;
	}
}


// untuk list bulan dalam bahasa indonesia
if (! function_exists('list_bulan')) {
	function list_bulan($kosong = 0)
	{
		$CI = &get_instance();
		$CI->lang->load('calendar');

		if ($kosong) $result[0] = 'Semua bulan';
		$result['01'] = $CI->lang->line('cal_january');
		$result['02'] = $CI->lang->line('cal_february');
		$result['03'] = $CI->lang->line('cal_march');
		$result['04'] = $CI->lang->line('cal_april');
		$result['05'] = $CI->lang->line('cal_may');
		$result['06'] = $CI->lang->line('cal_june');
		$result['07'] = $CI->lang->line('cal_july');
		$result['08'] = $CI->lang->line('cal_august');
		$result['09'] = $CI->lang->line('cal_september');
		$result['10'] = $CI->lang->line('cal_october');
		$result['11'] = $CI->lang->line('cal_november');
		$result['12'] = $CI->lang->line('cal_december');

		return $result;
	}
}

// untuk list tahun
if (! function_exists('list_tahun')) {
	function list_tahun($kosong = 0, $dari = -10, $sampai = 0)
	{
		$CI = &get_instance();
		$CI->lang->load('calendar');

		if ($kosong) $result[0] = 'Semua Tahun';

		$y = date("Y");
		for ($i = $dari; $i <= $sampai; $i++) {
			$result[$y + $i] = $y + $i;
		}

		return $result;
	}
}

// untuk list tahun
if (! function_exists('bln_romawi')) {
	function bln_romawi($bln)
	{
		switch ($bln) {
			case 1:
				return "I";
				break;
			case 2:
				return "II";
				break;
			case 3:
				return "III";
				break;
			case 4:
				return "IV";
				break;
			case 5:
				return "V";
				break;
			case 6:
				return "VI";
				break;
			case 7:
				return "VII";
				break;
			case 8:
				return "VIII";
				break;
			case 9:
				return "IX";
				break;
			case 10:
				return "X";
				break;
			case 11:
				return "XI";
				break;
			case 12:
				return "XII";
				break;
		}
	}
}

// untuk currency rupiah
if (! function_exists('rupiah')) {
	function rupiah($value)
	{
		if ($value < 0) {
			return '( Rp ' . number_format(abs($value), 0, '', '.') . ' )';
		} else {
			return 'Rp ' . number_format($value, 0, '', '.') . '  ';
		}
	}
}


if (!function_exists('dotnumberdecimal')) {
	function dotnumberdecimal($angka)
	{
		if (is_numeric($angka)) {
			return number_format($angka, 2, ',', '.');
		}
		return '0,00';
	}
}


// HELPER NOTIFO
if (!function_exists('unit')) {
	function unit($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('unit')->row('unit');
	}
}

if (!function_exists('up3')) {
	function up3($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('up3')->row('up3');
	}
}

if (!function_exists('ulp')) {
	function ulp($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('ulp')->row('ulp');
	}
}


if (!function_exists('status_gangguan')) {
	function status_gangguan($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('status_gangguan')->row();
	}
}

if (!function_exists('kategori_gangguan')) {
	function kategori_gangguan($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('kategori_gangguan')->row();
	}
}

if (!function_exists('tarif')) {
	function tarif($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('tarif')->row('tarif');
	}
}

if (!function_exists('pic_informasi')) {
	function pic_informasi($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		$query = $CI->db->get('pic')->row();

		$kategori_unit_id = $query->kategori_unit_id;
		$unit_id = $query->unit_id;
		$jabatan_id = $query->jabatan_id;

		return kategori_unit($kategori_unit_id) . '/' . unit($unit_id) . '/' . jabatan($jabatan_id);
	}
}

if (!function_exists('jabatan')) {
	function jabatan($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('jabatan')->row('jabatan');
	}
}

if (!function_exists('segmen')) {
	function segmen($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('segmen')->row('segmen');
	}
}

if (!function_exists('tahap')) {
	function tahap($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('tahap')->row('tahap');
	}
}

if (!function_exists('penyulang_tahap')) {
	function penyulang_tahap($tahap_id = null)
	{
		$CI = &get_instance();
		$CI->db->where('tahap_id', $tahap_id);
		$CI->db->where('deleted_at', null);
		$sql = $CI->db->get('penyulang');
		if ($sql->num_rows() > 0) {
			return $sql->result();
		} else {
			return FALSE;
		}
	}
}

if (!function_exists('penyulang')) {
	function penyulang($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('penyulang')->row('penyulang');
	}
}

if (!function_exists('kategori_pelanggan')) {
	function kategori_pelanggan($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('kategori_pelanggan')->row('kategori');
	}
}

if (!function_exists('pelanggan_idpel')) {
	function pelanggan_idpel($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		$pelanggan = $CI->db->get('pelanggan')->row();

		return $pelanggan->nama . ' ( ' . $pelanggan->idpel . ' )';
	}
}

if (!function_exists('penyulang_terdampak')) {
	function penyulang_terdampak($gangguan_id = null)
	{
		$CI = &get_instance();
		$CI->db->select('count(id) as jumlah');
		$CI->db->where('gangguan_id', $gangguan_id);
		$CI->db->where('deleted_at', null);
		$CI->db->where_not_in('progress', 4);
		return $CI->db->get('penyulang_terdampak')->row('jumlah');
	}
}

if (!function_exists('penyulang_terdampak_progress')) {
	function penyulang_terdampak_progress($penyulang_id = null, $gangguan_id = null)
	{
		$CI = &get_instance();
		$CI->db->where('penyulang_id', $penyulang_id);
		$CI->db->where('gangguan_id', $gangguan_id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('penyulang_terdampak')->row();
	}
}

if (!function_exists('penyulang_terdampak_tutup')) {
	function penyulang_terdampak_tutup($gangguan_id = null)
	{
		$CI = &get_instance();
		$CI->db->where('gangguan_id', $gangguan_id);
		$CI->db->where('deleted_at', null);
		$CI->db->where('progress', 4);
		$CI->db->order_by('tutup', 'desc');
		$CI->db->limit(1);
		$query = $CI->db->get('penyulang_terdampak');

		if ($query->num_rows() > 0) {
			$result = $query->row();
		} else {
			$result = FALSE;
		}

		return $result;
	}
}

if (!function_exists('pesan_humas')) {
	function pesan_humas($gangguan_id = null)
	{
		$CI = &get_instance();
		$CI->db->where('gangguan_id', $gangguan_id);
		$CI->db->where('deleted_at', null);
		$CI->db->where('inputer', 2);
		$CI->db->order_by('id', 'desc');
		$CI->db->limit(1);
		$query = $CI->db->get('progress');

		if ($query->num_rows() > 0) {
			$result = $query->row();
		} else {
			$result = FALSE;
		}

		return $result;
	}
}

if (!function_exists('pelanggan_terdampak')) {
	function pelanggan_terdampak()
	{
		$CI = &get_instance();

		$CI->db->select('count(id) as jumlah');
		$CI->db->where('deleted_at', null);
		$CI->db->where('terdampak', '1');
		return $CI->db->get('pelanggan')->row('jumlah');
	}
}

if (!function_exists('cek_gangguan_lapmas')) {
	function cek_gangguan_lapmas($pelapor_id)
	{
		$CI = &get_instance();

		$CI->db->where('pelapor_id', $pelapor_id);
		$CI->db->where('status', '1');
		$CI->db->where('deleted_at', null);

		$query = $CI->db->get('gangguan');
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}
}

if (!function_exists('cek_ulp_id')) {
	function cek_ulp_id($kode)
	{
		$CI = &get_instance();

		$CI->db->where('kode', $kode);
		$CI->db->where('deleted_at', null);

		$query = $CI->db->get('ulp');
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}
}

if (! function_exists('status_laporan')) {
	function status_laporan($id)
	{
		switch ($id) {
			case 0:
				return "<label class='btn btn-sm btn-flat btn-default'> Belum Divalidasi </label>";
				break;
			case 1:
				return "<label class='btn btn-sm btn-flat btn-success'> <i class ='fa fa-check-square-o'></i> Laporan Valid </label>";
				break;
			case 2:
				return "<label class='btn btn-sm btn-flat btn-danger'> <i class ='fa fa-minus-square-o'></i> Laporan Tidak Valid </label>";
				break;
		}
	}
}

if (!function_exists('cek_penyulang_tidak_nyala')) {
	function cek_penyulang_tidak_nyala($gangguan_id = null)
	{
		$CI = &get_instance(); // Ambil instance CI
		$CI->load->database(); // Pastikan database diload

		$CI->db->where('gangguan_id', $gangguan_id);
		$CI->db->where('deleted_at', null);
		$CI->db->where('progress', 1);
		$query = $CI->db->get('penyulang_terdampak');

		return ($query->num_rows() > 0) ? $query->num_rows() : 0;
	}
}

if (!function_exists('cek_status_gangguan')) {
	function cek_status_gangguan($gangguan_id = null)
	{
		$CI = &get_instance(); // Ambil instance CI
		$CI->load->database(); // Pastikan database diload

		$CI->db->where('id', $gangguan_id);
		$CI->db->where('deleted_at', null);
		$CI->db->where('status', 1);
		$query = $CI->db->get('gangguan');

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}
}

if (!function_exists('cek_user_ulp')) {
	function cek_user_ulp($kode = null)
	{
		$CI = &get_instance(); // Ambil instance CI
		$CI->load->database(); // Pastikan database diload

		$CI->db->where('username', $kode);
		$CI->db->where('deleted_at', null);
		$query = $CI->db->get('users');

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}
}

if (!function_exists('jumlah_penyulang_gangguan')) {
	function jumlah_penyulang_gangguan($gangguan_id = null, $progress = null)
	{
		$CI = &get_instance();
		$CI->load->database();

		$CI->db->select('count(id) as jumlah');
		$CI->db->where('gangguan_id', $gangguan_id);
		$CI->db->where('deleted_at', null);

		// Perbaikan: cek nilai progress termasuk 0
		if (is_numeric($progress)) {
			$CI->db->where('progress', $progress);
		}

		$query = $CI->db->get('penyulang_terdampak');

		if ($query->num_rows() > 0) {
			return (int) $query->row('jumlah');
		} else {
			return 0;
		}
	}
}


if (! function_exists('pelanggan_terdampak_gangguan')) {
	function pelanggan_terdampak_gangguan($gangguan_id = null)
	{
		$CI = &get_instance();

		if ($gangguan_id) {
			$CI->db->where('b.gangguan_id', $gangguan_id);
		}


		$CI->db->select('count(b.id) jumlah');
		$CI->db->from('pelanggan a');
		$CI->db->join('pelanggan_terdampak b', 'b.pelanggan_id = a.id', 'LEFT');
		$CI->db->where('a.deleted_at', NULL);

		$query = $CI->db->get();
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('penyulang_terdampak_gangguan')) {
	function penyulang_terdampak_gangguan($gangguan_id = null)
	{
		$CI = &get_instance();

		if ($gangguan_id) {
			$CI->db->where('b.gangguan_id', $gangguan_id);
		}


		$CI->db->select('count(b.id) jumlah');
		$CI->db->from('penyulang a');
		$CI->db->join('penyulang_terdampak b', 'b.penyulang_id = a.id', 'LEFT');
		$CI->db->where('a.deleted_at', NULL);

		$query = $CI->db->get();
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('beban_terdampak_gangguan')) {
	function beban_terdampak_gangguan($up3 = null)
	{
		$CI = &get_instance();

		if ($up3) {
			$CI->db->where('b.up3', $up3);
		}

		$CI->db->select('sum(b.beban) jumlah');
		$CI->db->from('penyulang_terdampak a');
		$CI->db->join('penyulang b', 'a.penyulang_id = b.id', 'LEFT');
		$CI->db->where('a.deleted_at', NULL);

		$query = $CI->db->get();
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}
