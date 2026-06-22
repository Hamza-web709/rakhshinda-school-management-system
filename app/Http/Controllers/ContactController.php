<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'purpose' => ['required', 'string', 'max:80'],
            'branch' => ['nullable', 'string', 'max:80'],
            'class' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = env('CONTACT_MAIL_HOST', 'smtp.gmail.com');
            $mail->SMTPAuth = true;
            $mail->Username = env('CONTACT_MAIL_USERNAME');
            $mail->Password = env('CONTACT_MAIL_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = (int) env('CONTACT_MAIL_PORT', 587);

            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            $fromEmail = env('CONTACT_MAIL_FROM', env('CONTACT_MAIL_USERNAME'));
            $fromName = env('CONTACT_MAIL_FROM_NAME', 'Rakhshinda Group of School');
            $toEmail = env('CONTACT_MAIL_TO', env('CONTACT_MAIL_USERNAME'));

            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($toEmail, 'School Office');

            if (!empty($validated['email'])) {
                $mail->addReplyTo($validated['email'], $validated['name']);
            }

            $mail->isHTML(true);
            $mail->Subject = 'New Contact Inquiry - ' . ucfirst($validated['purpose']);

            $logoUrl = $this->getEmailLogoUrl();

            $mail->Body = $this->buildHtmlEmail($validated, $logoUrl);
            $mail->AltBody = $this->buildPlainEmail($validated);

            $mail->send();

            return back()->with(
                'contact_success',
                'Your inquiry has been sent successfully. Our school office will contact you soon.'
            );
        } catch (Exception $e) {
            return back()
                ->withInput()
                ->with('contact_error', 'Message could not be sent. Please try again later.');
        }
    }

    private function buildHtmlEmail(array $data, string $logoUrl): string
    {
        $name = e($data['name']);
        $phone = e($data['phone']);
        $email = e($data['email'] ?? 'Not provided');
        $purpose = e($data['purpose']);
        $branch = e($data['branch'] ?? 'Not selected');
        $class = e($data['class'] ?? 'Not provided');
        $message = nl2br(e($data['message']));

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Inquiry</title>

    <style>
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: #FFF7ED !important;
        }

        table {
            border-spacing: 0;
        }

        img {
            border: 0;
            outline: none;
            text-decoration: none;
        }

        @media only screen and (max-width: 600px) {
            .email-wrapper {
                padding: 0 !important;
                background: #ffffff !important;
            }

            .email-card {
                width: 100% !important;
                max-width: 100% !important;
                border-radius: 0 !important;
                border-left: 0 !important;
                border-right: 0 !important;
                box-shadow: none !important;
            }

            .email-header {
                padding: 22px 18px !important;
            }

            .header-logo-cell,
            .header-content-cell {
                display: block !important;
                width: 100% !important;
                text-align: center !important;
            }

            .header-logo-cell {
                padding-bottom: 14px !important;
            }

            .header-logo-wrap {
                margin: 0 auto !important;
            }

            .email-school-name {
                font-size: 12px !important;
                line-height: 1.25 !important;
                letter-spacing: 1px !important;
                margin-bottom: 8px !important;
            }

            .email-title {
                font-size: 25px !important;
                line-height: 1.15 !important;
                max-width: 260px !important;
                margin-left: auto !important;
                margin-right: auto !important;
            }

            .email-subtitle {
                font-size: 13px !important;
                line-height: 1.45 !important;
                max-width: 270px !important;
                margin-left: auto !important;
                margin-right: auto !important;
            }

            .email-body {
                padding: 22px 16px !important;
            }

            .info-table {
                width: 100% !important;
                table-layout: fixed !important;
            }

            .info-label {
                width: 90px !important;
                padding: 10px 6px !important;
                font-size: 13px !important;
                line-height: 1.35 !important;
                vertical-align: top !important;
            }

            .info-value {
                padding: 10px 6px !important;
                font-size: 13px !important;
                line-height: 1.35 !important;
                word-break: break-word !important;
                overflow-wrap: anywhere !important;
                vertical-align: top !important;
            }

            .message-box {
                margin-top: 18px !important;
                padding: 16px !important;
                border-radius: 14px !important;
            }

            .message-title {
                font-size: 16px !important;
            }

            .message-text {
                font-size: 13px !important;
                line-height: 1.7 !important;
            }

            .email-footer {
                padding: 16px 18px !important;
                font-size: 12px !important;
                line-height: 1.5 !important;
            }
        }
    </style>
</head>

