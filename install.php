<?php
declare(strict_types=1);

/**
 * Techno World BD — 1-Click cPanel Installer
 * Visit https://yourdomain.com/install.php after uploading to cPanel.
 * Delete or rename install.php after installation completes.
 */

$message = '';
$error = '';
$done = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = trim($_POST['db_host'] ?? 'localhost');
    $port = (int) ($_POST['db_port'] ?? 3306);
    $name = trim($_POST['db_name'] ?? '');
    $user = trim($_POST['db_user'] ?? '');
    $pass = (string) ($_POST['db_pass'] ?? '');
    $appUrl = rtrim(trim($_POST['app_url'] ?? ''), '/');

    if ($name === '' || $user === '') {
        $error = 'ডেটাবেস নাম এবং ইউজারনেম প্রদান করুন।';
    } else {
        try {
            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            $sql = file_get_contents(__DIR__ . '/database/schema.sql');
            if ($sql === false) {
                throw new RuntimeException('database/schema.sql ফাইলটি পাওয়া যায়নি।');
            }
            $pdo->exec($sql);

            // Set secure bcrypt password hash for admin-TWBD / Twbd@2026
            $adminHash = password_hash('Twbd@2026', PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin-TWBD'");
            $stmt->execute([$adminHash]);

            // Write updated config/config.php
            $cfg = "<?php\ndeclare(strict_types=1);\n\n";
            $cfg .= "\$scheme = (!empty(\$_SERVER['HTTPS']) && \$_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';\n";
            $cfg .= "\$host = \$_SERVER['HTTP_HOST'] ?? 'technoworldbd.com';\n";
            $cfg .= "\$scriptDir = rtrim(str_replace('\\\\', '/', dirname(\$_SERVER['SCRIPT_NAME'] ?? '')), '/');\n";
            $cfg .= "\$detectedBaseUrl = \$scheme . '://' . \$host . (\$scriptDir !== '' && \$scriptDir !== '.' ? \$scriptDir : '');\n\n";
            $cfg .= "\$config = [\n";
            $cfg .= "    'app' => [\n";
            $cfg .= "        'name' => 'Techno World BD',\n";
            $cfg .= "        'name_bn' => 'টেকনো ওয়ার্ল্ড বি.ডি',\n";
            $cfg .= "        'url' => " . var_export($appUrl !== '' ? $appUrl : '', true) . " ?: \$detectedBaseUrl,\n";
            $cfg .= "        'timezone' => 'Asia/Dhaka',\n";
            $cfg .= "        'debug' => false,\n";
            $cfg .= "        'currency' => '৳',\n";
            $cfg .= "        'developer_name' => 'Jainal Abedin',\n";
            $cfg .= "        'developer_url' => 'https://jainalabedin.com',\n";
            $cfg .= "        'company_name' => 'Dream Career IT Bangladesh',\n";
            $cfg .= "        'company_url' => 'https://dcitbd.com',\n";
            $cfg .= "    ],\n";
            $cfg .= "    'db' => [\n";
            $cfg .= "        'host' => " . var_export($host, true) . ",\n";
            $cfg .= "        'port' => " . var_export($port, true) . ",\n";
            $cfg .= "        'database' => " . var_export($name, true) . ",\n";
            $cfg .= "        'username' => " . var_export($user, true) . ",\n";
            $cfg .= "        'password' => " . var_export($pass, true) . ",\n";
            $cfg .= "        'charset' => 'utf8mb4',\n";
            $cfg .= "    ],\n";
            $cfg .= "    'mail' => [\n";
            $cfg .= "        'from_email' => 'contact@technoworldbd.com',\n";
            $cfg .= "        'from_name' => 'Techno World BD',\n";
            $cfg .= "    ],\n";
            $cfg .= "    'google_oauth' => [\n";
            $cfg .= "        'client_id' => '',\n";
            $cfg .= "        'client_secret' => '',\n";
            $cfg .= "        'redirect_uri' => \$detectedBaseUrl . '/auth/google/callback',\n";
            $cfg .= "    ],\n";
            $cfg .= "];\n\n";
            $cfg .= "\$GLOBALS['APP_CONFIG'] = \$config;\n";

            file_put_contents(__DIR__ . '/config/config.php', $cfg);
            $done = true;
            $message = 'ইন্সটলেশন সফল হয়েছে! এখন নিরাপত্তার জন্য install.php ফাইলটি cPanel থেকে মুছে ফেলুন।';
        } catch (Throwable $e) {
            $error = 'ত্রুটি: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Techno World BD — Installer</title>
  <style>
    body{font-family:system-ui,-apple-system,sans-serif;background:linear-gradient(135deg,#e0f2fe,#f8fafc,#eef2ff);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;color:#0f172a;}
    .card{background:#fff;max-width:520px;width:100%;border-radius:18px;padding:32px;box-shadow:0 20px 50px rgba(15,23,42,.08);border:1px solid #e2e8f0;}
    h1{font-size:22px;margin:0 0 6px;}
    p.sub{color:#64748b;font-size:14px;margin:0 0 22px;}
    label{display:block;font-size:13px;font-weight:600;margin:12px 0 5px;color:#334155;}
    input{width:100%;padding:11px 13px;border:1px solid #cbd5e1;border-radius:10px;font-size:14px;box-sizing:border-box;}
    button{width:100%;margin-top:20px;padding:12px;border:0;border-radius:10px;background:linear-gradient(90deg,#0284c7,#4f46e5);color:#fff;font-size:15px;font-weight:600;cursor:pointer;}
    .alert{padding:12px 14px;border-radius:10px;font-size:14px;margin-bottom:14px;}
    .ok{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;}
    .err{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;}
    a.btn{display:inline-block;margin-top:10px;padding:10px 18px;background:#0f172a;color:#fff;border-radius:8px;text-decoration:none;font-size:14px;}
  </style>
</head>
<body>
<div class="card">
  <h1>Techno World BD — cPanel Installer</h1>
  <p class="sub">আপনার cPanel MySQL ডেটাবেস তথ্য দিয়ে সেটআপ সম্পন্ন করুন।</p>
  <?php if ($error !== ''): ?><div class="alert err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if ($done): ?>
    <div class="alert ok"><?= htmlspecialchars($message) ?></div>
    <p style="font-size:14px;">Admin User ID: <strong>admin-TWBD</strong><br>Password: <strong>Twbd@2026</strong></p>
    <a class="btn" href="/">হোম পেজে যান</a>
    <a class="btn" style="background:#0284c7;" href="/login/admin">এডমিন লগইন</a>
  <?php else: ?>
    <form method="post">
      <label>Database Host</label>
      <input name="db_host" value="localhost" required>
      <label>Database Port</label>
      <input name="db_port" value="3306" required>
      <label>Database Name</label>
      <input name="db_name" required>
      <label>Database Username</label>
      <input name="db_user" required>
      <label>Database Password</label>
      <input name="db_pass" type="password">
      <label>Website URL (ঐচ্ছিক, খালি রাখলে অটো ডিটেক্ট হবে)</label>
      <input name="app_url" type="url">
      <button type="submit">ইন্সটল করুন</button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
