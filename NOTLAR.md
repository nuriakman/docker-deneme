# 🐳 DOCKER - APACHE + PHP + MYSQL GELİŞTİRME ORTAMI KURULUM NOTLARI

## 📋 LOCAL DEVELOPMENT ORTAMI KURULUMU

### 1. **Docker Kurulumu (MacOS)**

- Docker Desktop indir ve kur
- Terminali aç ve kontrol et: `docker --version`

### 2. **Proje Klasörü Oluşturma**

```bash
mkdir docker-projem
cd docker-projem
```

### 3. **Docker Compose Dosyası** (`docker-compose.yml`)

```yaml
services:
  web:
    image: php:8.2-apache
    container_name: php-apache
    ports:
      - '80:80'
    volumes:
      - ./www:/var/www/html
    depends_on:
      - db
    networks:
      - app-network

  db:
    image: mysql:8.0
    container_name: mysql-db
    environment:
      MYSQL_ROOT_PASSWORD: rootpassword
      MYSQL_DATABASE: myapp
      MYSQL_USER: devuser
      MYSQL_PASSWORD: devpass
    ports:
      - '3306:3306'
    volumes:
      - db_data:/var/lib/mysql
    networks:
      - app-network

volumes:
  db_data:

networks:
  app-network:
    driver: bridge
```

### 4. **www Klasörü ve İlk PHP Dosyası**

```bash
mkdir www
```

`www/index.php`:

```php
<?php
echo "<h1>Merhaba Docker!</h1>";
echo "<p>PHP çalışıyor: " . phpversion() . "</p>";

try {
    $pdo = new PDO('mysql:host=db;dbname=myapp', 'devuser', 'devpass');
    echo "<p style='color: green;'>✅ MySQL bağlantısı başarılı!</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ MySQL bağlantı hatası: " . $e->getMessage() . "</p>";
}
?>
```

### 5. **Konteynerleri Çalıştırma**

```bash
docker-compose up -d
docker-compose ps  # Kontrol et
```

### 6. **MySQL Eklentileri için Dockerfile** (`Dockerfile`)

```dockerfile
FROM php:8.2-apache

# PHP eklentilerini kur
RUN docker-php-ext-install pdo pdo_mysql mysqli
RUN a2enmod rewrite

# Gerekli sistem paketlerini kur
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    && docker-php-ext-install zip

# Özel php.ini dosyasını kopyala
COPY config/php.ini /usr/local/etc/php/conf.d/custom.ini
```

### 7. **Docker Compose'u Güncelle** (`docker-compose.yml`)

```yaml
web:
  build: . # ← image yerine build kullan
  # ... diğer ayarlar aynı
```

### 8. **PHP Konfigürasyonu** (`config/php.ini`)

```ini
memory_limit = 256M
upload_max_filesize = 64M
post_max_size = 64M
max_execution_time = 120
max_input_time = 60
display_errors = On
display_startup_errors = On
error_reporting = E_ALL
date.timezone = Europe/Istanbul
```

### 9. **MySQL Konfigürasyonu** (`config/my.cnf`)

```ini
[mysqld]
character-set-server = utf8mb4
collation-server = utf8mb4_unicode_ci
default_authentication_plugin = mysql_native_password
max_connections = 100

[client]
default-character-set = utf8mb4

[mysql]
default-character-set = utf8mb4
```

### 10. **Test ve Geliştirme**

- **Web sitesi:** http://localhost
- **Test dosyası:** `www/test.php`
- **Veritabanı testi yap**

### 11. **Kullanışlı Komutlar**

```bash
# Konteynerleri başlat/durdur
docker-compose up -d
docker-compose down

# Logları görüntüle
docker-compose logs

# Konteyner içinde komut çalıştır
docker-compose exec web bash
docker-compose exec db mysql -u devuser -pdevpass myapp

# Yeniden build
docker-compose up -d --build
```

## 🎯 ÖNEMLİ NOTLAR

- **`build: .`** = Mevcut dizindeki Dockerfile'ı kullan
- **`docker-php-ext-install`** = PHP eklentileri kurmak için
- **Volume'ler** = Dosya değişiklikleri anında yansır
- **Network** = Konteynerlerin birbiriyle iletişimi

---

**NOT:** Bu notlar sunucu kurulumu öncesine kadar olan local development ortamını kapsar. Production için ek güvenlik ve optimizasyon ayarları gerekir.

---

**✅ LOCAL ORTAM HAZIR!** Artık http://localhost adresinden projene erişebilirsin.