<body style="margin:0; padding:0; background:#FFF7ED;">
    <div class="email-wrapper" style="font-family: Arial, sans-serif; background:#FFF7ED; padding:24px; color:#1F2937;">
        <div class="email-card" style="max-width:720px; margin:auto; background:#ffffff; border-radius:22px; overflow:hidden; border:1px solid #ead7c5; box-shadow:0 20px 50px rgba(74,15,25,0.12);">

            <div class="email-header" style="background:#7A1E2C; padding:24px 28px;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse;">
                    <tr>
                        <td class="header-logo-cell" style="width:86px; vertical-align:middle;">
                            <table class="header-logo-wrap" role="presentation" cellpadding="0" cellspacing="0" border="0" style="width:74px; height:74px; border-radius:50%; background:#FFF7ED; border:3px solid #FCD34D;">
                                <tr>
                                    <td align="center" valign="middle" style="width:74px; height:74px; text-align:center; vertical-align:middle;">
                                        <img src="{$logoUrl}" alt="Rakhshinda Group of School" width="58" height="58" style="width:58px; height:58px; object-fit:contain; display:inline-block; vertical-align:middle; border:0; outline:none; text-decoration:none; border-radius:50%;">
                                    </td>
                                </tr>
                            </table>
                        </td>

                        <td class="header-content-cell" style="vertical-align:middle; text-align:right;">
                            <p class="email-school-name" style="margin:0 0 8px; color:#FCD34D; font-size:13px; font-weight:bold; letter-spacing:1px; text-transform:uppercase;">
                                Rakhshinda Group of School
                            </p>

                            <h2 class="email-title" style="margin:0; color:#FFF7ED; font-size:28px; line-height:1.15; font-weight:800;">
                                New Contact Inquiry
                            </h2>

                            <p class="email-subtitle" style="margin:8px 0 0; color:rgba(255,247,237,0.78); font-size:14px; line-height:1.5;">
                                A new message has been submitted from the website contact form.
                            </p>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="email-body" style="padding:28px;">
                <table class="info-table" role="presentation" cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse;">
                    <tr>
                        <td class="info-label" style="padding:12px 10px; font-weight:bold; width:170px; color:#374151;">Name</td>
                        <td class="info-value" style="padding:12px 10px; color:#1F2937; word-break:break-word; overflow-wrap:anywhere;">{$name}</td>
                    </tr>

                    <tr>
                        <td class="info-label" style="padding:12px 10px; font-weight:bold; width:170px; color:#374151;">Phone</td>
                        <td class="info-value" style="padding:12px 10px; color:#1F2937; word-break:break-word; overflow-wrap:anywhere;">{$phone}</td>
                    </tr>

                    <tr>
                        <td class="info-label" style="padding:12px 10px; font-weight:bold; width:170px; color:#374151;">Email</td>
                        <td class="info-value" style="padding:12px 10px; color:#1F2937; word-break:break-word; overflow-wrap:anywhere;">{$email}</td>
                    </tr>

                    <tr>
                        <td class="info-label" style="padding:12px 10px; font-weight:bold; width:170px; color:#374151;">Purpose</td>
                        <td class="info-value" style="padding:12px 10px; color:#1F2937; word-break:break-word; overflow-wrap:anywhere;">{$purpose}</td>
                    </tr>

                    <tr>
                        <td class="info-label" style="padding:12px 10px; font-weight:bold; width:170px; color:#374151;">Branch</td>
                        <td class="info-value" style="padding:12px 10px; color:#1F2937; word-break:break-word; overflow-wrap:anywhere;">{$branch}</td>
                    </tr>

                    <tr>
                        <td class="info-label" style="padding:12px 10px; font-weight:bold; width:170px; color:#374151;">Class / Grade</td>
                        <td class="info-value" style="padding:12px 10px; color:#1F2937; word-break:break-word; overflow-wrap:anywhere;">{$class}</td>
                    </tr>
                </table>

                <div class="message-box" style="margin-top:22px; padding:20px; border-radius:18px; background:#FFF7ED; border:1px solid #ead7c5;">
                    <h3 class="message-title" style="margin:0 0 12px; color:#7A1E2C; font-size:18px; line-height:1.3;">
                        Message
                    </h3>

                    <p class="message-text" style="margin:0; line-height:1.8; color:#374151; word-break:break-word; overflow-wrap:anywhere;">
                        {$message}
                    </p>
                </div>
            </div>

            <div class="email-footer" style="padding:18px 28px; background:#4A0F19; color:rgba(255,247,237,0.75); font-size:13px; text-align:center;">
                This email was generated from the Rakhshinda Group of School website contact form.
            </div>

        </div>
    </div>
</body>
</html>
HTML;
    }

    private function getEmailLogoUrl(): string
    {
        $configuredLogoUrl = trim((string) env('CONTACT_MAIL_LOGO_URL', ''));

        if ($configuredLogoUrl !== '') {
            return $configuredLogoUrl;
        }

        // Gmail cannot load localhost or 127.0.0.1 images. For local email testing,
        // use CONTACT_MAIL_LOGO_URL with a public temporary image URL, or set APP_URL
        // to a public ngrok HTTPS URL such as https://your-ngrok-url.ngrok-free.app.
        return rtrim(config('app.url'), '/') . '/assets/images/rps-logo.png';
    }

    private function buildPlainEmail(array $data): string
    {
        return
            "New Contact Inquiry\n\n" .
            "Name: {$data['name']}\n" .
            "Phone: {$data['phone']}\n" .
            "Email: " . ($data['email'] ?? 'Not provided') . "\n" .
            "Purpose: {$data['purpose']}\n" .
            "Branch: " . ($data['branch'] ?? 'Not selected') . "\n" .
            "Class: " . ($data['class'] ?? 'Not provided') . "\n\n" .
            "Message:\n{$data['message']}";
    }
}
