<?php

namespace App\Controllers;

class Home extends BaseController
{
     private $merchantId  = '27768931';
    private $apiKey      = 'Q1dHREVNTzEyMzR8Q1dHREVNTw=='; 
    private $apiToken    = 'SGlQekNzMEdMbjhlRUZsUzJCWk5saDB6SU14Zk15djR4WmkxaUpDTll6bGIxRCs4UkVvaGhnPT0=';
    private $baseUrl = 'https://demo.remita.net/remita/exapp/api/v1/send/api';// ✅ fixed base URL
    public function index(): string
    {
        return view('index');
    }
    public function about(): string
    {
        return view('about');
    }
    public function services(): string
    {
        return view('services');
    }
    public function staff(): string
    {
        return view('staff');
    }
    public function contact(): string
    {
        return view('contact');
    }
    public function paymentMandate()
    {


// Build data payload
$data = [
    'mandateType'       => 'DD',
    'requestId'         => time(),
    'payerName'         => $this->request->getPost('payerName'),
    'payerEmail'        => $this->request->getPost('payerEmail'),
    'payerPhone'        => $this->request->getPost('payerPhone'),
    'payerBankCode'     => $this->request->getPost('bankCode'),
    'payerAccount'      => $this->request->getPost('accountNumber'),
    'amount'            => $this->request->getPost('amount'),
    'startDate'         => $this->request->getPost('startDate'),
    'endDate'           => $this->request->getPost('endDate'),
    'mandateFrequency'  => 'MONTHLY',
];

// Remita URL
$url = "{$this->baseUrl}/ddm/api/mandate/request";

// Generate Remita Hash
$hash = hash('sha512', $this->merchantId . $this->apiKey . $data['requestId']);

// Set headers
$headers = [
    "Content-Type: application/json",
    "Authorization: remitaConsumerKey={$this->merchantId},remitaConsumerToken={$hash}"
];

// Initialize cURL
$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($data),
    CURLOPT_HTTPHEADER     => $headers,
    CURLOPT_TIMEOUT        => 60,
]);

// Execute request
$response = curl_exec($ch);

// Handle errors
if (curl_errno($ch)) {
    $error_msg = curl_error($ch);
    curl_close($ch);

    return $this->response->setJSON([
        'status' => 'error',
        'message' => 'Curl error: ' . $error_msg,
    ]);
}

$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Decode response
$parsed = json_decode($response, true);

// Return JSON response
return $this->response->setJSON([
    'http_code' => $http_code,
    'raw'       => $response,
    'parsed'    => $parsed,
]);

       
    }
}
