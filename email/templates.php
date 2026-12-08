<?php
    // HTML layouts for the emails the portal sends (screens 09.01 to 09.05).
    // Emails can't use Tailwind, so every style is written inline.

    include_once __DIR__ . '/sending.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/helpers.php';

    // The frame of every email: logo, heading, text, content, button and footer
    function emailTemplate($heading, $intro, $content = '', $buttonText = '', $buttonLink = '') {
        $button = '';
        if ($buttonText != '') {
            $button = '<a href="' . $buttonLink . '" style="display:inline-block;padding:12px 22px;border-radius:10px;background:#C2570A;color:#ffffff;font-weight:600;font-size:14px;text-decoration:none;">' . $buttonText . '</a>';
        }

        return '
        <div style="margin:0;padding:32px 16px;background:#F6F5F3;font-family:Inter,Arial,sans-serif;">
            <div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:20px;overflow:hidden;border:1px solid #EFEDEA;">
                <div style="padding:24px 32px;border-bottom:1px solid #EFEDEA;">
                    <div style="font-size:14px;font-weight:500;color:#6E6E6E;line-height:18px;">University</div>
                    <div style="font-size:20px;font-weight:700;color:#F58220;line-height:24px;">Event Portal</div>
                </div>
                <div style="padding:32px;">
                    <h1 style="margin:0 0 12px;font-size:24px;line-height:32px;color:#232220;">' . $heading . '</h1>
                    <p style="margin:0 0 24px;font-size:15px;line-height:24px;color:#57534E;">' . $intro . '</p>
                    ' . $content . '
                    ' . $button . '
                </div>
                <div style="padding:20px 32px;background:#232220;color:#A8A29E;font-size:12px;line-height:18px;">
                    Faculty of Technology, Rajarata University of Sri Lanka<br>
                    You got this email because you have an account on the University Event Portal.
                </div>
            </div>
        </div>';
    }

    // A box with a big code inside (used for the OTP email, 09.01)
    function emailCodeBox($code) {
        return '<div style="margin:0 0 24px;padding:20px;border-radius:14px;background:#FFF5EC;text-align:center;font-size:32px;font-weight:700;letter-spacing:10px;color:#232220;">' . $code . '</div>';
    }

    // Rows of "label: value" (used in many emails)
    function emailFacts($facts) {
        $rows = '';
        foreach ($facts as $label => $value) {
            $rows .= '<tr>
                <td style="padding:8px 0;font-size:13px;color:#78716C;width:120px;">' . $label . '</td>
                <td style="padding:8px 0;font-size:14px;font-weight:600;color:#232220;">' . $value . '</td>
            </tr>';
        }
        return '<table style="width:100%;margin:0 0 24px;border-collapse:collapse;">' . $rows . '</table>';
    }

    // The ticket inside the confirmation email (09.02)
    function ticketEmailBox($ticket) {
        $facts = emailFacts([
            'Event' => e($ticket['event_name']),
            'Date' => niceDate($ticket['event_date']),
            'Time' => niceTime($ticket['event_time']),
            'Venue' => e($ticket['event_venue']),
            'Attendee' => e($ticket['f_name'] . ' ' . $ticket['l_name']),
        ]);

        return '<div style="margin:0 0 24px;border:1px solid #E7E5E2;border-radius:16px;overflow:hidden;">
            <div style="padding:16px 20px;background:#F58220;color:#ffffff;font-size:13px;font-weight:600;letter-spacing:1px;">YOUR TICKET</div>
            <div style="padding:16px 20px 0;">' . $facts . '</div>
            <div style="padding:16px 20px;background:#FFF5EC;text-align:center;">
                <div style="font-size:11px;font-weight:600;letter-spacing:1px;color:#9A4508;">TICKET CODE</div>
                <div style="font-size:22px;font-weight:700;color:#232220;">' . e($ticket['ticket_code']) . '</div>
                <div style="font-size:12px;color:#78716C;">Open the ticket to show its QR code at the entrance.</div>
            </div>
        </div>';
    }
?>
