<?php

/**
 * Send - یک متن از یک خط به چند گیرنده.
 *
 * برخلاف Send نسخه ۳، این متد POST است و گیرندگان آرایه‌اند.
 * شناسه پی‌گیری هر گیرنده را از رکورد پایگاه داده خودتان بردارید.
 *
 * جز افزونه cURL به چیزی وابسته نیست. کپی کنید و در پروژه خودتان اجرا کنید.
 *
 *   PAYAM_RESAN_API_KEY=... php examples/v4/send.php
 *
 * @package PayamResan_Examples
 */

declare(strict_types=1);

// docs:start
$baseUrl = 'https://www.payam-resan.com/uapi/v4';

$payload = [
    'apiKey' => getenv('PAYAM_RESAN_API_KEY'),
    'sender' => (int) getenv('PAYAM_RESAN_SENDER'),
    'text' => 'سفارش شما ثبت شد.',
    'recipients' => [
        ['destination' => 9121112222, 'userTraceId' => '1001'],
        ['destination' => 9121113333, 'userTraceId' => '1002'],
    ],
    // وقت محلی تهران، بدون پسوند منطقه زمانی؛ null یعنی فوری.
    'sendTime' => null,
];

$curl = curl_init($baseUrl . '/Send');
curl_setopt_array(
    $curl,
    [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json; charset=utf-8'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
    ]
);

$raw = curl_exec($curl);
if ($raw === false) {
    exit('خطای شبکه: ' . curl_error($curl) . "\n");
}
unset($curl);

$response = json_decode($raw, true, 512, JSON_BIGINT_AS_STRING);
if (json_last_error() !== JSON_ERROR_NONE) {
    exit('پاسخ نامعتبر JSON: ' . json_last_error_msg() . "\n");
}
if (
    !is_array($response)
    || !isset($response['success'])
    || !is_bool($response['success'])
    || array_diff(['errorCode', 'error', 'moreInfo', 'result'], array_keys($response)) !== []
) {
    exit("ساختار پاسخ وب‌سرویس معتبر نیست.\n");
}

// پاسخ HTTP 200 هم می‌تواند ناموفق باشد؛ 429 یا خطای سرور ممکن است پاکت معمول را نداشته باشد.
if (empty($response['success'])) {
    if (!empty($response['moreInfo'])) {
        echo "جزئیات: {$response['moreInfo']}\n";
    }
    exit("ناموفق. کد {$response['errorCode']}: {$response['error']}\n");
}

if (!is_array($response['result'])) {
    exit("ساختار پاسخ وب‌سرویس معتبر نیست.\n");
}

// شناسه‌های پیام و پی‌گیری رشته‌اند؛ آن‌ها را به عدد تبدیل نکنید.
foreach ($response['result'] as $message) {
    echo "{$message['userTraceId']} => شناسه {$message['id']}\n";
    echo "پارت: {$message['parts']}، هزینه: {$message['credit']} ریال\n";
}
// docs:end
