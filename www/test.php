<?php
echo "<h1>Geliştirme Ortamı Testi</h1>";

// Veritabanı işlemleri
try {
    $pdo = new PDO('mysql:host=db;dbname=myapp', 'devuser', 'devpass');
    
    // Test tablosu oluştur
    $pdo->exec("CREATE TABLE IF NOT EXISTS test_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50),
        email VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Test verisi ekle
    $stmt = $pdo->prepare("INSERT INTO test_users (name, email) VALUES (?, ?)");
    $stmt->execute(['Nuri', 'nuri@example.com']);
    
    echo "<p style='color: green;'>✅ Test verisi başarıyla eklendi!</p>";
    
    // Verileri listele
    $stmt = $pdo->query("SELECT * FROM test_users");
    $users = $stmt->fetchAll();
    
    echo "<h3>Kullanıcılar:</h3>";
    echo "<ul>";
    foreach ($users as $user) {
        echo "<li>{$user['name']} - {$user['email']} ({$user['created_at']})</li>";
    }
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Hata: " . $e->getMessage() . "</p>";
}
?>
