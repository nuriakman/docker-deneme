Mevcut SSH anahtarlarınızı görüyorum (`nuriakman` ve `nuriakman.pub`). Bu anahtarları kullanarak sorunu çözelim:

## 1. SSH Agent'a Mevcut Anahtarı Ekle

```bash
eval "$(ssh-agent -s)"
ssh-add ~/.ssh/nuriakman
```

## 2. Public Key'i Kontrol Et ve Kopyala

```bash
cat ~/.ssh/nuriakman.pub
```

Çıkan metni tamamen kopyala (ssh-ed25519 veya ssh-rsa ile başlayan).

## 3. GitHub'a SSH Key Ekle

1. GitHub'da: **Settings** → **SSH and GPG keys** → **New SSH key**
2. **Title**: "MacBook Air" veya istediğin bir isim
3. **Key**: Kopyaladığın public key'i yapıştır
4. **Add SSH key** butonuna tıkla

## 4. Bağlantıyı Test Et

```bash
ssh -T git@github.com
```

Başarılı mesajı görmelisin: "Hi username! You've successfully authenticated..."

## 5. Repository URL'sini SSH Olarak Ayarla

Mevcut repository'de:

```bash
git remote set-url origin git@github.com:username/repository-name.git
```

## 6. Tekrar Push Etmeyi Dene

```bash
git push -u origin main
```

## Eğer Hala Çalışmazsa:

- GitHub'da SSH key'i doğru kopyaladığından emin ol (başında/ortasında/sonunda boşluk olmadan)
- SSH key formatını kontrol et:
  ```bash
  ssh-keygen -l -f ~/.ssh/nuriakman.pub
  ```

Hangi adımda sorun yaşıyorsun veya hata mesajı alıyorsun?
