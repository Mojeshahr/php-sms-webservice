<?php

/**
 * SendTokenSingle با GET - همان ارسال قالب، با ورودی در نشانی.
 *
 * برای آزمایش دستی مناسب است، برای محیط عملیاتی نه: در GET هم کلید
 * حساب و هم مقدار رمز یک‌بارمصرف داخل نشانی می‌نشینند و در لاگ
 * وب‌سرور و هدر Referer ثبت می‌شوند. واریانت POST را بردارید.
 *
 * جز افزونه cURL که در هر نصب PHP هست، به چیزی وابسته نیست. کپی کنید و
 * در پروژه خودتان اجرا کنید.
 *
 *   PAYAM_RESAN_API_KEY=... php examples/v3/send-token-single-get.php
 *
 * @package PayamResan_Examples
 */

declare(strict_types=1);

// docs:start
$baseUrl = 'https://www.payam-resan.com/api/V3';

$query = [
    'ApiKey'      => getenv('PAYAM_RESAN_API_KEY'),
    'TemplateKey' => 'verifycode',
    'Destination' => 9121112222,
    'p1'          => '123456',
];

$url = $baseUrl . '/SendTokenSingle?' . http_build_query($query);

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
    echo "شناسه {$message['Id']}، متن نهایی: {$message['FinalText']}\n";
}
// docs:end
