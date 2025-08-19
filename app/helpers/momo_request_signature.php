<?php
function buildRequestSignature($accessKey,$params, $type, $secretKey) {
  $rawHash = "accessKey={$accessKey}&amount={$params['amount']}&extraData={$params['extraData']}"
            . "&ipnUrl={$params['ipnUrl']}&orderId={$params['orderId']}&orderInfo={$params['orderInfo']}"
            . "&partnerCode={$params['partnerCode']}&redirectUrl={$params['redirectUrl']}"
            . "&requestId={$params['requestId']}&requestType={$params['requestType']}";
    return hash_hmac("sha256", $rawHash, $secretKey);
}