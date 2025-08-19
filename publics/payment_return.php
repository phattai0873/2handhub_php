<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . '/../app/helpers/momo_signature.php'; 

$partnerCode = MOMO_PARTNER_CODE;
$accessKey   = MOMO_ACCESS_KEY;
$secretKey   = MOMO_SECRET_KEY;
$endpoint    = MOMO_ENDPOINT;

$params = $_GET;
$mySignature = buildSignatureReturn($params, $accessKey, $secretKey);

if ($mySignature === $params['signature'] && $params['resultCode'] == '0') {
    echo "<h1>Thanh toán thành công!</h1>";
} else {
    echo "<h1>Thanh toán thất bại!</h1>";
    echo "<pre>";
    print_r($params);
    echo "</pre>";
}

// if ($mySignature === $params['signature']) {
//     echo "Signature đúng";
//     echo "<p>của tôi: {$mySignature}</p>";
//     echo "<p>của momo: {$params['signature']}</p>";
//     echo "<pre>";
//     print_r($params);
//     echo "</pre>";
// } else {
//     echo "Signature sai";
//     echo "<p>của tôi: {$mySignature}</p>";
//     echo "<p>của momo: {$params['signature']}</p>";
//     echo "<pre>";
//     print_r($params);
//     echo "</pre>";
//     exit;
// }