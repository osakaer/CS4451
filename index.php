<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $project = htmlspecialchars($_POST['project_name']);
    $author = htmlspecialchars($_POST['author']);
    $desc = nl2br(htmlspecialchars($_POST['description']));
    $date = date("F j, Y, g:i a");

    echo "
    <html>
    <head>
        <style>
            body { background: #f4f7f6; padding: 50px; font-family: 'Segoe UI', serif; }
            .report-box { 
                background: white; 
                max-width: 800px; 
                margin: auto; 
                padding: 50px; 
                box-shadow: 0 0 20px rgba(0,0,0,0.1); 
                border-top: 10px solid #e73c7e;
            }
            .header { border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 30px; }
            .meta { color: #666; font-size: 0.9em; margin-bottom: 30px; }
            h1 { margin: 0; color: #333; }
            .content { line-height: 1.8; color: #444; }
            .btn-print { 
                background: #23a6d5; color: white; padding: 10px 25px; border: none; 
                border-radius: 5px; cursor: pointer; margin-top: 20px;
            }
            @media print { .btn-print { display: none; } body { background: white; padding: 0; } }
        </style>
    </head>
    <body>
        <div class='report-box'>
            <div class='header'>
                <h1>$project</h1>
            </div>
            <div class='meta'>
                <p><strong>Prepared by:</strong> $author</p>
                <p><strong>Date:</strong> $date</p>
            </div>
            <div class='content'>
                <h3>Executive Summary</h3>
                <p>$desc</p>
            </div>
            <button class='btn-print' onclick='window.print()'>Print to PDF</button>
        </div>
    </body>
    </html>";
}
?>
