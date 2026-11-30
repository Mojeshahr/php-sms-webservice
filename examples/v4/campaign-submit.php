<?php

/**
 * campaign/submit - ساخت و نهایی‌سازی در یک درخواست.
 *
 * این متد ارسال را نهایی می‌کند و در صورت خطا پیش‌نویس ساخته‌شده را حذف می‌کند.
 * اگر اول برآورد هزینه می‌خواهید، campaign/draft را بردارید.
 *
 * جز افزونه cURL به چیزی وابسته نیست. کپی کنید و در پروژه خودتان اجرا کنید.
 *
 *   PAYAM_RESAN_API_KEY=... php examples/v4/campaign-submit.php
 *
 * @package PayamResan_Examples
 */

declare(strict_types=1);

// docs:start
$baseUrl = 'https://www.payam-resan.com/uapi/v4';

$payload = [
    'apiKey' => getenv('PAYAM_RESAN_API_KEY'),
    'title' => 'کمپین نمونه',
    'note' => 'نمونه اتصال PHP',
    'sender' => (int) getenv('PAYAM_RESAN_SENDER'),
    'text' => 'سفارش شما ثبت شد.',

    // null یعنی فوری؛ برای زمان‌بندی، وقت تهران را بدون Z یا offset بفرستید.
    'sendTime' => null,
    'recipients' => [9121112222],

    // می‌توانید شناسه گروه‌های دفترچه تلفن را هم به این آرایه اضافه کنید.
    'phoneBookGroupIds' => [],
];

$curl = curl_init($baseUrl . '/campaign/submit');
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

echo "کمپین: {$response['result']['campaignId']}\n";
echo "وضعیت: {$response['result']['status']} — {$response['result']['statusTitle']}\n";
echo "زمان ارسال: " . ($response['result']['scheduledAt'] ?? 'فوری') . "\n";
// docs:end
