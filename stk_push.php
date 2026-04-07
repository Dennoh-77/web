<?php

header("Content-Type: application/json");

// 🔐 SAFARICOM CREDENTIALS
$consumerKey = "YOUR_CONSUMER_KEY";
$consumerSecret = "YOUR_CONSUMER_SECRET";
$shortcode = "174379"; // OR YOUR PAYBILL
$passkey = "YOUR_PASSKEY";

// 📥 RECEIVE DATA FROM FRONTEND
$data = json_decode(file_get_contents("php://input"));

$phone = $data->phone;
$amount = $data->amount;

// 🔄 GENERATE ACCESS TOKEN
$credentials = base64_encode($consumerKey . ":" . $consumerSecret);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials");
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Basic $credentials"]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$result = json_decode($response);

$access_token = $result->access_token;

// ⏱ TIMESTAMP + PASSWORD
$timestamp = date("YmdHis");
$password = base64_encode($shortcode . $passkey . $timestamp);

// 📡 STK PUSH REQUEST
$stk_url = "https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest";

$stk_data = [
    "BusinessShortCode" => $shortcode,
    "Password" => $password,
    "Timestamp" => $timestamp,
    "TransactionType" => "CustomerPayBillOnline",
    "Amount" => $amount,
    "PartyA" => $phone,
    "PartyB" => $shortcode,
    "PhoneNumber" => $phone,
    "CallBackURL" => "https://yourdomain.com/callback.php",
    "AccountReference" => "JengaTMK",
    "TransactionDesc" => "AI SEO Payment"
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $stk_url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $access_token"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($stk_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$result = json_decode($response);

// ✅ RESPONSE
if (isset($result->ResponseCode) && $result->ResponseCode == "0") {
    echo json_encode([
        "success" => true,
        "message" => "STK Push sent successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to initiate payment"
    ]);
}