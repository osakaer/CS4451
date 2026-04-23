<?php
// Set the timezone (Optional: Adjust 'Asia/Bangkok' to your local timezone)
date_default_timezone_set('Asia/Bangkok');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Capture and sanitize inputs
    $username = htmlspecialchars($_POST['username'] ?? 'N/A');
    $fullname = htmlspecialchars($_POST['fullname'] ?? 'N/A');
    $password = htmlspecialchars($_POST['password'] ?? 'N/A'); 
    
    // 2. Generate Timestamp
    $creation_time = date("F j, Y, g:i:s a"); // Format: April 23, 2026, 10:45:12 am

    // 3. Validation
    $error = "";
    if (strlen($_POST['username']) > 20) $error = "Username is too long.";
    if (strlen($_POST['fullname']) > 200) $error = "Full name is too long.";
    if (strlen($_POST['password']) > 10) $error = "Password is too long.";

    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Account Creation Report</title>
        <style>
            body { font-family: 'Segoe UI', sans-serif; background: #e9ecef; display: flex; justify-content: center; padding: 40px; }
            .container { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 500px; border-top: 8px solid #28a745; position: relative; }
            .success-banner { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; text-align: center; font-weight: bold; margin-bottom: 25px; }
            .timestamp-badge { font-size: 0.8em; color: #666; font-weight: normal; display: block; margin-top: 5px; }
            h2 { color: #333; margin-top: 0; text-align: center; }
            .info-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            .info-table td { padding: 12px; border-bottom: 1px solid #eee; }
            .label { font-weight: bold; color: #444; width: 35%; }
            .value { color: #007bff; font-family: 'Courier New', monospace; font-weight: bold; word-break: break-all; }
            .footer-timestamp { margin-top: 40px; text-align: center; font-size: 0.85em; color: #999; border-top: 1px dashed #ccc; padding-top: 10px; }
            .actions { margin-top: 30px; display: flex; gap: 10px; }
            button { flex: 1; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
            .btn-print { background: #007bff; color: white; }
            .btn-back { background: #6c757d; color: white; }
            @media print { .actions, .btn-back { display: none; } .container { box-shadow: none; border: 1px solid #ccc; } }
        </style>
    </head>
    <body>
        <div class='container'>";

    if ($error) {
        echo "<h2 style='color: #dc3545;'>Validation Error</h2>";
        echo "<p>$error</p>";
        echo "<button class='btn-back' onclick='history.back()'>Go Back</button>";
    } else {
        echo "<div class='success-banner'>
                ✅ 1 User Account Successfully Created
                <span class='timestamp-badge'>Process completed at: $creation_time</span>
              </div>";
        
        echo "<h2>System Registration Report</h2>";
        
        echo "<table class='info-table'>
                <tr>
                    <td class='label'>Username</td>
                    <td class='value'>$username</td>
                </tr>
                <tr>
                    <td class='label'>Full Name</td>
                    <td class='value'>$fullname</td>
                </tr>
                <tr>
                    <td class='label'>Plain Password</td>
                    <td class='value'>$password</td>
                </tr>
                <tr>
                    <td class='label'>Status</td>
                    <td class='value' style='color:#28a745;'>ACTIVE</td>
                </tr>
              </table>";
        
        echo "<div class='footer-timestamp'>
                <strong>Official Record Generated:</strong> $creation_time
              </div>";

        echo "<div class='actions'>
                <button class='btn-print' onclick='window.print()'>Print to PDF</button>
              </div>";
    }

    echo "</div></body></html>";
} else {
    header("Location: index.html");
    exit();
}
?>
