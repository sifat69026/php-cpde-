<?php

// === 1. CONFIG ===
$serviceAccountFile = 'firebase-key.json'; // ✅ আপনার Firebase JSON key ফাইলের নাম
$deviceToken = 'epF_myo9Tbmk82mrgxIHKU:APA91bGgqbrk9nBS9wm3S7bxyYhJttWGHzhRRF1ePh6j6NDSUqjnBy5cj8gWrb82k1AblCOsuHGwiO5jZZgXnXON6ORvwjAcVJn7mD4xToJMJkaw4-WgK6k'; // ✅ টার্গেট Android ডিভাইসের FCM টোকেন
$projectId = 'e-commerce-30a37'; // ✅ Firebase project ID

$body  = " HI click this link \n https://bongoacademy.com";
$number = "01895217807";

// === 2. GET ACCESS TOKEN (OAuth 2.0) === 
function getAccessToken($serviceAccountFile) {
    $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
    
    $header = ['alg'=>'RS256','typ'=>'JWT'];
    $now = time();
    $claims = [
        'iss' => $serviceAccount['client_email'],
        'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
        'aud' => $serviceAccount['token_uri'],
        'iat' => $now,
        'exp' => $now + 3600
    ];

    function base64url_encode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    $jwtHeader = base64url_encode(json_encode($header));
    $jwtClaim = base64url_encode(json_encode($claims));
    $signatureInput = "$jwtHeader.$jwtClaim";

    openssl_sign($signatureInput, $signature, $serviceAccount['private_key'], 'sha256WithRSAEncryption');
    $jwtSignature = base64url_encode($signature);

    $jwt = "$jwtHeader.$jwtClaim.$jwtSignature";

    // OAuth token request
    $post_fields = http_build_query([
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $jwt
    ]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $serviceAccount['token_uri']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
    $result = curl_exec($ch);
    curl_close($ch);

    $resultObj = json_decode($result, true);
    return $resultObj['access_token'];
}

// === 3. SEND PUSH NOTIFICATION (ONLY DATA) ===
$accessToken = getAccessToken($serviceAccountFile);
$url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

// ✅ Only data block used (no notification block)
$payload = [
    'message' => [
        'token' => $deviceToken,
        'data' => [
            'body' => $body,
            'number' => $number
        ]
    ]
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $accessToken,
    'Content-Type: application/json; UTF-8',
]);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpcode\n";
echo "Response:\n$response\n";

?>