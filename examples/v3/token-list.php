<?php

/**
 * TokenList - قالب‌های حساب، با کلید و متن و وضعیت تأییدشان.
 *
 * برای پیدا کردن TemplateKey که متدهای ارسال قالب لازم دارند. این متد
 * هم مثل AccountInfo از بررسی اعتبار معاف است.
 *
 * جز افزونه cURL که در هر نصب PHP هست، به چیزی وابسته نیست. کپی کنید و
 * در پروژه خودتان اجرا کنید.
 *
 *   PAYAM_RESAN_API_KEY=... php examples/v3/token-list.php
 *
 * @package PayamResan_Examples
 */

declare(strict_types=1);

// docs:start
$baseUrl = 'https://www.payam-resan.com/api/V3';

$payload = ['ApiKey' => getenv('PAYAM_RESAN_API_KEY')];

$curl = curl_init($baseUrl . '/TokenList');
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

// فقط قالبی که Status آن ۲ است قابل ارسال است. ۱ یعنی در انتظار بررسی
// و ۳ یعنی رد شده.
foreach ($response['Result'] as $template) {
    $sendable = $template['Status'] === 2 ? 'قابل ارسال' : 'قابل ارسال نیست';
    echo "{$template['Key']} ($sendable): {$template['TextTemplate']}\n";
}
// docs:end
