<?php
function sendSMS($mobile, $message)
{
    
    $apiKey = "5DeAsYnIOtFK03Lu1RxqvUbTkdSZN9yCEVp4wljomiPWhfXJ6zNzOZ0RJjEVmvFrL8t16qT9n2MCgeh5";

     
    if (!preg_match('/^[6-9][0-9]{9}$/', $mobile)) {
        return "Invalid mobile number";
    }

    $fields = [
        "sender_id" => "TXTIND",  
        "message"   => $message,
        "language"  => "english",
        "route"     => "q",
        "numbers"   => $mobile
    ];

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL            => "https://www.fast2sms.com/dev/bulkV2",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($fields),
        CURLOPT_HTTPHEADER     => [
            "authorization: $apiKey",
            "accept: application/json",
            "content-type: application/json"
        ],
    ]);

    $response = curl_exec($curl);

    if (curl_errno($curl)) {
        return "cURL Error: " . curl_error($curl);
    }

    curl_close($curl);

    return $response;
}
?>
