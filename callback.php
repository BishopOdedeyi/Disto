<?php
require_once "config.php";

// Step 1: Validate response
if (!isset($_GET['code'])) {
    die("❌ No code received from Twitter.");
}
$code = $_GET['code'];

// Step 2: Exchange code for access token
$headers = ["Content-Type: application/x-www-form-urlencoded"];
$data = [
    "client_id"     => TW_CLIENT_ID,
    "client_secret" => TW_CLIENT_SECRET,
    "code"          => $code,
    "grant_type"    => "authorization_code",
    "redirect_uri"  => TW_REDIRECT_URI,
    "code_verifier" => "challenge"
];

$ch = curl_init(TW_TOKEN_URL);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
$response = curl_exec($ch);
curl_close($ch);

$tokenData = json_decode($response, true);
if (!isset($tokenData['access_token'])) {
    die("❌ Failed to get access token: " . $response);
}

// Step 3: Get user info
$headers = ["Authorization: Bearer " . $tokenData['access_token']];
$ch = curl_init(TW_ME_URL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
$response = curl_exec($ch);
curl_close($ch);

$userData = json_decode($response, true);
if (!isset($userData['data']['id'])) {
    die("❌ Failed to get user info: " . $response);
}

$twitter_id = $userData['data']['id'];
$username   = $userData['data']['username'];

// Step 4: Save or update user
$stmt = $pdo->prepare("SELECT id FROM users WHERE twitter_id = ?");
$stmt->execute([$twitter_id]);
$user = $stmt->fetch();

if (!$user) {
    $stmt = $pdo->prepare("INSERT INTO users (username, twitter_id, access_token) VALUES (?, ?, ?)");
    $stmt->execute([$username, $twitter_id, $tokenData['access_token']]);
    $userId = $pdo->lastInsertId();
} else {
    $userId = $user['id'];

    // update access token just in case
    $stmt = $pdo->prepare("UPDATE users SET access_token = ? WHERE id = ?");
    $stmt->execute([$tokenData['access_token'], $userId]);
}

// ✅ Save login session
$_SESSION['user_id'] = $userId;

// Redirect to index
header("Location: index.php");
exit;
