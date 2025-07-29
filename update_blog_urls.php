<?php
// Database configuration
$host = '127.0.0.1';
$db   = 'ominimart_';
$user = 'root';
$pass = 'kartik@123';
$charset = 'utf8mb4';

// DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    // Connect to DB
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // List of old URL variants and the replacement
    $replacements = [
        'http://localhost/omnimart_v/core/public/storage/images/catalog/data/' => 'https://o.innowaveinfotech.com/core/public/storage/images/catalog/data/',
        // 'http://takeit2day.com/image/catalog/data/'  => 'http://localhost/omnimart_v/core/public/storage/images/catalog/data/',
        // 'https://www.takeit2day.com/image/catalog/data/' => 'http://localhost/omnimart_v/core/public/storage/images/catalog/data/',
        // 'http://www.takeit2day.com/image/catalog/data/'  => 'http://localhost/omnimart_v/core/public/storage/images/catalog/data/',
    ];

    // Counter
    $totalUpdated = 0;

    // Loop through all replacements
    foreach ($replacements as $old => $new) {
        $stmt = $pdo->prepare("
            UPDATE posts
            SET details = REPLACE(details, :old, :new)
            WHERE details LIKE CONCAT('%', :match, '%')
        ");
        $stmt->execute([
            ':old' => $old,
            ':new' => $new,
            ':match' => $old,
        ]);
        $count = $stmt->rowCount();
        echo "Replaced '$old' → '$new' in $count rows.\n";
        $totalUpdated += $count;
    }

    echo "\n✅ Total rows updated: $totalUpdated\n";

} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage();
}
