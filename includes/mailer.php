<?php
/**
 * Krira - Order Notification Mailer Service
 * Dispatches detailed order emails to the admin (singhchandini843@gmail.com)
 */

class OrderMailer {
    private array $config;
    private string $adminEmail;

    public function __construct() {
        $this->config = file_exists(__DIR__ . '/../config/mail.php')
            ? (require __DIR__ . '/../config/mail.php')
            : [];
        $this->adminEmail = $this->config['admin_email'] ?? 'singhchandini843@gmail.com';
    }

    /**
     * Send order notification email to the admin
     * 
     * @param array $order Order data payload
     * @return array [success => bool, message => string]
     */
    public function sendOrderNotification(array $order): array {
        $orderId = $order['order_id'] ?? 'N/A';
        $customer = $order['customer_info'] ?? [];
        $customerName = $customer['full_name'] ?? 'Valued Customer';
        $customerPhone = $customer['phone'] ?? 'N/A';
        $customerEmail = !empty($customer['email']) ? $customer['email'] : 'Not provided';
        $totalAmount = number_format($order['financials']['total_amount'] ?? 0);

        $subject = "Krira New Order: #{$orderId} - {$customerName} (₹{$totalAmount}) [COD]";
        $htmlBody = $this->buildHtmlTemplate($order);
        $textBody = $this->buildPlainTextTemplate($order);

        $sent = false;
        $deliveryMethod = 'none';
        $error = null;

        // 1. Try Resend API if API key is configured
        if (!empty($this->config['resend_api_key'])) {
            $resendResult = $this->sendViaResend($subject, $htmlBody);
            if ($resendResult['success']) {
                $sent = true;
                $deliveryMethod = 'resend_api';
            } else {
                $error = $resendResult['error'];
            }
        }

        // 2. Try native PHP mail() if not already sent
        if (!$sent && function_exists('mail')) {
            $from = $this->config['from_email'] ?? 'orders@krira.com';
            $fromName = $this->config['from_name'] ?? 'Krira Orders';

            $headers = [];
            $headers[] = 'MIME-Version: 1.0';
            $headers[] = 'Content-type: text/html; charset=UTF-8';
            $headers[] = "From: {$fromName} <{$from}>";
            if (!empty($customer['email'])) {
                $headers[] = "Reply-To: {$customer['full_name']} <{$customer['email']}>";
            }
            $headers[] = 'X-Mailer: PHP/' . phpversion();

            // Suppress warnings in case local sendmail is not running
            $mailSuccess = @mail($this->adminEmail, $subject, $htmlBody, implode("\r\n", $headers));
            if ($mailSuccess) {
                $sent = true;
                $deliveryMethod = 'php_mail';
            } else {
                $error = $error ?? 'PHP native mail() returned false (server MTA unconfigured)';
            }
        }

        // 3. Always log the dispatched notification to data/mail_logs.json
        $this->logEmailDispatch([
            'timestamp'       => date('c'),
            'order_id'        => $orderId,
            'recipient'       => $this->adminEmail,
            'subject'         => $subject,
            'customer_name'   => $customerName,
            'customer_phone'  => $customerPhone,
            'customer_email'  => $customerEmail,
            'total_amount'    => $totalAmount,
            'sent'            => $sent,
            'delivery_method' => $deliveryMethod,
            'error'           => $error,
            'plain_summary'   => $textBody
        ]);

        return [
            'success' => $sent,
            'method'  => $deliveryMethod,
            'message' => $sent 
                ? "Order details successfully mailed to {$this->adminEmail}."
                : "Order email notification recorded in local mail logs (data/mail_logs.json)."
        ];
    }

