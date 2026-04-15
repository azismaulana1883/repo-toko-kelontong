# Toko Kelontong

Olshop Laravel dengan tema modern ala marketplace, lengkap dengan katalog produk, session cart, checkout, dan integrasi pembayaran Midtrans Snap. Seluruh stack runtime disiapkan lewat Docker: PHP-FPM, Nginx, MySQL, Mailpit, dan container frontend opsional untuk Vite.

## Stack

- Laravel 13
- Tailwind CSS 4
- Midtrans Snap API
- Docker Compose
- MySQL 8.4

## Menjalankan Project

1. Pastikan Docker Desktop aktif.
2. Isi kredensial Midtrans di file `.env`.
3. Jalankan container utama:

```bash
docker compose up -d --build
```

4. Migrasi dan seed database:

```bash
docker compose exec app php artisan migrate --seed
```

5. Build asset frontend:

```bash
docker compose run --rm frontend sh -c "npm install && npm run build"
```

6. Buka aplikasi di `http://localhost:8080`.

Mailpit tersedia di `http://localhost:8025`.

## Mode Development Frontend

Kalau ingin hot reload Vite:

```bash
docker compose --profile frontend up frontend
```

## Midtrans

Isi variabel berikut di `.env`:

```env
MIDTRANS_MERCHANT_ID=your-merchant-id
MIDTRANS_CLIENT_KEY=your-client-key
MIDTRANS_SERVER_KEY=your-server-key
MIDTRANS_IS_PRODUCTION=false
```

Set notification URL Midtrans ke:

```text
http://your-public-domain/payments/notification
```

Kalau testing lokal, expose aplikasi dengan tunnel seperti ngrok atau Cloudflare Tunnel agar webhook Midtrans bisa menjangkau endpoint tersebut.
