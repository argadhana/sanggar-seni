# Deploy Production di VPS Ubuntu untuk `artisan-gallery`

Panduan ini khusus untuk repo ini. Stack production yang disarankan:

- Ubuntu `24.04 LTS` atau `22.04 LTS`
- Docker Engine + Docker Compose Plugin
- Host Nginx sebagai reverse proxy
- Container:
  - `app`
  - `queue`
  - `scheduler`
  - `pgsql`
  - `redis`
  - `wa-gateway`

`Ubuntu 20.04` tidak saya sarankan untuk instalasi baru. Docker saat ini mendokumentasikan Ubuntu yang didukung untuk install resmi sebagai `24.04 LTS` dan `22.04 LTS`: [Docker Docs](https://docs.docker.com/engine/install/ubuntu/). Ubuntu juga sudah menyatakan `20.04` melewati masa standard support: [Ubuntu](https://ubuntu.com/blog/ubuntu-20-04-lts-end-of-standard-support-options-for-aws).

Laravel deployment reference: [Laravel 12 Deployment](https://laravel.com/docs/12.x/deployment).

## 1. Spesifikasi Minimum

Target deployment saat ini:

- domain: `sanggarsenisamudra.com`
- IP server: `103.146.203.229`

- `2 vCPU`
- `4 GB RAM`
- `40 GB SSD`

Lebih nyaman:

- `4 vCPU`
- `8 GB RAM`

## 2. Persiapan VPS Awal

Login sebagai `root`, lalu buat user deploy:

```bash
adduser deploy
usermod -aG sudo deploy
mkdir -p /home/deploy/.ssh
cp /root/.ssh/authorized_keys /home/deploy/.ssh/authorized_keys
chown -R deploy:deploy /home/deploy/.ssh
chmod 700 /home/deploy/.ssh
chmod 600 /home/deploy/.ssh/authorized_keys
```

Opsional tapi sangat disarankan:

- nonaktifkan login password SSH
- nonaktifkan login root SSH

Contoh `sshd_config`:

```text
PermitRootLogin no
PasswordAuthentication no
PubkeyAuthentication yes
```

Lalu restart SSH:

```bash
sudo systemctl restart ssh
```

Set timezone dan firewall:

```bash
sudo timedatectl set-timezone Asia/Jakarta
sudo ufw allow OpenSSH
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

Catatan:

- Jangan buka `5432`, `6379`, atau `5001` ke internet.
- File `compose.production.yaml` sudah membatasi port sensitif ke `127.0.0.1`.

## 3. Install Docker

Masuk sebagai user `deploy`:

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y ca-certificates curl gnupg git ufw

sudo install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo tee /etc/apt/keyrings/docker.asc > /dev/null
sudo chmod a+r /etc/apt/keyrings/docker.asc

echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu \
$(. /etc/os-release && echo "$VERSION_CODENAME") stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo usermod -aG docker $USER
newgrp docker
```

Verifikasi:

```bash
docker --version
docker compose version
```

## 4. Clone Repo

```bash
cd /srv
sudo mkdir -p /srv/artisan-gallery
sudo chown -R deploy:deploy /srv/artisan-gallery
git clone <URL-REPO-ANDA> /srv/artisan-gallery
cd /srv/artisan-gallery
```

## 5. Siapkan File Environment Production

Template production sudah disediakan di:

- [.env.production.example](/Users/argadhana/Development/sanggar-seni/artisan-gallery/.env.production.example)

Copy lalu isi:

```bash
cp .env.production.example .env
```

Hal yang wajib Anda ganti:

- `APP_KEY`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`
- `MAIL_*`
- `WA_GATEWAY_ADMIN_NUMBERS`
- `WA_GATEWAY_KEY`

Generate `APP_KEY`:

```bash
php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"
```

Lalu tempel hasilnya ke `.env`.

## 6. Compose Production yang Dipakai

File production sudah disiapkan di:

- [compose.production.yaml](/Users/argadhana/Development/sanggar-seni/artisan-gallery/compose.production.yaml)
- [deploy.sh](/Users/argadhana/Development/sanggar-seni/artisan-gallery/deploy.sh)

Perbedaan utamanya dari compose lokal:

- image app dibuild khusus production dari [deploy/docker/production.Dockerfile](/Users/argadhana/Development/sanggar-seni/artisan-gallery/deploy/docker/production.Dockerfile)
- tidak lagi bergantung pada `vendor/laravel/sail`
- database tidak diexpose publik
- redis tidak diexpose publik
- `wa-gateway` hanya bind ke `127.0.0.1`
- app hanya bind ke `127.0.0.1:8080`
- ada service `queue`
- ada service `scheduler`
- semua service pakai `restart: unless-stopped`
- asset build dan `composer install` dilakukan saat image build
- file upload dan cache penting dipersistenkan lewat named volume

Jalankan build awal:

```bash
./deploy.sh
```

## 7. Inisialisasi Laravel

Setelah container hidup:

```bash
./deploy.sh
```

`deploy.sh` akan:

- optional `git pull` branch aktif
- validasi `.env`
- `docker compose up -d --build`
- tunggu database siap
- jalankan `migrate --force`
- jalankan `storage:link`
- jalankan `optimize:clear` dan `optimize`

Kalau memakai seeder demo:

```bash
docker compose -f compose.production.yaml exec app php artisan db:seed --force
```

Untuk production nyata, biasanya `db:seed` demo tidak dijalankan.

## 8. Install dan Konfigurasi Nginx Reverse Proxy

Install Nginx:

```bash
sudo apt install -y nginx certbot python3-certbot-nginx
```

Contoh konfigurasi sudah disiapkan di:

- [deploy/nginx/artisan-gallery.conf.example](/Users/argadhana/Development/sanggar-seni/artisan-gallery/deploy/nginx/artisan-gallery.conf.example)

Copy ke server:

```bash
sudo cp deploy/nginx/artisan-gallery.conf.example /etc/nginx/sites-available/artisan-gallery
```

Edit `server_name`, `ssl_certificate`, dan `ssl_certificate_key`.

Untuk domain Anda, default file ini sudah diset ke:

- `sanggarsenisamudra.com`
- `www.sanggarsenisamudra.com`

Aktifkan site:

```bash
sudo ln -s /etc/nginx/sites-available/artisan-gallery /etc/nginx/sites-enabled/artisan-gallery
sudo nginx -t
sudo systemctl reload nginx
```

Kalau sertifikat belum ada:

```bash
sudo certbot --nginx -d sanggarsenisamudra.com -d www.sanggarsenisamudra.com
```

## 9. Proteksi `wa-gateway` di Production

Jangan expose `wa-gateway` ke publik.

Di file production, port dashboard WhatsApp sudah dibatasi seperti ini:

```yaml
ports:
  - "127.0.0.1:${WA_GATEWAY_PORT:-5001}:5001"
```

Artinya dashboard hanya bisa diakses dari server lokal.

Cara akses yang disarankan:

```bash
ssh -L 5001:127.0.0.1:5001 deploy@103.146.203.229
```

Lalu buka di laptop Anda:

```text
http://127.0.0.1:5001/dashboard
```

Ini adalah cara paling aman untuk:

- scan QR
- cek session
- maintenance `wa-gateway`

Tambahan proteksi yang disarankan:

- isi `WA_GATEWAY_KEY` dengan string random yang kuat
- backup folder:
  - `docker/wa-gateway/wa_credentials`
  - `docker/wa-gateway/media`
- jangan jadikan dashboard WhatsApp sebagai subdomain publik
- monitor session aktif setelah reboot server

## 10. Perintah Operasional Harian

Lihat status:

```bash
docker compose -f compose.production.yaml ps
```

Lihat log app:

```bash
docker compose -f compose.production.yaml logs -f app
```

Lihat log queue:

```bash
docker compose -f compose.production.yaml logs -f queue
```

Lihat log wa-gateway:

```bash
docker compose -f compose.production.yaml logs -f wa-gateway
```

Restart semua service:

```bash
docker compose -f compose.production.yaml restart
```

Deploy update aplikasi:

```bash
cd /srv/artisan-gallery
./deploy.sh
```

Opsi yang tersedia:

```bash
SKIP_PULL=1 ./deploy.sh
SKIP_BUILD=1 ./deploy.sh
DEPLOY_BRANCH=main ./deploy.sh
COMPOSE_FILE=compose.production.yaml ./deploy.sh
```

## 11. Backup yang Wajib

Minimal backup:

- database PostgreSQL
- folder `storage/app/public`
- folder `docker/wa-gateway/wa_credentials`

Contoh backup database:

```bash
docker compose -f compose.production.yaml exec -T pgsql \
  pg_dump -U "$DB_USERNAME" "$DB_DATABASE" > backup-$(date +%F).sql
```

## 12. Checklist Pasca-Deploy End-to-End

Setelah deploy selesai, cek semua ini:

### Akses publik

- buka `https://domain-anda`
- cek halaman `Beranda`
- cek `Galeri`
- cek `Seniman`
- cek `Agenda`
- cek `Kontak`

### Login admin

- buka `/admin/login`
- pastikan login berhasil
- cek dashboard `Ringkasan`
- cek semua menu pengaturan halaman

### Media dan upload

- upload gambar karya baru
- upload gambar event
- upload bukti pembayaran registrasi
- pastikan file bisa diakses dari frontend

### Database dan queue

- buat event baru
- edit event
- buat karya baru
- buat jurnal baru
- cek tidak ada error di log `app`
- cek worker `queue` tetap hidup

### WhatsApp

- buka tunnel SSH ke port `5001`
- cek `wa-gateway` status `CONNECTED`
- tes kirim pesan ke nomor admin
- registrasi event berbayar
- upload bukti pembayaran
- pastikan admin menerima notifikasi
- verifikasi pembayaran dari admin
- pastikan user menerima notifikasi

### Event flow

- isi `jam acara`
- cek jam tampil di:
  - halaman agenda
  - detail event
  - form registrasi
  - pesan WhatsApp

### Hardening akhir

- `APP_DEBUG=false`
- `APP_ENV=production`
- port `5432`, `6379`, `5001` tidak terbuka publik
- SSL aktif
- backup pertama berhasil

## 13. Catatan Khusus Repo Ini

- Project ini memakai `PostgreSQL`, bukan MySQL.
- Project ini memakai `database` driver untuk `queue`, `session`, dan `cache` pada template production.
- `wa-gateway` dipakai untuk notifikasi pembayaran dan konfirmasi event.
- `jam acara` sekarang adalah field terpisah pada event, jadi wajib diisi jika Anda ingin notifikasi WhatsApp menampilkan jam yang akurat.

## 14. File yang Disediakan

- [.env.production.example](/Users/argadhana/Development/sanggar-seni/artisan-gallery/.env.production.example)
- [compose.production.yaml](/Users/argadhana/Development/sanggar-seni/artisan-gallery/compose.production.yaml)
- [deploy/docker/production.Dockerfile](/Users/argadhana/Development/sanggar-seni/artisan-gallery/deploy/docker/production.Dockerfile)
- [deploy/nginx/artisan-gallery.conf.example](/Users/argadhana/Development/sanggar-seni/artisan-gallery/deploy/nginx/artisan-gallery.conf.example)
