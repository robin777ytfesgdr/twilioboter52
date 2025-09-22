<?php
// index.php - Simple landing page for Telegram + Twilio bot

// Load users.json if it exists
$usersFile = __DIR__ . '/users.json';
$usersData = "{}";
if (file_exists($usersFile)) {
    $usersData = file_get_contents($usersFile);
}

// Load error.log if it exists
$errorFile = __DIR__ . '/error.log';
$errorLog = "";
if (file_exists($errorFile)) {
    $errorLog = file_get_contents($errorFile);
}

// Basic HTML output
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Telegram + Twilio Bot</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
        }
        pre {
            background: #eee;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
        }
        .section {
            margin-bottom: 30px;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            color: #888;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Telegram + Twilio Bot</h1>
        <p>This is the landing page for your Python Telegram bot hosted on Render (Docker).</p>

        <div class="section">
            <h2>📂 Users.json</h2>
            <pre><?php echo htmlspecialchars($usersData); ?></pre>
        </div>

        <div class="section">
            <h2>⚠️ Error Log</h2>
            <pre><?php echo htmlspecialchars($errorLog ?: "No errors logged yet."); ?></pre>
        </div>

        <div class="section">
            <h2>ℹ️ Status</h2>
            <p>The bot backend runs in Python (Flask + Telebot). This page is only a placeholder for HTTP requests to the root path.</p>
        </div>

        <div class="footer">
            <p>Made with ❤️ for Telegram + Twilio integration</p>
        </div>
    </div>
</body>
</html>
