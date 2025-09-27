<?php
require_once "config.php";

// Random state token for security
$state = bin2hex(random_bytes(16));
$_SESSION['oauth2state'] = $state;

// Build OAuth URL
$params = [
    "response_type" => "code",
    "client_id"     => TW_CLIENT_ID,
    "redirect_uri"  => TW_REDIRECT_URI,
    "scope"         => TW_SCOPES,
    "state"         => $state,
    "code_challenge" => "challenge",
    "code_challenge_method" => "plain"
];

$url = TW_AUTH_URL . "?" . http_build_query($params);

echo "<a href='$url'>Login with Twitter</a>";
