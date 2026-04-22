<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class M_users_profile extends CI_Model {

  public function get($params = null)
  {
    $this->db->select('
      a.no_rm,
      a.full_name nama,
      a.bpjs_id no_bpjs,
      a.number_id no_ktp,
      a.honorifics,
      a.gelar_depan,
      a.gelar_belakang,
      a.mobile_phone,
      a.email,
      a.gender id_kelamin,
      IF(a.gender = 1, "Laki-laki", "Perempuan") kelamin,
      a.dob tanggal_lahir,
      a.pob tempat_lahir,
      a.address alamat1,
      a.alamat2,
      a.id_kel id_kelurahan,
      a.wni_wna,
      a.kewarganegaraan,
      a.occupation pekerjaan,
      a.education pendidikan,
      a.religion agama,
      a.blood_type golongan_darah,
      a.nama_suku_bangsa,
      a.marital_status,
      a.smoking_status,
      a.is_pasien_kronis,
      a.nama_kepala_keluarga,
      a.emergency_contact_name,
      a.emergency_contact_phone,
      a.emergency_contact_relationship_to_patient,
      a.emergency_contact_no_ktp,
      a.emergency_contact_address,
      COUNT(b.id) total_kunjungan,
      a.jenis_kasta
    ');
    $this->db->from('users_profile a');
    $this->db->join('pasien_registrasi b', 'a.no_rm = b.no_rm AND b.del_date IS NULL', 'left');
    $this->db->join('hr', 'a.no_rm = hr.no_rm', 'left');
    $this->db->where('a.no_rm !=', null);
    $this->db->where('hr.id', null);  
    

    if (!empty($params['no_rm'])) {
      $this->db->where('a.no_rm', $params['no_rm']);
    }

    if (!empty($params['no_bpjs'])) {
      $this->db->where('a.bpjs_id', $params['no_bpjs']);
    }

    if (!empty($params['no_ktp'])) {
      $this->db->where('a.number_id', $params['no_ktp']);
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

    $this->db->group_by('a.no_rm');

    return $this->db->get()->result_array(); 
  }

  public function get_serverside($params = null)
  {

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
        if ($i == 0) {
          $this->db->like($item, $filter['search']);
        } else {
          $this->db->or_like($item, $filter['search']);
        }
        $i++;
      }
      $this->db->group_end();
    }

    if (isset($filter['order_column'])) {
      if ($filter['order_column'] == 0) {
        $column_order_ui = 0;
      } else {
        $column_order_ui = $filter['order_column'] - 2;
      }
    }

    if (isset($filter['order_column'])) {
      $this->db->order_by($filter['column_order'][$column_order_ui], $filter['order_dir']);
    } else {
      $this->db->order_by(key($filter['order']), $filter['order'][key($filter['order'])]);
    }
  }

  private function _get_total($params = null)
  {
    $this->db->select('COUNT(*) total');
    $this->db->from('users_profile a');
    $this->db->join('pasien_registrasi b', 'a.no_rm = b.no_rm AND b.del_date IS NULL', 'left');
    $this->db->join('hr', 'a.no_rm = hr.no_rm', 'left');

    $this->db->where('a.no_rm !=', null);
    $this->db->where('hr.id', null);

    if (!empty($params['no_rm'])) {
      $this->db->where('a.no_rm', $params['no_rm']);
    }

    return $this->db->get()->row_array()['total'];    
  }

  private function _get_filter($params = null)
  {
    $this->db->select('COUNT(*) total');
    $this->db->from('users_profile a');
    $this->db->join('pasien_registrasi b', 'a.no_rm = b.no_rm AND b.del_date IS NULL', 'left');
    $this->db->join('hr', 'a.no_rm = hr.no_rm', 'left');

    $this->db->where('a.no_rm !=', null);
    $this->db->where('hr.id', null);    

    if (!empty($params['no_rm'])) {
      $this->db->where('a.no_rm', $params['no_rm']);
    }

    $this->_get_datatables_query($params);

    return $this->db->get()->row_array()['total'];  
  }
}

/* End of file M_users_profile.php */

?>