<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_pasien_reg extends CI_Model
{
  function __construct()
  {
    parent::__construct();
  }

  public function get($params = null)
  {
    $this->db->select('
      a.no_rm,
      a.id id_reg,
      a.no_reg,
      a.nama_pasien,
      a.no_rm_dpjp no_rm_dpjp,
      IF(b.gender = 1, "Laki-laki", "Perempuan") kelamin,
      a.umur,
      b.dob tanggal_lahir,
      b.pob tempat_lahir,
      a.umur,
      a.alamat,
      a.alamat2,
      a.mobile_phone,
      b.bpjs_id no_bpjs,
      b.number_id no_ktp,
      b.honorifics,
      b.blood_type,
      b.occupation pekerjaan
    ');

    $this->db->from('pasien_registrasi a');
    $this->db->join('users_profile b', 'a.no_rm = b.no_rm');
    // $this->db->join('pasien_visit c', 'a.id = c.id_pasien_registrasi');

    $this->db->where('a.del_date', null);

    if (!empty($params['id_reg'])) {
      $this->db->where('a.id', $params['id_reg']);
    }

    if (!empty($params['no_rm'])) {
      $this->db->where('a.no_rm', $params['no_rm']);
    }

    if (!isset($params['offset'])) {
      $params['offset'] = '0';
    }

    if (!empty($params['limit'])) {
      $this->db->limit($params['limit'], $params['offset']);
    }

    if (!empty($params['column_order'])) {
      $this->_get_datatables_query($params);
    }
    // $this->db->group_by('a.id');

    return $this->db->get()->result_array();
  }

  public function get_serverside($params)
  {
    if (empty($params['column_search'])) {
      $params['column_search'] = [
        'a.nama_pasien',
        'b.no_rm',
        'a.no_reg',
        'a.ruang_rawat',
        'a.nama_penjamin',
        'a.no_sep',
        'a.nama_dpjp_dokter',
        'a.jenis_rawat',
        'a.umur',
        'b.dob',
        'a.checkin_time',
        'a.checkin_petugas',
        'a.checkout_time',
        'a.checkout_petugas',
        'a.alamat',
        'a.alamat2',
      ];
    }

    if (empty($params['column_order'])) {
      $params['column_order'] = [
        'nama_pasien',
        'no_rm',
        'no_reg',
        'ruang_rawat',
        'nama_penjamin',
        'no_sep',
        'nama_dpjp',
        'pasien_lama_baru',
        'jenis_rawat',
        'kelamin',
        'umur',
        'tanggal_lahir',
        'tanggal_checkin',
        'nama_petugas_checkin',
        'tanggal_checkout',
        'nama_petugas_checkout',
        'alamat1',
        'alamat2',
        'durasi_kunjungan',
      ];
    }

    $params['order'] = array('a.checkin_time' => 'ASC');

    $result = $this->get($params);

    return [
      'result'        => $result,
      'record_total'  => $this->_get_total($params),
      'record_filter' => $this->_get_filter($params),
    ];
  }

  private function _get_datatables_query($filter)
  {
    $i = 0;

    if (!empty($filter['search'])) {
      $this->db->group_start();
      foreach ($filter['column_search'] as $item) {
        if (!empty($item)) {
          if ($i == 0) {
            $this->db->like($item, $filter['search']);
          } else {
            $this->db->or_like($item, $filter['search']);
          }
        }
        $i++;
      }
      $this->db->group_end();
    }

    if (isset($filter['order_column'])) {
      if ($filter['order_column'] == 0) {
        $column_order_ui = 0;
      } else {
        $column_order_ui = $filter['order_column'];
      }
    }

    if (isset($filter['order_column']) && !empty($filter['column_order'])) {
      $this->db->order_by($filter['column_order'][$column_order_ui], $filter['order_dir']);
    } else {
      $this->db->order_by(key($filter['order']), $filter['order'][key($filter['order'])]);
    }
  }

  private function _get_total($params = null)
  {
    $this->db->select('a.id');
    $this->db->from('pasien_registrasi a');
    $this->db->join('users_profile b', 'a.no_rm = b.no_rm');
    $this->db->join('pasien_visit c', 'a.id = c.id_pasien_registrasi');

    if (!empty($params['id_dept']) || (!empty($params['list_registrasi']) && $params['list_registrasi'] != 'semua' && $this->data_session['role'] != 'Z' && !empty($params['tanggal_awal']) && !empty($params['tanggal_akhir']))) {
      $id_dept = !empty($params['id_dept']) ? [$params['id_dept']] : array_column($this->_list_akses_poli, 'id_dept');
      $this->db->select('pv.total_visit');
      $this->db->join('(
        SELECT
          count(a.id) total_visit,
          a.id_pasien_registrasi id_reg
        FROM pasien_visit a
        JOIN pasien_registrasi b on a.id_pasien_registrasi = b.id
        WHERE a.del_date is null
        AND b.checkin_time >= "' . $params['tanggal_awal'] . ' 00:00:00"
        AND b.checkin_time <= "' . $params['tanggal_akhir'] . ' 23:59:59"
        AND a.id_dept in ("' . implode('","', $id_dept) . '")
        GROUP BY a.id_pasien_registrasi
      ) pv', 'pv.id_reg = a.id', 'left');
      $this->db->having('total_visit >0');
    }
    $this->db->where('a.del_date', null);
    $this->db->where('c.del_date', null);

    if (!empty($params['id_reg'])) {
      $this->db->where('a.id', $params['id_reg']);
    }

    if (!empty($params['id_episode'])) {
      $this->db->where('a.id_episode', $params['id_episode']);
    }

    if (!empty($params['no_rm_petugas'])) {
      $this->db->where('c.no_rm_pj_ruangan', $params['no_rm_petugas']);
    }

    if (!empty($params['no_rm'])) {
      $this->db->where('a.no_rm', $params['no_rm']);
    }

    if (!empty($params['status'])) {
      if ($params['status'] == 'aktif') {
        $this->db->group_start();
        $this->db->where('a.checkout_time IS NULL');
        // $this->db->or_where('a.checkout_time IS NOT NULL');
        $this->db->group_end();

        if (!empty($params['tanggal_awal'])) {
          $this->db->group_start();
          $this->db->where('a.checkin_time >=', date('Y-m-d 00:00:00', strtotime($params['tanggal_awal'])));
          $this->db->where('a.checkin_time <=', date('Y-m-d 23:59:59', strtotime($params['tanggal_akhir'])));
          $this->db->group_end();
        }
      } else if ($params['status'] == 'arsip') {
        $this->db->where('a.checkout_time IS NOT NULL');

        if (!empty($params['tanggal'])) {
          $this->db->where('a.checkin_time >=', date('Y-m-d 00:00:00', strtotime($params['tanggal'])));
          $this->db->where('a.checkin_time <=', date('Y-m-d 23:59:59', strtotime($params['tanggal'])));
        } else if (!empty($params['tanggal_awal'])) {
          $this->db->group_start();
          $this->db->where('a.checkin_time >=', date('Y-m-d 00:00:00', strtotime($params['tanggal_awal'])));
          $this->db->where('a.checkin_time <=', date('Y-m-d 23:59:59', strtotime($params['tanggal_akhir'])));
          $this->db->group_end();
        }
      } else if ($params['status'] == 'pending') {
        $this->db->where('a.checkin_time IS NULL');
      }
    } else {
      if (!empty($params['tanggal_awal'])) {
        $this->db->group_start();
        $this->db->where('a.checkin_time >=', date('Y-m-d 00:00:00', strtotime($params['tanggal_awal'])));
        $this->db->where('a.checkin_time <=', date('Y-m-d 23:59:59', strtotime($params['tanggal_akhir'])));
        $this->db->group_end();
      }
    }

    if (!empty($params['no_rm_dpjp'])) {
      $this->db->where('a.no_rm_dpjp', $params['no_rm_dpjp']);
    }

    if (!empty($params['jenis_rawat'])) {
      $this->db->where('a.jenis_rawat', $params['jenis_rawat']);
    }
    $this->db->group_by('a.id');

    return $this->db->get()->num_rows();
  }

  private function _get_filter($params = null)
  {
    $this->db->select('a.id');
    $this->db->from('pasien_registrasi a');
    $this->db->join('users_profile b', 'a.no_rm = b.no_rm');
    $this->db->join('pasien_visit c', 'a.id = c.id_pasien_registrasi');

    if (!empty($params['id_dept']) || (!empty($params['list_registrasi']) && $params['list_registrasi'] != 'semua' && $this->data_session['role'] != 'Z' && !empty($params['tanggal_awal']) && !empty($params['tanggal_akhir']))) {
      $id_dept = !empty($params['id_dept']) ? [$params['id_dept']] : array_column($this->_list_akses_poli, 'id_dept');
      $this->db->select('pv.total_visit');
      $this->db->join('(
        SELECT
          count(a.id) total_visit,
          a.id_pasien_registrasi id_reg
        FROM pasien_visit a
        JOIN pasien_registrasi b on a.id_pasien_registrasi = b.id
        WHERE a.del_date is null
        AND b.checkin_time >= "' . $params['tanggal_awal'] . ' 00:00:00"
        AND b.checkin_time <= "' . $params['tanggal_akhir'] . ' 23:59:59"
        AND a.id_dept in ("' . implode('","', $id_dept) . '")
        GROUP BY a.id_pasien_registrasi
      ) pv', 'pv.id_reg = a.id', 'left');
      $this->db->having('total_visit >0');
    }
    $this->db->where('a.del_date', null);
    $this->db->where('c.del_date', null);

    if (!empty($params['id_reg'])) {
      $this->db->where('a.id', $params['id_reg']);
    }

    if (!empty($params['id_episode'])) {
      $this->db->where('a.id_episode', $params['id_episode']);
    }

    if (!empty($params['no_rm_petugas'])) {
      $this->db->where('c.no_rm_pj_ruangan', $params['no_rm_petugas']);
    }

    if (!empty($params['no_rm'])) {
      $this->db->where('a.no_rm', $params['no_rm']);
    }

    if (!empty($params['status'])) {
      if ($params['status'] == 'aktif') {
        $this->db->group_start();
        $this->db->where('a.checkout_time IS NULL');
        // $this->db->or_where('a.checkout_time IS NOT NULL');
        $this->db->group_end();

        if (!empty($params['tanggal_awal'])) {
          $this->db->group_start();
          $this->db->where('a.checkin_time >=', date('Y-m-d 00:00:00', strtotime($params['tanggal_awal'])));
          $this->db->where('a.checkin_time <=', date('Y-m-d 23:59:59', strtotime($params['tanggal_akhir'])));
          $this->db->group_end();
        }
      } else if ($params['status'] == 'arsip') {
        $this->db->where('a.checkout_time IS NOT NULL');

        if (!empty($params['tanggal'])) {
          $this->db->where('a.checkin_time >=', date('Y-m-d 00:00:00', strtotime($params['tanggal'])));
          $this->db->where('a.checkin_time <=', date('Y-m-d 23:59:59', strtotime($params['tanggal'])));
        } else if (!empty($params['tanggal_awal'])) {
          $this->db->group_start();
          $this->db->where('a.checkin_time >=', date('Y-m-d 00:00:00', strtotime($params['tanggal_awal'])));
          $this->db->where('a.checkin_time <=', date('Y-m-d 23:59:59', strtotime($params['tanggal_akhir'])));
          $this->db->group_end();
        }
      } else if ($params['status'] == 'pending') {
        $this->db->where('a.checkin_time IS NULL');
      }
    } else {
      if (!empty($params['tanggal_awal'])) {
        $this->db->group_start();
        $this->db->where('a.checkin_time >=', date('Y-m-d 00:00:00', strtotime($params['tanggal_awal'])));
        $this->db->where('a.checkin_time <=', date('Y-m-d 23:59:59', strtotime($params['tanggal_akhir'])));
        $this->db->group_end();
      }
    }

    if (!empty($params['no_rm_dpjp'])) {
      $this->db->where('a.no_rm_dpjp', $params['no_rm_dpjp']);
    }

    if (!empty($params['jenis_rawat'])) {
      $this->db->where('a.jenis_rawat', $params['jenis_rawat']);
    }
    $this->db->group_by('a.id');

    unset($params['column_order']);
    $this->_get_datatables_query($params);

    return $this->db->get()->num_rows();
  }
}

/* End of file M_pasien_reg.php */
