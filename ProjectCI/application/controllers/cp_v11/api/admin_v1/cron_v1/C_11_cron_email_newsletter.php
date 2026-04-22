<?php
defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class C_11_cron_email_newsletter extends ApiDevController
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('cp_v11/admin_v1/cron_v1/M_11_cron_email_newsletter', 'cron_email');
    }

    public function index_get()
    {
        $company = $this->get('id_company');
        $newsletter = $this->get('id_master_newsletter');
        $limit = $this->get('limit_sending') ?? 10;

        if (!$company || !$newsletter) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid parameters'
            ], RestController::HTTP_BAD_REQUEST);
            return;
        }

        $params = [
            'id_company'                => $company,
            'id_master_newsletter'      => $newsletter,
            'limit'                     => $limit,
        ];

        $get_company = $this->cron_email->get_company($params);
        if (!$get_company) {
            $this->response([
                'status' => 404,
                'message' => 'Company not found'
            ], RestController::HTTP_NOT_FOUND);
            return;
        }
        $get_newsletter = $this->cron_email->get_email_newsletter($params);
        if (!$get_newsletter) {
            $this->response([
                'status' => 404,
                'message' => 'Email Newsletter not found'
            ], RestController::HTTP_NOT_FOUND);
            return;
        }

        $emails = $this->cron_email->get_unsent_emails($params);
        if (empty($emails)) {
            $this->response([
                'status' => 204,
                'message' => 'No emails found or all have already received the newsletter'
            ], RestController::HTTP_OK);
            return;
        }

        $host = $get_company[0]['companyHost'];
        $port = $get_company[0]['companyPort'];
        $sender_id = $get_company[0]['id'];
        $sender_name = $get_company[0]['companyName'];
        $sender_email = $get_company[0]['companyEmail'];
        $sender_password = $get_company[0]['companyPassword'];
        $sender_reply = $get_company[0]['companyReplyEmail'];
        $newsletter_subject = $get_newsletter[0]['email_subject'];
        $newsletter_body = $get_newsletter[0]['email_body'];
        $sendedCount = 0;
        $sendedEmails = [];

        $mail = new PHPMailer(true);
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
                    'tipe_send_email'            => 'API'
                ];
                $this->cron_email->insert_log($log);
                $sendedCount++;
                $sendedEmails[] = [
                    'name' => $e['firstName'] . " " . $e['lastName'],
                    'email' => $e['emails'],
                ];
            } else {
                $this->response([
                    'status' => 500,
                    'message' => 'Failed to send email to ' . $e['emails'] . ': ' . $mail->ErrorInfo
                ], RestController::HTTP_INTERNAL_SERVER_ERROR);
                return;
            }
            $mail->clearAddresses();
        }
        $this->response([
            'status' => 200,
            'data' => [
                'successfully_sent' => $sendedEmails
            ],
            'message' => 'Emails sent successfully to ' . $sendedCount . ' recipients'
        ], RestController::HTTP_OK);
    }
}
