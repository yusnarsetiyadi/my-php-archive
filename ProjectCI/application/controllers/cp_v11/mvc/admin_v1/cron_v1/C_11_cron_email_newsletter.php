<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class C_11_cron_email_newsletter extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v11/contents/admin_v1/cron_v1/11_cron_email_newsletter/';
        $this->load->model('cp_v11/admin_v1/cron_v1/M_11_cron_email_newsletter', 'cron_email');

        $this->navbar = [
            'nb3_aktif' => 'CP V11',
            'nb2_aktif' => 'Admin V1',
            'nb1_aktif' => 'Cron V1',
        ];
    }

    public function index()
    {
        $data['title']      =  "Cron Email Newsletter";
        $data['url']        =  base_url($this->_class);
        $data['contents']   =  $this->_view . '/index';
        $data['company']    =  $this->cron_email->get_company(null);
        $data['newsletter'] =  $this->cron_email->get_email_newsletter(null);

        $data['js'] = [
            $this->_assets . 'web/cp_v11/admin_v1/cron_v1/11_cron_email_newsletter/js/index.js'
        ];

        $this->load->view('web/cp_v11/layout/master', $data);
    }

    public function get_data()
    {
        $value = $this->_getValue();
        $json = [
            'draw' => $this->input->get('draw'),
            'recordsTotal' => $value['record_total'],
            'recordsFiltered' => $value['record_filter']
        ];
        $draw = $this->input->get('draw');
        $start = $this->input->get('start');

        $data = [];
        $i = $start;
        foreach ($value['result'] as $item) {
            $i++;
            $row = [];
            $row[] = $i;
            $row[] = $item['companyName'];
            $row[] = $item['companyEmail'];
            $row[] = $item['emailRecipent'];
            $row[] = $item['newsletterSubject'];
            $row[] = $item['tipeLog'];
            $row[] = $item['sentDate'];
            $data[] = $row;
        }

        $json['data'] = $data;
        $json['csrf_token_hash'] = $this->security->get_csrf_hash();
        echo json_encode($json);
    }

    function _getValue($paging = TRUE)
    {
        $params = [
            'offset'                => $this->input->get('start'),
            'limit'                 => $this->input->get('length'),
        ];
        if ($_GET['search']['value']) {
            $params['search'] = $_GET['search']['value'] ? $_GET['search']['value'] : '';
        }

        if (!$paging) {
            unset($params['offset']);
            unset($params['limit']);
        }
        $value = $this->cron_email->get_serverside($params);
        return $value;
    }

    public function sent_newsletter()
    {
        $get = $this->input->get();
        if (empty($get)) {
            $response = [
                'code'      => 400,
                'message'   => "Bad Request",
            ];
            echo json_encode($response);
            return;
        }

        $params = [
            'id_company'                => $get['company'],
            'id_master_newsletter'      => $get['newsletter'],
            'limit'                     => ($get['limit'] ?? 10),
        ];
        $get_company = $this->cron_email->get_company($params);
        $get_newsletter = $this->cron_email->get_email_newsletter($params);

        $host = $get_company[0]['companyHost'];
        $port = $get_company[0]['companyPort'];
        $sender_id          = $get_company[0]['id'];
        $sender_name        = $get_company[0]['companyName'];
        $sender_email       = $get_company[0]['companyEmail'];
        $sender_password    = $get_company[0]['companyPassword'];
        $sender_reply       = $get_company[0]['companyReplyEmail'];
        $newsletter_subject = $get_newsletter[0]['email_subject'];
        $newsletter_body    = $get_newsletter[0]['email_body'];

        $emails = $this->cron_email->get_unsent_emails($params);
        if (empty($emails)) {
            $response = [
                'status' => 500,
                'message' => "All emails have already been sent."
            ];
            echo json_encode($response);
            return;
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'ssl://' . $host;
            $mail->SMTPAuth   = true;
            $mail->Username   = $sender_email;
            $mail->Password   = $sender_password;
            $mail->Port       = $port;

            $mail->setFrom($sender_email, $sender_name);
            $mail->addReplyTo($sender_reply);
            $mail->Subject = $newsletter_subject;
            $mail->Body    = $newsletter_body;
            $mail->isHTML(true);

            foreach ($emails as $e) {
                $mail->addAddress($e['emails']);

                if ($mail->send()) {
                    $log = [
                        'id_master_email_newsletter' => $get_newsletter[0]['id'],
                        'email'                      => $e['emails'],
                        'email_sent_date'            => date('Y-m-d H:i:s'),
                        'id_master_company'          => $sender_id,
                        'name_master_company'        => $sender_name,
                        'noreply_email_sender'       => $sender_email,
                        'email_reply_to'             => $sender_reply,
                        'tipe_send_email'            => 'MVC'
                    ];
                    $this->cron_email->insert_log($log);
                } else {
                    echo 'Mailer Error: ' . $mail->ErrorInfo;
                }
                $mail->clearAddresses();
            }

            $response = [
                'status' => 200,
                'message' => "Success"
            ];
        } catch (Exception $e) {
            $response = [
                'status' => 500,
                'message' => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"
            ];
        }
        echo json_encode($response);
    }

    public function cron_sent_newsletter($company, $newsletter, $limit)
    {
        $params = [
            'id_company'                => $company,
            'id_master_newsletter'      => $newsletter,
            'limit'                     => $limit,
        ];
        $get_company = $this->cron_email->get_company($params);
        $get_newsletter = $this->cron_email->get_email_newsletter($params);

        $host = $get_company[0]['companyHost'];
        $port = $get_company[0]['companyPort'];
        $sender_id          = $get_company[0]['id'];
        $sender_name        = $get_company[0]['companyName'];
        $sender_email       = $get_company[0]['companyEmail'];
        $sender_password    = $get_company[0]['companyPassword'];
        $sender_reply       = $get_company[0]['companyReplyEmail'];
        $newsletter_subject = $get_newsletter[0]['email_subject'];
        $newsletter_body    = $get_newsletter[0]['email_body'];

        $emails = $this->cron_email->get_unsent_emails($params);
        if (empty($emails)) {
            $response = [
                'status' => 500,
                'message' => "All emails have already been sent."
            ];
            echo json_encode($response);
            return;
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'ssl://' . $host;
            $mail->SMTPAuth   = true;
            $mail->Username   = $sender_email;
            $mail->Password   = $sender_password;
            $mail->Port       = $port;

            $mail->setFrom($sender_email, $sender_name);
            $mail->addReplyTo($sender_reply);
            $mail->Subject = $newsletter_subject;
            $mail->Body    = $newsletter_body;
            $mail->isHTML(true);

            foreach ($emails as $e) {
                $mail->addAddress($e['emails']);

                if ($mail->send()) {
                    $log = [
                        'id_master_email_newsletter' => $get_newsletter[0]['id'],
                        'email'                      => $e['emails'],
                        'email_sent_date'            => date('Y-m-d H:i:s'),
                        'id_master_company'          => $sender_id,
                        'name_master_company'        => $sender_name,
                        'noreply_email_sender'       => $sender_email,
                        'email_reply_to'             => $sender_reply,
                        'tipe_send_email'            => 'MVC'
                    ];
                    $this->cron_email->insert_log($log);
                } else {
                    echo 'Mailer Error: ' . $mail->ErrorInfo;
                }
                $mail->clearAddresses();
            }

            $response = [
                'status' => 200,
                'message' => "Success"
            ];
        } catch (Exception $e) {
            $response = [
                'status' => 500,
                'message' => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"
            ];
        }
        echo json_encode($response);
    }

    public function pdf()
    {
        $pdf = $this->cron_email->pdf();
        header("Content-type:application/pdf");
        echo $pdf;
        exit();
    }

    public function excel()
    {
        $data = $this->cron_email->get_all_log();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $style_col = [
            'font' => ['bold' => true],
            'alignment' => [
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'top' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                'right' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                'left' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
            ]
        ];
        $style_row = [
            'alignment' => [
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'top' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                'right' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                'left' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
            ]
        ];

        $sheet->setCellValue('A1', "No");
        $sheet->getStyle('A1')->applyFromArray($style_col);

        $sheet->setCellValue('B1', "Email");
        $sheet->setCellValue('C1', "Email Subject");
        $sheet->setCellValue('D1', "Tanggal Kirim");
        $sheet->getStyle('B1')->applyFromArray($style_col);
        $sheet->getStyle('C1')->applyFromArray($style_col);
        $sheet->getStyle('D1')->applyFromArray($style_col);

        $no = 1;
        $numrow = 2;
        foreach ($data as $key => $value) {
            $sheet->setCellValue('A' . $numrow, $no);
            $sheet->getStyle('A' . $numrow)->applyFromArray($style_row);

            $sheet->setCellValue('B' . $numrow, $value["email"]);
            $sheet->setCellValue('C' . $numrow, $value["email_subject"]);
            $sheet->setCellValue('D' . $numrow, $value["email_sent_date"]);
            $sheet->getStyle('B' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('C' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('D' . $numrow)->applyFromArray($style_row);

            $no++;
            $numrow++;
        }

        $sheet->setTitle('Log Cron Email Newsletter');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="11_cron_email_newsletter.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }
}
