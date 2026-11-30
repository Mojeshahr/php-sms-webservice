<?php

/**
 * campaign/get - پیشرفت و هزینه خالص کمپین.
 *
 * reducedCredit مبلغ کسرشده منهای مبلغ برگشتی و به ریال است.
 * فهرست گیرندگان فقط پس از recipientsSeeded برابر true آماده دریافت است.
 *
 * جز افزونه cURL به چیزی وابسته نیست. کپی کنید و در پروژه خودتان اجرا کنید.
 *
 *   PAYAM_RESAN_API_KEY=... php examples/v4/campaign-get.php
 *
 * @package PayamResan_Examples
 */

declare(strict_types=1);

// docs:start
$baseUrl = 'https://www.payam-resan.com/uapi/v4';

$payload = [
    'apiKey' => getenv('PAYAM_RESAN_API_KEY'),
    // شناسه دریافتی از campaign/draft یا campaign/submit، به‌صورت رشته.
    'campaignId' => (string) getenv('PAYAM_RESAN_CAMPAIGN_ID'),
];

$curl = curl_init($baseUrl . '/campaign/get');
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

echo "کمپین: {$response['result']['campaignId']}، {$response['result']['title']}\n";
echo "وضعیت: {$response['result']['status']} — {$response['result']['statusTitle']}\n";
echo "پیشرفت: {$response['result']['processed']} از {$response['result']['total']}";
echo " ({$response['result']['percent']}٪)\n";
echo "هزینه خالص: {$response['result']['reducedCredit']} ریال\n";
echo "گیرندگان آماده‌اند: " . ($response['result']['recipientsSeeded'] ? 'بله' : 'خیر') . "\n";
foreach ($response['result']['statusCounts'] as $count) {
    // این status از جدول گیرندگان کمپین است، نه جدول StatusById.
    echo "{$count['status']}: {$count['title']} — {$count['count']}\n";
}
// docs:end
