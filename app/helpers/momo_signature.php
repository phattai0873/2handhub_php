<?php
function buildSignatureReturn($params, $accessKey, $secretKey) {
    $rawHash = "accessKey=" . $accessKey .
        "&amount=" . $params['amount'] .
        "&extraData=" . $params['extraData'] .
        "&message=" . $params['message'] .
        "&orderId=" . $params['orderId'] .
        "&orderInfo=" . $params['orderInfo'] .
        "&orderType=" . $params['orderType'] .
        "&partnerCode=" . $params['partnerCode'] .
        "&payType=" . $params['payType'] .
        "&requestId=" . $params['requestId'] .
        "&responseTime=" . $params['responseTime'] .
        "&resultCode=" . $params['resultCode'] .
        "&transId=" . $params['transId'];
    return hash_hmac("sha256", $rawHash, $secretKey);
}
function buildSignatureIPN($params, $accessKey, $secretKey) {
    $rawHash = "accessKey=" . $accessKey .
        "&amount=" . $params['amount'] .
        "&extraData=" . $params['extraData'] .
        "&message=" . $params['message'] .
        "&orderId=" . $params['orderId'] .
        "&orderInfo=" . $params['orderInfo'] .
        "&orderType=" . $params['orderType'] .
        "&partnerCode=" . $params['partnerCode'] .
        "&payType=" . $params['payType'] .
        "&requestId=" . $params['requestId'] .
        "&responseTime=" . $params['responseTime'] .
        "&resultCode=" . $params['resultCode'] .
        "&transId=" . $params['transId'];
    return hash_hmac("sha256", $rawHash, $secretKey);
}
