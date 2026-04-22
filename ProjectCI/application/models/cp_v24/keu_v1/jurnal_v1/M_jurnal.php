<?php

defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class M_jurnal extends CI_Model
{
    /** Begin Datatable */
    protected $table = 'jurnal a';
    protected $column_order = ['a.create_dated', 'a.created_date', 'a.kode_transaksi', 'a.nama_jenis_jurnal', 'a.no_coa', 'a.no_coa', 'a.jumlah_transaksi', 'a.jumlah_transaksi', 'a.ket'];
    protected $column_search = ['a.kode_transaksi', 'a.nama_jenis_jurnal', 'a.no_coa', 'a.jumlah_transaksi', 'a.ket'];
    protected $order = ['a.created_date' => 'ASC'];

    public function get_serverside($filter)
    {
        $this->db->select('
            a.*
        ');
        $this->db->from('jurnal a');
        if (!empty($filter['kode_transaksi'])) {
            $this->db->where('kode_transaksi', $filter['kode_transaksi']);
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
            a.id,
        ');
        $this->db->from('jurnal a');
        if (!empty($filter['kode_transaksi'])) {
            $this->db->where('kode_transaksi', $filter['kode_transaksi']);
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
            a.id,
        ');
        $this->db->from('jurnal a');
        if (!empty($filter['kode_transaksi'])) {
            $this->db->where('kode_transaksi', $filter['kode_transaksi']);
        }
        if (!isset($filter['offset'])) {
            $filter['offset'] = '0';
        }

        if (isset($filter['limit']) && $filter['limit'] > 0) {
            $this->db->limit($filter['limit'], $filter['offset']);
        }
        return $this->db->get()->num_rows();
    }
    /** End Datatable */

    // Tambah data jurnl
    public function add_process($post)
    {
        $this->db->trans_start();
        try {
            $row_debit_kredit = isset($post['debit_kredit']) ? $post['debit_kredit'] : [];

            if (sizeof($row_debit_kredit) == 0) {
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = 'At least one "DEBIT" and one "KREDIT" row is required';
                return $response;
            }

            $kode_transaksi = $this->_generate_kode_transaksi();
            $nama_jenis_jurnal = 'Jurnal Umum';
            $tanggal_transaksi = $post['tanggal_transaksi'];
            $keterangan = $post['ket'];

            $processed_data = array();

            $sum_debit = 0;
            $sum_kredit = 0;

            // Hitung total saldo debit dan kredit
            foreach ($row_debit_kredit as $index => $row) {
                $number = $post['jumlah_transaksi'][$index];
                $number = str_replace(".", "", $number);
                $number = intval($number);
                if ($row === 'DEBIT') {
                    $sum_debit += $number;
                } elseif ($row === 'KREDIT') {
                    $sum_kredit += $number;
                }
            }

            // Periksa keseimbangan total saldo debit dan kredit
            if ($sum_debit != $sum_kredit) {
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = 'Total saldo debit dan kredit harus balance';
                return $response;
            }

            foreach ($row_debit_kredit as $index => $debit_kredit) {
                $akun_id = $post['akun_debit_kredit'][$index];
                $coa = $this->get_master_coa([
                    'no_coa' => $akun_id,
                    'last_child' => 'TRUE',
                ]);
                if (empty($coa)) {
                    $response['status'] = 400;
                    $response['message'] = 'Data coa ' . $akun_id . ' tidak ditemukan';
                    return $response;
                }
                $coa = $coa[0];
                $no_coa_utama = $coa['no_coa_utama'];
                $no_coa_head = $coa['no_coa_head'];
                $no_coa = $coa['no_coa'];
                $nama_akun_coa = $coa['nama_akun_coa'];
                $jumlah_transaksi = $post['jumlah_transaksi'][$index];

                $row_data = array(
                    "id_ref_accounting_jenis_jurnal" => 1,
                    "no_coa_utama"                   => $no_coa_utama,
                    "no_coa_head"                    => $no_coa_head,
                    "no_coa"                         => $no_coa,
                    "nama_akun_coa"                  => $nama_akun_coa,
                    "debit_kredit"                   => $debit_kredit,
                    'nama_jenis_jurnal'              => $nama_jenis_jurnal,
                    'tanggal_transaksi'              => $tanggal_transaksi,
                    'ket'                            => $keterangan,
                    'kode_transaksi'                 => $kode_transaksi,
                    'jumlah_transaksi'               => $jumlah_transaksi,
                );

                $inserted_id = $this->insert_jurnal($row_data);
                $processedData[] = $row_data;

                $this->insert_jurnal_log(
                    [
                        "id_ref_accounting_jenis_jurnal" => 1,
                        "no_coa_utama"                   => $no_coa_utama,
                        "no_coa_head"                    => $no_coa_head,
                        "no_coa"                         => $no_coa,
                        "nama_akun_coa"                  => $nama_akun_coa,
                        "debit_kredit"                   => $debit_kredit,
                        "jumlah_transaksi"               => $jumlah_transaksi,
                        'ket'                            => $keterangan,
                        "kode_transaksi"                 => $kode_transaksi,
                        "tanggal_transaksi"              => $tanggal_transaksi,
                    ]
                );
            }

            $this->db->trans_complete(); // Akhiri transaksi

            if ($this->db->trans_status() === FALSE) {
                // Transaksi gagal, tangani kesalahan
                $response['status'] = 400;
                $response['message'] = 'Gagal tambah data';
            } else {
                // Transaksi berhasil, komit perubahan
                $response['status'] = 200;
                $response['message'] = 'Berhasil tambah data';
            }
            return $response;
        } catch (Exception $exception) {
            $this->db->trans_rollback();
            $response = [
                "status"        => 500,
                "message"       => $exception->getMessage(),
                "data"            => null
            ];
            return $response;
        }
    }

    public function edit_process($post)
    {
        $this->db->trans_start();

        try {
            $kode_transaksi = $post['kode_transaksi'];
            $row_debit_kredit = isset($post['debit_kredit']) ? $post['debit_kredit'] : [];

            if (sizeof($row_debit_kredit) == 0) {
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = 'At least one "DEBIT" and one "KREDIT" row is required';
                return $response;
            }

            $jurnal_list = $this->get_serverside(['kode_transaksi' => $kode_transaksi])['result'];
            if (empty($jurnal_list)) {
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = 'Kode transaksi tidak ditemukan';
                return $response;
            }

            $nama_jenis_jurnal = 'Jurnal Umum';
            $tanggal_transaksi = $post['tanggal_transaksi'];
            $keterangan = $post['ket'];

            $processed_data = array();

            $sum_debit = 0;
            $sum_kredit = 0;

            // Hitung total saldo debit dan kredit
            foreach ($row_debit_kredit as $index => $row) {
                $number = $post['jumlah_transaksi'][$index];
                $number = str_replace(".", "", $number);
                $number = intval($number);
                if ($row === 'DEBIT') {
                    $sum_debit += $number;
                } elseif ($row === 'KREDIT') {
                    $sum_kredit += $number;
                }
            }

            // Periksa keseimbangan total saldo debit dan kredit
            if ($sum_debit != $sum_kredit) {
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = 'Total saldo debit dan kredit harus balance';
                return $response;
            }

            $this->delete_jurnal(['kode_transaksi' => $kode_transaksi]);
            $this->delete_jurnal_log(['kode_transaksi' => $kode_transaksi]);

            foreach ($row_debit_kredit as $index => $debit_kredit) {
                $akun_id = $post['akun_debit_kredit'][$index];
                $coa = $this->get_master_coa(['no_coa' => $akun_id, 'last_child' => 'TRUE']);
                if (empty($coa)) {
                    $response['status'] = 400;
                    $response['message'] = 'Data coa ' . $akun_id . ' tidak ditemukan';
                    return $response;
                }
                $coa = $coa[0];
                $no_coa_utama = $coa['no_coa_utama'];
                $no_coa_head = $coa['no_coa_head'];
                $no_coa = $coa['no_coa'];
                $nama_akun_coa = $coa['nama_akun_coa'];
                $jumlah_transaksi = $post['jumlah_transaksi'][$index];

                $row_data = array(
                    "id_ref_accounting_jenis_jurnal" => 1,
                    "no_coa_utama"                   => $no_coa_utama,
                    "no_coa_head"                    => $no_coa_head,
                    "no_coa"                         => $no_coa,
                    "nama_akun_coa"                  => $nama_akun_coa,
                    "debit_kredit"                   => $debit_kredit,
                    'nama_jenis_jurnal'              => $nama_jenis_jurnal,
                    'tanggal_transaksi'              => $tanggal_transaksi,
                    'ket'                            => $keterangan,
                    'kode_transaksi'                 => $kode_transaksi,
                    'jumlah_transaksi'               => $jumlah_transaksi,
                );

                $inserted_id = $this->insert_jurnal($row_data);
                $processedData[] = $row_data;

                $this->insert_jurnal_log(
                    [
                        "id_ref_accounting_jenis_jurnal" => 1,
                        "no_coa_utama"                   => $no_coa_utama,
                        "no_coa_head"                    => $no_coa_head,
                        "no_coa"                         => $no_coa,
                        "nama_akun_coa"                  => $nama_akun_coa,
                        "debit_kredit"                   => $debit_kredit,
                        "jumlah_transaksi"               => $jumlah_transaksi,
                        'ket'                            => $keterangan,
                        "kode_transaksi"                 => $kode_transaksi,
                        "tanggal_transaksi"              => $tanggal_transaksi,
                    ]
                );
            }

            $this->db->trans_complete(); // Akhiri transaksi

            if ($this->db->trans_status() === FALSE) {
                // Transaksi gagal, tangani kesalahan
                $response['status'] = 400;
                $response['message'] = 'Gagal edit data';
            } else {
                // Transaksi berhasil, komit perubahan
                $response['status'] = 200;
                $response['message'] = 'Berhasil edit data';
            }
            return $response;
        } catch (Exception $exception) {
            $this->db->trans_rollback();
            $response = [
                "status"        => 500,
                "message"       => $exception->getMessage(),
                "data"            => null
            ];
            return $response;
        }
    }

    public function delete_process($post)
    {
        try {
            $kode_transaksi = isset($post['kode_transaksi']) ? $post['kode_transaksi'] : '';

            if ($kode_transaksi == null || $kode_transaksi == "") {
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "Kode transaksi must be sent";
                return $response;
            }

            $jurnal_list = $this->m_jurnal->get_serverside(['kode_transaksi' => $kode_transaksi])['result'];
            if (empty($jurnal_list)) {
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = 'Kode transaksi tidak ditemukan';
                return $response;
            }

            $this->delete_jurnal_log(['kode_transaksi' => $kode_transaksi]);
            $this->delete_jurnal(['kode_transaksi' => $kode_transaksi]);
            $response['status'] = 200;
            $response["message"] = "Berhasil hapus data";
            return $response;
        } catch (Exception $exception) {
            $response = [
                "status"        => 500,
                "message"       => $exception->getMessage(),
                "data"            => null
            ];
            return $response;
        }
    }

    public function delete_jurnal($params)
    {
        if (empty($params)) {
            return false;
        }
        if (!empty($params['kode_transaksi'])) {
            $this->db->where('kode_transaksi', $params['kode_transaksi']);
        }
        if (!empty($params['id'])) {
            $this->db->where('id', $params['id']);
        }
        return $this->db->delete('jurnal');
    }

    public function insert_jurnal($data)
    {
        $this->db->insert('jurnal', $data);
        return $this->db->insert_id();
    }

    public function get_all()
    {
        $this->db->select(" j.id, j.kode_transaksi, j.tanggal_transaksi, 
                            j.nama_jenis_jurnal, j.nama_akun_coa, j.debit_kredit, 
                            j.jumlah_transaksi, j.no_coa, j.ket");
        $this->db->from($this->table);
        $this->db->order_by('j.created_date', 'DESC');
        $this->db->order_by('j.kode_transaksi', 'ASC');
        $this->db->order_by('j.debit_kredit', 'ASC');

        return $this->db->get()->result_array();
    }

    /** Begin Log */

    public function insert_jurnal_log($data)
    {
        return $this->db->insert('jurnal_log', $data);
    }

    public function delete_jurnal_log($params)
    {
        if (empty($params)) {
            return false;
        }
        if (!empty($params['kode_transaksi'])) {
            $this->db->where('kode_transaksi', $params['kode_transaksi']);
        }
        if (!empty($params['id'])) {
            $this->db->where('id', $params['id']);
        }
        return $this->db->delete('jurnal_log');
    }

    /** End Log */


    /** Begin Master COA */
    public function get_master_coa($params)
    {
        $this->db->select('
            id, 
            no_coa, 
            no_coa_head, 
            is_last_child, 
            prefix_coa, 
            posisi_normal, 
            no_coa_alias, 
            no_coa_utama, 
            nama_akun_coa, 
            saldo_awal, 
            tgl_saldo_awal, 
            jenis_coa, 
            id_master_coa_when_entry, 
            id_ref_payment, 
            last_child, 
            level, 
            is_active, 
            is_default, 
            persen, 
            del_date, 
            pembagian_persen, 
            pembagian_no_coa, 
            penambahan_no_coa, 
            alamat, 
            no_telp, 
            no_fax, 
            id_ref_tarif_jasmed, 
            jenis_tarif, 
            spesialisasi, 
            id_tarif_group
        ');
        $this->db->from('master_coa');
        if (!empty($params['id'])) {
            $this->db->where('id', $params['id']);
        }
        if (!empty($params['no_coa'])) {
            $this->db->where('no_coa', $params['no_coa']);
        }
        if (!empty($params['last_child'])) {
            $this->db->where('last_child', $params['last_child']);
        }
        $result = $this->db->get()->result_array();;

        return $result;
    }

    private function _generate_kode_transaksi()
    {
        // Generate random code for kode_transaksi
        $characters = '123456789ABCDEFGHJKLMNPQRSTUVWXYZ'; // Excluding O, 0, L, I, 2, Z, 9, 6, G
        $length = 6;
        $random_code = '';
        for ($i = 0; $i < $length; $i++) {
            $random_code .= $characters[rand(0, strlen($characters) - 1)];
        }

        // Generate formatted kode_transaksi
        $date = date('ymd');
        $kode_transaksi = "JU/{$date}/{$random_code}";

        return $kode_transaksi;
    }

    /** End Master COA */

    public function pdf($params)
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

        $data['title'] = "Jurnal";
        $data['data'] = $this->get_serverside(null)['result'];
        $html = $this->load->view($this->_view . '/pdf', $data, true);
        $name = 'PDF_JURNAL.pdf';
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
