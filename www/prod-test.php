<?php
echo "<h1>Production Ortamı Testi</h1>";

// PHP ayarlarını kontrol et
echo "<h3>Production PHP Ayarları:</h3>";
echo "display_errors: " . (ini_get('display_errors') ? 'AÇIK' : 'KAPALI') . "<br>";
echo "memory_limit: " . ini_get('memory_limit') . "<br>";
echo "opcache.enable: " . ini_get('opcache.enable') . "<br>";

// Veritabanı bağlantısı
try {
    $host = getenv('DB_HOST') ?: 'db';
    $dbname = getenv('DB_NAME') ?: 'myapp_prod';
    $username = getenv('DB_USER') ?: 'myapp_user';
    $password = getenv('DB_PASSWORD') ?: 'KarmaşıkŞifre456!';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    echo "<p style='color: green;'>✅ Production DB bağlantısı başarılı!</p>";
    
    // Basit performans testi
    $start = microtime(true);
    $pdo->query("SELECT 1");
    $end = microtime(true);
    
    echo "DB sorgu süresi: " . round(($end - $start) * 1000, 2) . " ms<br>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ DB hatası: " . $e->getMessage() . "</p>";
}

// Ortam bilgisi
echo "<h3>Ortam Bilgisi:</h3>";
echo "CONTAINER: " . gethostname() . "<br>";
echo "PHP: " . phpversion() . "<br>";

// Güvenlik testi - hata mesajları kapalı mı?
echo "<h3>Güvenlik Testi:</h3>";
echo "Hata gösterimi: " . (ini_get('display_errors') ? 'AÇIK ⚠️' : 'KAPALI ✅') . "<br>";

// OPcache durumu
if (function_exists('opcache_get_status')) {
    $opcache = opcache_get_status();
    echo "OPcache: " . ($opcache['opcache_enabled'] ? 'AKTİF ✅' : 'PASİF ⚠️') . "<br>";
}
?>
