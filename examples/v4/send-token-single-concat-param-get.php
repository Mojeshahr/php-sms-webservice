<?php

/**
 * SendTokenSingleConcatParam - پارامترهای قالب در نشانی.
 *
 * نام رشته در query برابر P است و مقدارها با ; جدا می‌شوند.
 * POST ترجیح دارد؛ کلید و پارامترها در GET داخل نشانی و لاگ ثبت می‌شوند.
 *
 * جز افزونه cURL به چیزی وابسته نیست. کپی کنید و در پروژه خودتان اجرا کنید.
 *
 *   PAYAM_RESAN_API_KEY=... php examples/v4/send-token-single-concat-param-get.php
 *
 * @package PayamResan_Examples
 */

declare(strict_types=1);

// docs:start
$baseUrl = 'https://www.payam-resan.com/uapi/v4';

$query = [
    'ApiKey' => getenv('PAYAM_RESAN_API_KEY'),
    'TemplateKey' => getenv('PAYAM_RESAN_TEMPLATE_KEY') ?: 'verifycode',
    'Destination' => 9121112222,
    'P' => '123456',
];

// query، از جمله متن فارسی و ;، دقیقاً یک بار encode می‌شود.
$url = $baseUrl . '/SendTokenSingleConcatParam?' . http_build_query($query);

$curl = curl_init($url);
curl_setopt_array(
    $curl,
    [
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
    echo "خط: {$message['sender']}، متن نهایی: {$message['finalText']}\n";
}
// docs:end
