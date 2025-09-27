<?php
// DB (already done earlier)
$host = "localhost";
$dbname = "todo_meme_app";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ DB connection failed: " . $e->getMessage());
}

// =============================
// Twitter OAuth 2.0 Credentials
// =============================
// ⚠️ Replace with real values from Developer Portal (User Auth Settings)
define("TW_CLIENT_ID",     "YOUR_CLIENT_ID");
define("TW_CLIENT_SECRET", "YOUR_CLIENT_SECRET");
define("TW_REDIRECT_URI",  "http://localhost/callback.php"); // update if deployed

// Twitter endpoints
define("TW_AUTH_URL", "https://twitter.com/i/oauth2/authorize");
define("TW_TOKEN_URL", "https://api.twitter.com/2/oauth2/token");
define("TW_ME_URL",    "https://api.twitter.com/2/users/me");

// Scopes (permissions)
define("TW_SCOPES", "tweet.read tweet.write users.read offline.access");
?>
