<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input
    $project = htmlspecialchars($_POST['project_name']);
    $author = htmlspecialchars($_POST['author']);
    $desc = htmlspecialchars($_POST['description']);
    $date = date("Y-m-d H:i:s");

    echo "<html><head><title>Final Report</title></head><body style='font-family:sans-serif; border:2px solid #333; padding:20px; max-width:600px;'>";
    echo "<h1>Project Report</h1>";
    echo "<hr>";
    echo "<p><strong>Date Generated:</strong> $date</p>";
    echo "<p><strong>Project:</strong> $project</p>";
    echo "<p><strong>Author:</strong> $author</p>";
    echo "<h3>Summary:</h3>";
    echo "<p>$desc</p>";
    echo "<br><button onclick='window.print()'>Print to PDF</button>";
    echo "</body></html>";
} else {
    echo "No data submitted.";
}
?>
