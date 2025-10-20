<?php
echo "<h1>Merhaba Docker!</h1>";
echo "<p>PHP çalışıyor: " . phpversion() . "</p>";

// MySQL bağlantı testi
try {
    $pdo = new PDO('mysql:host=db;dbname=myapp', 'devuser', 'devpass');
    echo "<p style='color: green;'>✅ MySQL bağlantısı başarılı!</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ MySQL bağlantı hatası: " . $e->getMessage() . "</p>";
}
?>
