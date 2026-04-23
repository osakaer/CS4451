<?php
// 1. Database Connection Settings
$host = "localhost";
$user = "myuser";         // Your Adminer username
$pass = "mypassword"; // Your Adminer password
$db   = "user_system";     // The database you just created

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

// Set the timezone for the report
date_default_timezone_set('Asia/Bangkok');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. Capture and sanitize inputs from the form
    $username = htmlspecialchars($_POST['username'] ?? 'N/A');
    $fullname = htmlspecialchars($_POST['fullname'] ?? 'N/A');
    $password = htmlspecialchars($_POST['password'] ?? 'N/A'); 
    $creation_time = date("F j, Y, g:i:s a");

    // 3. Insert Data into MySQL using Prepared Statements (Security Best Practice)
    $stmt = $conn->prepare("INSERT INTO users (username, fullname, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $fullname, $password);

    if ($stmt->execute()) {
        $db_status = "✅ User successfully saved to database.";
    } else {
        $db_status = "❌ Database Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    // 4. Generate the Visual Report
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Account Creation Report</title>
        <style>
            body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; display: flex; justify-content: center; padding: 40px; }
            .container { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.1); width: 450px; border-top: 8px solid #28a745; }
            .status-banner { background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; text-align: center; font-weight: bold; margin-bottom: 20px; font-size: 0.9em; }
            h2 { color: #333; text-align: center; margin-bottom: 25px; }
            .report-table { width: 100%; border-collapse: collapse; }
            .report-table td { padding: 12px; border-bottom: 1px solid #eee; }
            .label { font-weight: bold; color: #666; width: 40%; }
            .value { color: #007bff; font-family: 'Courier New', monospace; font-weight: bold; }
            .footer { margin-top: 30px; text-align: center; font-size: 0.8em; color: #999; border-top: 1px solid #eee; padding-top: 15px; }
            .buttons { margin-top: 25px; display: flex; gap: 10px; }
            button { flex: 1; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: 0.3s; }
            .btn-print { background: #007bff; color: white; }
            .btn-print:hover { background: #0056b3; }
            .btn-back { background: #6c757d; color: white; }
            .btn-back:hover { background: #5a6268; }
            @media print { .buttons { display: none; } .container { box-shadow: none; border: 1px solid #ccc; } }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='status-banner'>$db_status</div>
            <h2>Registration Receipt</h2>
            
            <table class='report-table'>
                <tr>
                    <td class='label'>Username</td>
                    <td class='value'>$username</td>
                </tr>
                <tr>
                    <td class='label'>Full Name</td>
                    <td class='value'>$fullname</td>
                </tr>
                <tr>
                    <td class='label'>Password</td>
                    <td class='value'>$password</td>
                </tr>
                <tr>
                    <td class='label'>Account Status</td>
                    <td class='value' style='color:#28a745;'>ACTIVE</td>
                </tr>
            </table>

            <div class='footer'>
                <strong>Generated on:</strong> $creation_time
            </div>

            <div class='buttons'>
                <button class='btn-print' onclick='window.print()'>Print to PDF</button>
                <button class='btn-back' onclick='location.href=\"userform.html\"'>New User</button>
            </div>
        </div>
    </body>
    </html>";
} else {
    // Redirect back to form if page is accessed directly
    header("Location: index.html");
    exit();
}
?>
