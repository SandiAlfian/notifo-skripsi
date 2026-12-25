<?php if (! defined('BASEPATH')) exit('No direct script access allowed');
// Dot Number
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

// Jumlah Data
if (! function_exists('pelanggan_padam')) {
	function pelanggan_padam($up3 = null, $ulp = null)
	{
		$CI = &get_instance();
		if ($up3) {
			$CI->db->where('up3', $up3);
		}

		if ($ulp) {
			$CI->db->where('ulp', $ulp);
		}

		$CI->db->select('count(id) jumlah');
		$CI->db->from('pelanggan');
		$CI->db->where('terdampak', '1');
		$CI->db->where('deleted_at', NULL);

		$query = $CI->db->get();
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_beban')) {
	function jumlah_beban($up3 = null, $ulp = null)
	{
		$CI = &get_instance();

		if ($up3) {
			$CI->db->where('up3', $up3);
		}

		if ($ulp) {
			$CI->db->where('ulp', $ulp);
		}

		$CI->db->select('sum(beban) jumlah');
		$CI->db->from('penyulang');
		$CI->db->where('deleted_at', NULL);

		$query = $CI->db->get();
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_penyulang')) {
	function jumlah_penyulang($up3 = null, $ulp = null)
	{
		$CI = &get_instance();

		if ($up3) {
			$CI->db->where('up3', $up3);
		}

		if ($ulp) {
			$CI->db->where('ulp', $ulp);
		}

		$CI->db->select('count(id) jumlah');
		$CI->db->from('penyulang');
		$CI->db->where('deleted_at', NULL);

		$query = $CI->db->get();
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_pelanggan')) {
	function jumlah_pelanggan($up3 = null, $ulp = null)
	{
		$CI = &get_instance();

		if ($up3) {
			$CI->db->where('up3', $up3);
		}

		if ($ulp) {
			$CI->db->where('ulp', $ulp);
		}

		$CI->db->select('count(id) jumlah');
		$CI->db->from('pelanggan');
		$CI->db->where('deleted_at', NULL);

		$query = $CI->db->get();
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('beban_padam')) {
	function beban_padam($up3 = null, $ulp = null)
	{
		$CI = &get_instance();

		if ($up3) {
			$CI->db->where('b.up3', $up3);
		}
		
		if ($ulp) {
			$CI->db->where('b.ulp', $ulp);
		}

		$CI->db->select('sum(b.beban) jumlah');
		$CI->db->from('penyulang_terdampak a');
		$CI->db->join('penyulang b', 'a.penyulang_id = b.id', 'LEFT');
		$CI->db->where('a.deleted_at', NULL);
		$CI->db->where('a.progress', 1);

		$query = $CI->db->get();
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('penyulang_padam')) {
	function penyulang_padam($up3 = null, $ulp = null)
	{
		$CI = &get_instance();

		if ($up3) {
			$CI->db->where('b.up3', $up3);
		}
		
		if ($ulp) {
			$CI->db->where('b.ulp', $ulp);
		}

		$CI->db->select('count(a.id) jumlah');
		$CI->db->from('penyulang_terdampak a');
		$CI->db->join('penyulang b', 'a.penyulang_id = b.id', 'LEFT');
		$CI->db->where('a.deleted_at', NULL);
		$CI->db->where('a.progress', 1);

		$query = $CI->db->get();
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