    /**
     * Dispatch email via Resend REST API (free 3,000 emails/month, works on Vercel)
     */
    private function sendViaResend(string $subject, string $html): array {
        $endpoint = 'https://api.resend.com/emails';
        $payload = [
            'from'    => 'Krira Orders <onboarding@resend.dev>',
            'to'      => [$this->adminEmail],
            'subject' => $subject,
            'html'    => $html
        ];

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->config['resend_api_key'],
                'Content-Type: application/json'
            ],
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_SSL_VERIFYPEER => true
        ]);

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if (!$err && ($status === 200 || $status === 201)) {
            return ['success' => true];
        }

        return ['success' => false, 'error' => $err ?: "Resend HTTP $status: $response"];
    }

    /**
     * Build rich HTML email template for Krira order notifications
     */
    private function buildHtmlTemplate(array $order): string {
        $orderId = htmlspecialchars($order['order_id'] ?? '');
        $date = date('d M Y, h:i A');
        $cust = $order['customer_info'] ?? [];
        $financials = $order['financials'] ?? [];
        $items = $order['items'] ?? [];

        $itemsRows = '';
        foreach ($items as $item) {
            $name = htmlspecialchars($item['name'] ?? 'Product');
            $size = htmlspecialchars($item['size'] ?? 'M');
            $qty = (int)($item['quantity'] ?? 1);
            $unitPrice = number_format($item['unit_price'] ?? 0);
            $subtotal = number_format($item['subtotal'] ?? 0);

            $itemsRows .= "
            <tr>
                <td style='padding:12px; border-bottom:1px solid #eee;'>
                    <strong>{$name}</strong><br>
                    <span style='font-size:12px; color:#777;'>Size: {$size}</span>
                </td>
                <td style='padding:12px; border-bottom:1px solid #eee; text-align:center;'>{$qty}</td>
                <td style='padding:12px; border-bottom:1px solid #eee; text-align:right;'>₹{$unitPrice}</td>
                <td style='padding:12px; border-bottom:1px solid #eee; text-align:right; font-weight:bold; color:#800020;'>₹{$subtotal}</td>
            </tr>";
        }

        $notesHtml = !empty($cust['notes'])
            ? "<div style='margin-top:12px; padding:10px; background:#fff8e6; border-left:4px solid #d4af37; font-size:12px;'><strong>Customer Notes:</strong> " . htmlspecialchars($cust['notes']) . "</div>"
            : "";

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>New COD Order #{$orderId}</title>
        </head>
        <body style='font-family:-apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Helvetica, Arial, sans-serif; background-color:#fdfbf7; margin:0; padding:20px; color:#2d2a29;'>
            <table width='100%' cellpadding='0' cellspacing='0' style='max-width:650px; margin:0 auto; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #eee; box-shadow:0 4px 12px rgba(0,0,0,0.05);'>
                <!-- Header -->
                <tr>
                    <td style='background:linear-gradient(135deg, #800020 0%, #4a0013 100%); padding:25px 30px; text-align:center; color:#ffffff;'>
                        <h1 style='margin:0; font-family:serif; font-size:26px; letter-spacing:1px; color:#d4af37;'>KRIRA</h1>
                        <p style='margin:4px 0 0; font-size:12px; text-transform:uppercase; letter-spacing:2px; color:#fdfbf7; opacity:0.9;'>New Cash on Delivery Order Received</p>
                    </td>
                </tr>

                <!-- Content Area -->
                <tr>
                    <td style='padding:30px;'>
                        <!-- Order Badge -->
                        <div style='background:#f9f5ec; border:1px solid #ebdcc9; border-radius:8px; padding:15px; margin-bottom:24px; text-align:center;'>
                            <div style='font-size:12px; color:#777; text-transform:uppercase; font-weight:bold;'>Order Reference ID</div>
                            <div style='font-size:20px; font-weight:bold; color:#800020; margin:4px 0;'>{$orderId}</div>
                            <div style='font-size:12px; color:#555;'>Placed on {$date} | <strong>Payment: Cash on Delivery</strong></div>
                        </div>

                        <!-- Customer Details Card -->
                        <h2 style='font-size:16px; border-bottom:2px solid #800020; padding-bottom:6px; margin:0 0 14px 0; color:#800020;'>Customer Delivery Details</h2>
                        <table width='100%' cellpadding='6' cellspacing='0' style='font-size:13px; margin-bottom:24px;'>
                            <tr>
                                <td width='35%' style='color:#777; font-weight:bold;'>Full Name:</td>
                                <td style='font-weight:bold; font-size:14px; color:#111;'>" . htmlspecialchars($cust['full_name'] ?? '') . "</td>
                            </tr>
                            <tr>
                                <td style='color:#777; font-weight:bold;'>Mobile Number:</td>
                                <td><a href='tel:" . htmlspecialchars($cust['phone'] ?? '') . "' style='color:#800020; font-weight:bold; text-decoration:none;'>+91 " . htmlspecialchars($cust['phone'] ?? '') . "</a></td>
                            </tr>
                            <tr>
                                <td style='color:#777; font-weight:bold;'>Email Address:</td>
                                <td>" . (!empty($cust['email']) ? "<a href='mailto:" . htmlspecialchars($cust['email']) . "' style='color:#0284c7; text-decoration:none;'>" . htmlspecialchars($cust['email']) . "</a>" : "<span style='color:#999;'>Not provided</span>") . "</td>
                            </tr>
                            <tr>
                                <td style='color:#777; font-weight:bold; vertical-align:top;'>Delivery Address:</td>
                                <td style='line-height:1.5;'>" . nl2br(htmlspecialchars($cust['address'] ?? '')) . "<br>" . htmlspecialchars($cust['city'] ?? '') . ", " . htmlspecialchars($cust['state'] ?? '') . " - <strong>" . htmlspecialchars($cust['pincode'] ?? '') . "</strong></td>
                            </tr>
                        </table>
                        {$notesHtml}

                        <!-- Ordered Items -->
                        <h2 style='font-size:16px; border-bottom:2px solid #800020; padding-bottom:6px; margin:28px 0 14px 0; color:#800020;'>Items Ordered</h2>
                        <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse:collapse; font-size:13px; margin-bottom:20px;'>
                            <thead>
                                <tr style='background:#f9f5ec; color:#800020; font-weight:bold;'>
                                    <th style='padding:10px 12px; text-align:left;'>Item</th>
                                    <th style='padding:10px 12px; text-align:center;'>Qty</th>
                                    <th style='padding:10px 12px; text-align:right;'>Price</th>
                                    <th style='padding:10px 12px; text-align:right;'>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                {$itemsRows}
                            </tbody>
                        </table>

                        <!-- Totals Breakdown -->
                        <table width='100%' cellpadding='4' cellspacing='0' style='font-size:13px; margin-bottom:20px;'>
                            <tr>
                                <td style='text-align:right; color:#777;'>Subtotal:</td>
                                <td width='120' style='text-align:right; font-weight:bold;'>₹" . number_format($financials['subtotal'] ?? 0) . "</td>
                            </tr>" . 
                            (!empty($financials['discount']) ? "
                            <tr>
                                <td style='text-align:right; color:#16a34a;'>Coupon Discount:</td>
                                <td style='text-align:right; color:#16a34a; font-weight:bold;'>-₹" . number_format($financials['discount']) . "</td>
                            </tr>" : "") . "
                            <tr>
                                <td style='text-align:right; color:#777;'>Delivery:</td>
                                <td style='text-align:right; font-weight:bold; color:#16a34a;'>FREE</td>
                            </tr>
                            <tr style='font-size:16px;'>
                                <td style='text-align:right; font-weight:bold; color:#800020; padding-top:8px; border-top:2px solid #eee;'>Amount to Collect (COD):</td>
                                <td style='text-align:right; font-weight:bold; color:#800020; font-size:18px; padding-top:8px; border-top:2px solid #eee;'>₹" . number_format($financials['total_amount'] ?? 0) . "</td>
                            </tr>
                        </table>

                        <!-- Action Recommendation -->
                        <div style='background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:15px; font-size:12px; color:#166534; line-height:1.5;'>
                            <strong>Next Step:</strong> Call the customer at <strong>+91 " . htmlspecialchars($cust['phone'] ?? '') . "</strong> to confirm their order and dispatch the parcel.
                        </div>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style='background:#2d000b; color:#ebdcc9; padding:18px 30px; text-align:center; font-size:11px;'>
                        Krira Ethnic Couture • Order Management Notification System<br>
                        Delivered automatically to <strong>{$this->adminEmail}</strong>
                    </td>
                </tr>
            </table>
        </body>
        </html>";
    }

    /**
     * Plain text summary for log files
     */
    private function buildPlainTextTemplate(array $order): string {
        $orderId = $order['order_id'] ?? 'N/A';
        $cust = $order['customer_info'] ?? [];
        $total = number_format($order['financials']['total_amount'] ?? 0);

        return "KRIRA NEW ORDER: #{$orderId}\n"
            . "Customer: " . ($cust['full_name'] ?? '') . "\n"
            . "Phone: +91 " . ($cust['phone'] ?? '') . "\n"
            . "Email: " . ($cust['email'] ?? 'N/A') . "\n"
            . "Address: " . ($cust['address'] ?? '') . ", " . ($cust['city'] ?? '') . ", " . ($cust['state'] ?? '') . " - " . ($cust['pincode'] ?? '') . "\n"
            . "Payment: Cash on Delivery\n"
            . "Total Amount to Collect: ₹{$total}\n";
    }

    /**
     * Append email dispatch records to data/mail_logs.json
     */
    private function logEmailDispatch(array $logEntry): void {
        $file = $this->config['log_file'] ?? (__DIR__ . '/../data/mail_logs.json');
        $dir = dirname($file);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $logs = [];
        if (file_exists($file)) {
            $content = file_get_contents($file);
            $logs = json_decode($content, true) ?: [];
        }

        $logs[] = $logEntry;
        file_put_contents($file, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }
}
