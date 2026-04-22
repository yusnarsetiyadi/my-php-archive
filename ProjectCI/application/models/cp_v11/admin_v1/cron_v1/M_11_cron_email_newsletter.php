<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_11_cron_email_newsletter extends CI_Model
{
    protected $column_order = ['a.id_master_email_newsletter', 'a.email', 'a.email_sent_date'];
    protected $column_search = ['a.id_master_email_newsletter', 'a.email', 'a.email_sent_date'];
    protected $order = ['a.id' => 'ASC'];

    public function get_serverside($filter)
    {
        $this->db->select('
            a.id_master_email_newsletter,
            a.email as emailRecipent,
            a.email_sent_date as sentDate,            
            a.name_master_company as companyName,
            a.noreply_email_sender as companyEmail,
            a.email_reply_to as companyReplyEmail,
            a.tipe_send_email as tipeLog,
            b.email_subject as newsletterSubject
        ');
        $this->db->from('log_email_newsletter a');
        $this->db->join('master_email_newsletter b', 'a.id_master_email_newsletter = b.id', 'left');
        if ($this->input->get('company') != null) {
            $this->db->where('id_master_company', $this->input->get('company'));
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

            $column_order_ui = $filter['order_column'] - 1;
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
            a.id_master_email_newsletter,
            a.email,
            a.email_sent_date
        ');
        $this->db->from('log_email_newsletter a');
        if ($this->input->get('company') != null) {
            $this->db->where('id_master_company', $this->input->get('company'));
        }
        if (!isset($filter['offset'])) {
            $filter['offset'] = '0';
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
            a.id_master_email_newsletter,
            a.email,
            a.email_sent_date
        ');
        $this->db->from('log_email_newsletter a');
        if (!isset($filter['offset'])) {
            $filter['offset'] = '0';
        }

        if (isset($filter['limit']) && $filter['limit'] > 0) {
            $this->db->limit($filter['limit'], $filter['offset']);
        }
        return $this->db->get()->num_rows();
    }

    public function get_company($params)
    {
        $this->db->select('
            id,
            name as companyName,
            noreply_email_sender as companyEmail,
            noreply_email_password as companyPassword,
            noreply_email_port as companyPort,
            noreply_email_url as companyHost,
            email_reply_to as companyReplyEmail
        ');
        $this->db->from('cp_master_company');
        if (!empty($params['id_company'])) {
            $this->db->where('id', $params['id_company']);
        }
        if (!empty($params['search'])) {
            $this->db->like('noreply_email_sender', $params['search']);
        }
        if (isset($params['limit']) && isset($params['offset'])) {
            $this->db->limit($params['limit'], $params['offset']);
        }
        $result = $this->db->get()->result_array();

        return $result;
    }

    public function get_email_newsletter($params)
    {
        $this->db->select('
            id,
            email_subject,
            email_body
        ');
        $this->db->from('master_email_newsletter');
        if (!empty($params['id_master_newsletter'])) {
            $this->db->where('id', $params['id_master_newsletter']);
        }
        if (!empty($params['search'])) {
            $this->db->like('email_subject', $params['search']);
        }
        if (isset($params['limit']) && isset($params['offset'])) {
            $this->db->limit($params['limit'], $params['offset']);
        }
        $result = $this->db->get()->result_array();

        return $result;
    }

    public function get_unsent_emails($params)
    {
        $exist = [];
        $ignore = ['CLIENTS', 'UNSUB'];
        $this->db->select('email');
        $this->db->from('log_email_newsletter');
        $this->db->where('id_master_email_newsletter', $params['id_master_newsletter']);
        $get_exist = $this->db->get()->result_array();
        foreach ($get_exist as $e) {
            $exist[] = $e['email'];
        }

        $this->db->select('
        id,
        emails,
        first_name as firstName,
        last_name as lastName,
        ');
        $this->db->from('emails');
        if (!empty($exist)) {
            $this->db->where_not_in('emails', $exist);
        }
        $this->db->group_start();
        $this->db->where_not_in('active', $ignore);
        $this->db->or_where('active IS NULL');
        $this->db->group_end();
        $this->db->limit($params['limit']);
        $this->db->order_by('id', 'asc');
        $result = $this->db->get()->result_array();

        return $result;
    }

    public function insert_log($data)
    {
        $this->db->trans_start();
        $this->db->insert('log_email_newsletter', $data);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $response = [
                'code'      => 500,
                'message'   => 'Internal Error',
            ];
        } else {
            $this->db->trans_commit();
            $response = [
                'code'      => 201,
                'message'   => 'Success Created',
            ];
        }

        return $response;
    }

    public function get_all_log()
    {
        $this->db->select('
            a.id_master_email_newsletter,
            a.email,
            a.email_sent_date,
            b.email_subject
        ');
        $this->db->from('log_email_newsletter a');
        $this->db->join('master_email_newsletter b', 'a.id_master_email_newsletter = b.id', 'left');
        $result = $this->db->get()->result_array();

        return $result;
    }

    public function pdf()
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

        $data['title'] = "Log Cron Email Newsletter";
        $data['data'] = $this->get_serverside(null)['result'];
        $html = $this->load->view($this->_view . '/pdf', $data, true);
        $name = '11_cron_email_newsletter.pdf';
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
