<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;



class Mail
{
    static function send($to, $subject, $message)
    {
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->SMTPDebug = SMTP::DEBUG_OFF;                      //Enable verbose debug output
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            $mail->Username   = 'lephamminhtriet.dmx2021@gmail.com';                     //SMTP username
            $mail->Password   = 'nmugnqatmwqzjkce';                               //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom('TDpcworkshop@gmail.com', 'DT-zone');
            $mail->addAddress($to);               //Name is optional
            $mail->addReplyTo('TDpcworkshop@gmail.com');

            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = $subject;
            $mail->Body    = $message;
            $mail->CharSet = "UTF-8";
            $mail->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public static function sendOrderEmail($to, $orderId, $status, $products, $total)
    {
       	
        $subject = "Xác nhận đơn hàng #$orderId";
        $html = '<div style="font-family: Arial, sans-serif; max-width:600px; margin:auto; border:1px solid #eee; padding:24px;">';
        $html .= '<h2 style="color:#007bff;">Cảm ơn bạn đã đặt hàng!</h2>';
        $html .= '<p>Đơn hàng của bạn đã được ghi nhận với mã <b>#' . $orderId . '</b>.</p>';
        $html .= '<p><b>Tình trạng:</b> <span style="color:#28a745;">' . $status . '</span></p>';
        $html .= '<table style="width:100%; border-collapse:collapse; margin-top:16px;">';
        $html .= '<thead><tr style="background:#f8f9fa;"><th style="padding:8px; border:1px solid #ddd;">Hình ảnh</th><th style="padding:8px; border:1px solid #ddd;">Sản phẩm</th><th style="padding:8px; border:1px solid #ddd;">Số lượng</th><th style="padding:8px; border:1px solid #ddd;">Giá</th></tr></thead>';
        $html .= '<tbody>';
        foreach ($products as $item) {
            $html .= '<tr>';
            $html .= '<td style="padding:8px; border:1px solid #ddd;"><img src="https://ronaldocapuchino.id.vn/app/views/templates/client/img/' . $item['URL'] . '" alt="' . $item['TenSanPham'] . '" style="width:60px; height:60px; object-fit:cover; border-radius:8px;"></td>';
            $html .= '<td style="padding:8px; border:1px solid #ddd;">' . $item['TenSanPham'] . '</td>';
            $html .= '<td style="padding:8px; border:1px solid #ddd; text-align:center;">' . $item['SoLuong'] . '</td>';
            $html .= '<td style="padding:8px; border:1px solid #ddd; color:#007bff;">' . number_format($item['Gia'], 0, ',', '.') . ' ₫</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody>';
        $html .= '</table>';
        $html .= '<div style="text-align:right; margin-top:16px; font-size:18px;"><b>Tổng cộng: </b><span style="color:#dc3545;">' . number_format($total, 0, ',', '.') . ' ₫</span></div>';
        $html .= '<div style="margin-top:24px; text-align:center;">';
        $html .= '<a href="' . _WEB_ROOT . '/theo-doi-don-hang.html" style="background:#007bff; color:#fff; padding:10px 24px; border-radius:6px; text-decoration:none;">Theo dõi đơn hàng</a>';
        $html .= '</div>';
        $html .= '</div>';

        // Gửi email
        self::send($to, $subject, $html);
    }

    public static function sendCustomer($customerName, $customerEmail, $customerPhone, $messageContent, $shopEmail='lephamminhtriet.dmx2021@gmail.com')
{
    // Tiêu đề email
    $subject = "📢 Góp ý từ khách hàng";

    // Tạo giao diện email
    $html = '<div style="font-family: Arial, sans-serif; max-width:600px; margin:auto; border:1px solid #eee; padding:24px;">';
    $html .= '<h2 style="color:#007bff;">📩 Thông báo góp ý mới từ khách hàng</h2>';

    // Thông tin khách hàng
    $html .= '<p><b>Tên khách hàng:</b> ' . htmlspecialchars($customerName) . '</p>';
    $html .= '<p><b>Email liên hệ:</b> <a href="mailto:' . htmlspecialchars($customerEmail) . '">' . htmlspecialchars($customerEmail) . '</a></p>';
    $html .= '<p><b>Số điện thoại:</b> ' . htmlspecialchars($customerPhone) . '</p>';
    $html .= '<hr style="margin:16px 0; border:none; border-top:1px solid #ddd;">';

    // Nội dung góp ý
    $html .= '<div style="background:#f8f9fa; padding:16px; border-radius:6px; border:1px solid #ddd; margin-top:8px;">';
    $html .= '<b>Nội dung góp ý:</b>';
    $html .= '<p style="margin-top:8px; line-height:1.6; color:#333;">' . nl2br(htmlspecialchars($messageContent)) . '</p>';
    $html .= '</div>';

    // Lời kết
    $html .= '<div style="margin-top:24px; text-align:center; color:#666;">';
    $html .= '<p>📬 Email này được gửi từ form góp ý khách hàng trên website.</p>';
    $html .= '<p>Vui lòng phản hồi cho khách hàng nếu cần thiết.</p>';
    $html .= '</div>';

    $html .= '</div>';

    // Gửi email
    self::send($shopEmail, $subject, $html);
}
}
