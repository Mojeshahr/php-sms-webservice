<?php

/**
 * campaign/recipients - گیرندگان و وضعیت هر کدام.
 *
 * پس از recipientsSeeded برابر true در campaign/get این متد را اجرا کنید.
 * وضعیت گیرنده کمپین با StatusById فرق دارد؛ null یعنی هنوز ارسال نشده است.
 *
 * جز افزونه cURL به چیزی وابسته نیست. کپی کنید و در پروژه خودتان اجرا کنید.
 *
 *   PAYAM_RESAN_API_KEY=... php examples/v4/campaign-recipients.php
 *
 * @package PayamResan_Examples
 */

declare(strict_types=1);

// docs:start
$baseUrl = 'https://www.payam-resan.com/uapi/v4';

$payload = [
    'apiKey' => getenv('PAYAM_RESAN_API_KEY'),
    'campaignId' => (string) getenv('PAYAM_RESAN_CAMPAIGN_ID'),
    'page' => 1,
];

$curl = curl_init($baseUrl . '/campaign/recipients');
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

echo "صفحه {$response['result']['page']} از {$response['result']['totalPages']}";
echo "، کل: {$response['result']['totalCount']}\n";
foreach ($response['result']['items'] as $recipient) {
    $status = $recipient['status'] === null ? 'هنوز ارسال نشده' : (string) $recipient['status'];
    echo "{$recipient['mobile']}: $status — {$recipient['statusTitle']}، {$recipient['reducedCredit']} ریال\n";
    echo "زمان ارسال: " . ($recipient['sentAt'] ?? 'ثبت نشده') . "\n";
}
// برای صفحه بعد page را زیاد کنید؛ از totalPages جلوتر نروید.
// docs:end
