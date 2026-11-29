<?php

/**
 * StatusByUserTraceId - وضعیت پیامک با شناسه‌هایی که خودتان داده‌اید.
 *
 * اگر UserTraceId را کلید رکورد پایگاه داده خودتان بگذارید، دیگر لازم
 * نیست Id سامانه را ذخیره کنید. این متد راه امن تشخیص ارسال تکراری هم
 * هست: بعد از قطع ارتباط، اول اینجا بپرسید ثبت شده یا نه.
 *
 * جز افزونه cURL که در هر نصب PHP هست، به چیزی وابسته نیست. کپی کنید و
 * در پروژه خودتان اجرا کنید.
 *
 *   PAYAM_RESAN_API_KEY=... php examples/v3/status-by-user-trace-id.php
 *
 * @package PayamResan_Examples
 */

declare(strict_types=1);

// docs:start
$baseUrl = 'https://www.payam-resan.com/api/V3';

$payload = [
    'ApiKey'       => getenv('PAYAM_RESAN_API_KEY'),
    'UserTraceIds' => [1001, 1002],
];

$curl = curl_init($baseUrl . '/StatusByUserTraceId');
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
curl_close($curl);

$response = json_decode($raw, true, 512, JSON_BIGINT_AS_STRING);
if (json_last_error() !== JSON_ERROR_NONE) {
    exit('پاسخ نامعتبر JSON: ' . json_last_error_msg() . "\n");
}
if (!is_array($response) || !isset($response['Success']) || !is_bool($response['Success'])) {
    exit("ساختار پاسخ وب‌سرویس معتبر نیست.\n");
}

// پاسخ HTTP 200 هم می‌تواند ناموفق باشد. موفقیت را از فیلد Success بخوانید.
if (empty($response['Success'])) {
    exit("ناموفق. کد {$response['ErrorCode']}: {$response['Error']}\n");
}

foreach ($response['Result'] as $message) {
    // کد ۸ یعنی این شناسه در حساب شما نیست. بعد از یک timeout، همین
    // یعنی ارسال ثبت نشده و می‌توانید با خیال راحت دوباره بفرستید.
    if ($message['StatusCode'] === 8) {
        echo "{$message['UserTraceId']}: ثبت نشده\n";
        continue;
    }

    echo "{$message['UserTraceId']}: {$message['Status']}\n";
}
// docs:end
