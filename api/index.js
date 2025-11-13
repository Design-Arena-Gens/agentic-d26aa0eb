export default function handler(req, res) {
  res.setHeader('Content-Type', 'text/html; charset=utf-8');

  const html = `<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>HyTech Edge Apache - MariaDB Configuration</title>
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
            max-width: 700px;
            width: 100%;
        }
        h1 {
            color: #1f2937;
            margin-bottom: 20px;
            text-align: center;
        }
        .info-box {
            background: #f3f4f6;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .info-box h2 {
            color: #4b5563;
            font-size: 18px;
            margin-bottom: 15px;
        }
        .code-block {
            background: #1f2937;
            color: #10b981;
            padding: 15px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            overflow-x: auto;
            margin: 10px 0;
        }
        .step {
            background: white;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
        .step-number {
            background: #667eea;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }
        .warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .success {
            background: #d1fae5;
            border-left: 4px solid #10b981;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
        ul {
            margin-left: 20px;
            margin-top: 10px;
        }
        li {
            margin: 8px 0;
            color: #4b5563;
        }
        .download-btn {
            background: #667eea;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .download-btn:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🚀 HyTech Edge Apache Server</h1>

        <div class='success'>
            <strong>✓ Application Deployed Successfully!</strong><br>
            Your PHP Apache server configuration for MariaDB is ready.
        </div>

        <div class='info-box'>
            <h2>📦 About This Project</h2>
            <p style='color: #6b7280; line-height: 1.6;'>
                This is a PHP Apache server configured to connect to an offline MariaDB database named <strong>'mariyabd'</strong>.
                All source files are ready for download and local deployment.
            </p>
        </div>

        <div class='warning'>
            <strong>⚠️ Note:</strong> This deployment is running on Vercel which doesn't support direct MariaDB connections.
            For full offline MariaDB functionality, download the files and run them locally using the instructions below.
        </div>

        <div class='info-box'>
            <h2>🔧 Local Setup Instructions</h2>

            <div class='step'>
                <span class='step-number'>1</span>
                <strong>Install Requirements:</strong>
                <ul>
                    <li>XAMPP or WAMP (includes Apache + MariaDB/MySQL)</li>
                    <li>Or standalone Apache + MariaDB/MySQL</li>
                    <li>PHP 7.4 or higher</li>
                </ul>
            </div>

            <div class='step'>
                <span class='step-number'>2</span>
                <strong>Start Services:</strong>
                <div class='code-block'>
# Using XAMPP Control Panel: Start Apache & MySQL/MariaDB<br><br>
# Or via command line:<br>
sudo systemctl start apache2<br>
sudo systemctl start mariadb
                </div>
            </div>

            <div class='step'>
                <span class='step-number'>3</span>
                <strong>Create Database:</strong>
                <div class='code-block'>
mysql -u root -p<br>
CREATE DATABASE mariyabd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;<br>
exit;
                </div>
            </div>

            <div class='step'>
                <span class='step-number'>4</span>
                <strong>Copy Files to Web Directory:</strong>
                <ul>
                    <li><strong>Windows (XAMPP):</strong> C:\\xampp\\htdocs\\hytech-edge\\</li>
                    <li><strong>Linux:</strong> /var/www/html/hytech-edge/</li>
                    <li><strong>Mac (MAMP):</strong> /Applications/MAMP/htdocs/hytech-edge/</li>
                </ul>
            </div>

            <div class='step'>
                <span class='step-number'>5</span>
                <strong>Configure Database (if needed):</strong>
                <div class='code-block'>
// Edit config.php if your database settings are different:<br>
define('DB_HOST', 'localhost');<br>
define('DB_USER', 'root');<br>
define('DB_PASS', '');<br>
define('DB_NAME', 'mariyabd');<br>
define('DB_PORT', 3306);
                </div>
            </div>

            <div class='step'>
                <span class='step-number'>6</span>
                <strong>Run Setup Script:</strong>
                <div class='code-block'>
http://localhost/hytech-edge/setup.php
                </div>
                <p style='color: #6b7280; margin-top: 10px; font-size: 14px;'>
                    This will create sample tables and insert test data.
                </p>
            </div>

            <div class='step'>
                <span class='step-number'>7</span>
                <strong>Access Application:</strong>
                <div class='code-block'>
http://localhost/hytech-edge/
                </div>
            </div>
        </div>

        <div class='info-box'>
            <h2>📝 Database Configuration</h2>
            <div class='code-block'>
Host: localhost<br>
Database: mariyabd<br>
User: root<br>
Password: (empty by default)<br>
Port: 3306<br>
Charset: utf8mb4
            </div>
        </div>

        <div class='info-box'>
            <h2>📂 Project Files Included</h2>
            <ul>
                <li><strong>index.php</strong> - Main application with database connection test</li>
                <li><strong>config.php</strong> - Database configuration and helper functions</li>
                <li><strong>setup.php</strong> - Database setup script with sample data</li>
                <li><strong>.htaccess</strong> - Apache configuration file</li>
                <li><strong>package.json</strong> - Project metadata</li>
            </ul>
        </div>

        <div class='info-box'>
            <h2>✨ Features</h2>
            <ul>
                <li>✓ Offline MariaDB/MySQL connection</li>
                <li>✓ Pre-configured for localhost</li>
                <li>✓ Sample database tables and data</li>
                <li>✓ Modern responsive UI</li>
                <li>✓ Error handling and debugging</li>
                <li>✓ UTF-8 character support</li>
            </ul>
        </div>

        <div class='info-box'>
            <h2>🔍 Troubleshooting</h2>
            <ul>
                <li><strong>Can't connect to database:</strong> Make sure MariaDB/MySQL service is running</li>
                <li><strong>Access denied:</strong> Check database credentials in config.php</li>
                <li><strong>Database not found:</strong> Run setup.php to create the database</li>
                <li><strong>Port already in use:</strong> Change Apache port in httpd.conf</li>
            </ul>
        </div>

        <div style='text-align: center; margin-top: 30px; padding-top: 20px; border-top: 2px solid #e5e7eb;'>
            <p style='color: #6b7280; font-size: 14px;'>
                HyTech Edge Apache Server v1.0.0<br>
                MariaDB Offline Connection Ready
            </p>
        </div>
    </div>
</body>
</html>`;

  res.status(200).send(html);
}
