<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_68_9856_stats_kunj_lab extends CI_Model
{

  protected $table = '9859_mgt_stats_kunj msk';

  public function insert_stats_kunj_lab($data)
  {
    $this->db->insert('9859_mgt_stats_kunj', $data);

    return $this->db->insert_id();
  }

  public function get_all_stats_kunj_lab()
  {
    // $this->db->select("*");
    $this->db->select("msk.id, msk.stats_order_lab, msk.kunj_lab_baru, msk.kunj_lab_lama, msk.kunj_lab_total, msk.order_lab_hematologi, msk.order_lab_kimia_darah, msk.order_lab_elektrolit, msk.order_lab_analisa_gas_darah, msk.order_lab_imunorelogi, msk.order_lab_urinalisa, msk.order_lab_faeces, msk.order_lab_pcr, msk.order_lab_antigen, msk.order_lab_total");
    $this->db->from($this->table);


    return $this->db->get()->result();
  }

  public function get_data($id = null)
  {
    if ($id === null) {
      $this->db->select("msk.id, msk.stats_order_lab, msk.kunj_lab_baru, msk.kunj_lab_lama, msk.kunj_lab_total, msk.order_lab_hematologi, msk.order_lab_kimia_darah, msk.order_lab_elektrolit, msk.order_lab_analisa_gas_darah, msk.order_lab_imunorelogi, msk.order_lab_urinalisa, msk.order_lab_faeces, msk.order_lab_pcr, msk.order_lab_antigen, msk.order_lab_total");
    }else{
      $this->db->select("msk.id, msk.stats_order_lab, msk.kunj_lab_baru, msk.kunj_lab_lama, msk.kunj_lab_total, msk.order_lab_hematologi, msk.order_lab_kimia_darah, msk.order_lab_elektrolit, msk.order_lab_analisa_gas_darah, msk.order_lab_imunorelogi, msk.order_lab_urinalisa, msk.order_lab_faeces, msk.order_lab_pcr, msk.order_lab_antigen, msk.order_lab_total");
      $this->db->where('msk.id', $id);
    }

    $this->db->from($this->table);


    return $this->db->get()->result();
  }
}
