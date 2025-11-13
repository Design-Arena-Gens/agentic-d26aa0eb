<?php
// Database Configuration for MariaDB
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mariyabd');
define('DB_PORT', 3306);

// Create connection to MariaDB
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>MariaDB Connection Test</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
        }
        .success {
            color: #10b981;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }
        .info {
            background: #f3f4f6;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .info-item {
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #4b5563;
            display: inline-block;
            width: 150px;
        }
        .value {
            color: #1f2937;
        }
        h1 {
            color: #1f2937;
            margin-bottom: 30px;
            text-align: center;
        }
        .query-section {
            margin-top: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background: #667eea;
            color: white;
            font-weight: bold;
        }
        tr:hover {
            background: #f9fafb;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🚀 HyTech Edge Apache Server</h1>
        <div class='success'>✓ Successfully Connected to MariaDB!</div>

        <div class='info'>
            <div class='info-item'>
                <span class='label'>Database Host:</span>
                <span class='value'>" . DB_HOST . "</span>
            </div>
            <div class='info-item'>
                <span class='label'>Database Name:</span>
                <span class='value'>" . DB_NAME . "</span>
            </div>
            <div class='info-item'>
                <span class='label'>Database User:</span>
                <span class='value'>" . DB_USER . "</span>
            </div>
            <div class='info-item'>
                <span class='label'>Server Version:</span>
                <span class='value'>" . $conn->server_info . "</span>
            </div>
            <div class='info-item'>
                <span class='label'>Connection Status:</span>
                <span class='value' style='color: #10b981; font-weight: bold;'>Active</span>
            </div>
        </div>";

// Show existing tables
$result = $conn->query("SHOW TABLES");
if ($result && $result->num_rows > 0) {
    echo "<div class='query-section'>
            <h2 style='color: #1f2937; margin-bottom: 15px;'>Database Tables</h2>
            <table>
                <thead>
                    <tr>
                        <th>Table Name</th>
                    </tr>
                </thead>
                <tbody>";

    while($row = $result->fetch_array()) {
        echo "<tr><td>" . $row[0] . "</td></tr>";
    }

    echo "</tbody></table></div>";
} else {
    echo "<div class='query-section'>
            <p style='color: #6b7280;'>No tables found in database. Ready to create new tables.</p>
          </div>";
}

echo "    </div>
</body>
</html>";

$conn->close();
?>
