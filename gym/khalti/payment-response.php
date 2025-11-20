<?php
ob_start();
session_start();
$pidx = $_GET['pidx'] ?? null;
$redirectUrl = "http://localhost/gym5/gym/";

if ($pidx) {
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://a.khalti.com/api/v2/epayment/lookup/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode(['pidx' => $pidx]),
        CURLOPT_HTTPHEADER => array(
            'Authorization: key live_secret_key_cccedf4cd9d04f17b76dd7d9efb1e97f3',
            'Content-Type: application/json',
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    if ($response) {
        $responseArray = json_decode($response, true);
        switch ($responseArray['status'] ?? '') {
            case 'Completed':
            case 'Expired':
            case 'User canceled':
            default:
                header("Location: $redirectUrl");
                ob_end_flush();
                exit();
        }
    }
}
// Fallback redirect in any case
header("Location: $redirectUrl");
ob_end_flush();
exit();