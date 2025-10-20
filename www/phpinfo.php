<?php
echo "<h1>PHP Konfigürasyon Testi</h1>";

// Bazı PHP ayarlarını göster
echo "<h3>Önemli PHP Ayarları:</h3>";
echo "memory_limit: " . ini_get('memory_limit') . "<br>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "max_execution_time: " . ini_get('max_execution_time') . "<br>";
echo "date.timezone: " . ini_get('date.timezone') . "<br>";
echo "display_errors: " . ini_get('display_errors') . "<br>";

// MySQL bağlantısı ve ayarları
try {
    $pdo = new PDO('mysql:host=db;dbname=myapp', 'devuser', 'devpass');
    echo "<p style='color: green;'>✅ MySQL bağlantısı başarılı!</p>";
    
    // MySQL karakter set kontrolü
    $stmt = $pdo->query("SHOW VARIABLES LIKE 'character_set_%'");
    $charset = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    echo "<h3>MySQL Karakter Seti:</h3>";
    echo "character_set_server: " . $charset['character_set_server'] . "<br>";
    echo "character_set_database: " . $charset['character_set_database'] . "<br>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ MySQL hatası: " . $e->getMessage() . "</p>";
}

// Tüm PHP bilgilerini göster (opsiyonel)
// phpinfo();
?>
