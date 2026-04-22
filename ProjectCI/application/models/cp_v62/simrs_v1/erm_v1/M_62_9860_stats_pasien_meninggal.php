<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_62_9860_stats_pasien_meninggal extends CI_Model
{
    // Begin Datatable
    protected $table = '9860_stats_pasien_meninggal';

    public function get_serverside($filter)
    {
        $this->db->select('
            a.id, 
            a.meninggal_tanggal, 
            a.no_rm, 
            a.pasien_nama, 
            a.pasien_klasifikasi,
            a.pasien_umur,
            a.pasien_gender,
            a.meninggal_48jam,
            a.unit,
            a.diagnosa,
        ');
        $this->db->from("{$this->table} a");
        if (!empty($filter['id'])) {
            $this->db->where('id', $filter['id']);
        }
        if (!isset($filter['offset'])) {
            $filter['offset'] = '0';
        }
        if (isset($filter['limit']) && $filter['limit'] > 0) {
            $this->db->limit($filter['limit'], $filter['offset']);
        }
        $this->_get_datatables_query($filter);
        $result = $this->db->get()->result_array();
        return [
            'result'        => $result,
            'record_total'  => $this->_getTotal($filter),
            'record_filter' => $this->_getFiltered($filter),
        ];
    }
    private function _get_datatables_query($filter)
    {
        $i = 0;
        if (isset($filter['search']) && $filter['search'] != null) {
            $this->db->group_start();
            foreach ($this->column_search as $item) {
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
            $column_order_ui = $filter['order_column'];
        }

        if (isset($filter['order_column'])) {
            $this->db->order_by($this->column_order[$column_order_ui], $filter['order_dir']);
        }
        if (isset($filter['order'])) {
            $this->db->order_by(key($filter['order']), $filter['order'][key($filter['order'])]);
        }
    }
    private function _getFiltered($filter)
    {
        $this->db->select('
            a.id,
        ');
        $this->db->from("{$this->table} a");
        if (!empty($filter['id'])) {
            $this->db->where('id', $filter['id']);
        }
        if (isset($filter['limit']) && $filter['limit'] > 0) {
            $this->db->limit($filter['limit'], $filter['offset']);
        }
        $this->_get_datatables_query($filter);
        return $this->db->get()->num_rows();
    }
    private function _getTotal($filter)
    {
        $this->db->select('
            a.id,
        ');
        $this->db->from("{$this->table} a");
        if (isset($filter['limit']) && $filter['limit'] > 0) {
            $this->db->limit($filter['limit'], $filter['offset']);
        }
        if (!empty($filter['id'])) {
            $this->db->where('id', $filter['id']);
        }
        return $this->db->get()->num_rows();
    }

    // End Datatable

    public function get_all()
    {
        $query = $this->db->select('meninggal_tanggal, no_rm, pasien_nama, pasien_klasifikasi, pasien_umur, pasien_gender, meninggal_48jam, unit, diagnosa')
            ->from('9860_stats_pasien_meninggal')
            ->get();

        return $query->result();
    }

    // Add Data Pasien Meninggal
    public function insert_pasien_meninggal($data)
    {
        $this->db->insert('9860_stats_pasien_meninggal', $data);
        return $this->db->insert_id();
    }


    public function update_pasien_meninggal($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('9860_stats_pasien_meninggal', $data);
    }

    // Delete Data Pasien Meninggal
    public function delete_pasien_meninggal($id)
    {
        if (empty($id)) {
            throw new Exception("Invalid ID provided.");
        }

        $this->db->where('id', $id);
        if ($this->db->delete('9860_stats_pasien_meninggal')) {
            return true;
        } else {
            $error = $this->db->error();
            throw new Exception("Failed to delete data. Error: " . $error['message']);
        }
    }

    public function pdf($params = null)
    {
        $mpdf = new \Mpdf\Mpdf([
            'format'           => 'A4',
            'mode'             => 'utf-8',
            'default_font'     => 'arial',
            'orientation'      => 'P',
            'setAutoTopMargin' => 'stretch',
            'default_font_size'   => 8,
            'defaultheaderline'   => 0,
            'defaultfooterline'   => 0,
            'margin_left'         => 10,
            'margin_right'        => 10,
            'margin_top'          => 10,
            'margin_bottom'       => 15,
        ]);

        $data['title'] = "Laporan Kematian Pasien";
        $data['data'] = $this->m_62_9860_stats_pasien_meninggal->get_all();
        $html = $this->load->view($this->_view . '/pdf', $data, true);
        $name = '9860_stats_pasien_meninggal.pdf';

        $mpdf->SetDisplayMode('fullpage');
        $mpdf->WriteHTML($html);
        $mpdf->Output($name, 'I');
        $mpdf->Output(FCPATH . "application/logs/{$name}", 'F');
        $pdf_file = fopen(FCPATH . "application/logs/{$name}", 'r');
        $pdf = fread($pdf_file, filesize(FCPATH . 'application/logs/' . $name));
        $pdf = base64_encode($pdf);
        unlink(FCPATH . "application/logs/{$name}");
        return $pdf;
    }
}
