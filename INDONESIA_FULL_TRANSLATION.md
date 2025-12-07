# Panduan Terjemahan Penuh Bahasa Indonesia

## Perubahan yang Telah Dilakukan

Aplikasi ini telah dikonfigurasi untuk mendukung terjemahan penuh ke bahasa Indonesia. Berikut adalah perubahan yang telah dilakukan:

### 1. File Terjemahan Aplikasi
- File: `resources/data/lang/id.json`
- Telah ditambahkan terjemahan untuk kata-kata umum yang digunakan di aplikasi
- Total: 280+ kata/frasa telah diterjemahkan

### 2. File Terjemahan Filament
File terjemahan untuk package Filament sudah dipublish ke folder `lang/vendor/`:
- `lang/vendor/filament/id/` - Terjemahan Filament core
- `lang/vendor/filament-panels/id/` - Terjemahan Filament Panels
- `lang/vendor/filament-tables/id/` - Terjemahan Filament Tables
- `lang/vendor/filament-forms/id/` - Terjemahan Filament Forms
- `lang/vendor/filament-companies/id/` - Terjemahan Filament Companies

### 3. Konfigurasi Middleware
- File: `app/Http/Middleware/ConfigureCurrentCompany.php`
- Middleware telah diupdate untuk memastikan locale diset pada setiap request
- Fallback locale juga diset ke bahasa yang dipilih untuk menghindari fallback ke bahasa Inggris

### 4. Konfigurasi Listener
- File: `app/Listeners/ConfigureCompanyDefault.php`
- Listener telah diupdate untuk mengatur locale aplikasi dan Filament panel
- Fallback locale diset dinamis berdasarkan pengaturan perusahaan

## Cara Menggunakan

### 1. Set Bahasa Indonesia di Pengaturan
1. Login ke aplikasi
2. Buka menu **Settings** > **Localization**
3. Pilih **Language**: **Indonesia** (id)
4. Klik **Save**

### 2. Clear Cache
Setelah mengubah bahasa, clear cache untuk memastikan perubahan diterapkan:
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### 3. Verifikasi Terjemahan
- Semua menu, tombol, dan label harus dalam bahasa Indonesia
- Jika masih ada teks dalam bahasa Inggris, cek apakah kata tersebut sudah ada di file terjemahan

## Menambah Terjemahan Baru

Jika Anda menemukan teks yang masih dalam bahasa Inggris:

### 1. Untuk Teks Aplikasi Custom
Tambahkan terjemahan ke file `resources/data/lang/id.json`:
```json
{
    "Your English Text": "Teks Indonesia Anda",
    ...
}
```

### 2. Untuk Teks Filament Package
Edit file di folder `lang/vendor/`:
- `lang/vendor/filament/id/*.php`
- `lang/vendor/filament-panels/id/*.php`
- `lang/vendor/filament-tables/id/*.php`
- `lang/vendor/filament-forms/id/*.php`
- `lang/vendor/filament-companies/id/*.php`

### 3. Gunakan Fungsi Translate
Untuk teks baru di kode, gunakan fungsi `translate()`:
```php
// Di PHP
translate('Your Text');

// Di Blade
{{ translate('Your Text') }}

// Di Filament Components
->label(translate('Your Label'))
// atau
->localizeLabel()
```

## Troubleshooting

### Masalah: Beberapa teks masih dalam bahasa Inggris
**Solusi:**
1. Clear semua cache: `php artisan cache:clear && php artisan config:clear && php artisan view:clear`
2. Restart web server
3. Hard refresh browser (Ctrl+Shift+R)
4. Periksa apakah kata tersebut ada di file terjemahan

### Masalah: Terjemahan tidak konsisten
**Solusi:**
1. Pastikan locale diset dengan benar di `Settings > Localization`
2. Periksa apakah ada teks yang menggunakan `__()` Laravel helper alih-alih `translate()`
3. Update teks tersebut untuk menggunakan `translate()` atau tambahkan ke file Laravel lang

### Masalah: Cache tidak clear
**Solusi:**
```bash
# Clear semua cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Jika menggunakan OPcache
php artisan optimize:clear
```

## File-file Penting

1. **Terjemahan Aplikasi:**
   - `resources/data/lang/id.json`

2. **Middleware Locale:**
   - `app/Http/Middleware/ConfigureCurrentCompany.php`

3. **Listener Konfigurasi:**
   - `app/Listeners/ConfigureCompanyDefault.php`

4. **Service Provider Terjemahan:**
   - `app/Providers/TranslationServiceProvider.php`

5. **Konfigurasi Transmatic:**
   - `config/transmatic.php`

## Tips

1. **Konsistensi**: Gunakan terjemahan yang konsisten untuk istilah teknis
2. **Konteks**: Beberapa kata memiliki arti berbeda tergantung konteks
3. **Testing**: Selalu test aplikasi setelah menambah terjemahan baru
4. **Backup**: Backup file terjemahan sebelum melakukan perubahan besar

## Kontribusi

Jika Anda menemukan teks yang masih dalam bahasa Inggris atau terjemahan yang kurang tepat, silakan:
1. Tambahkan terjemahan ke file yang sesuai
2. Test perubahan Anda
3. Commit perubahan dengan pesan yang jelas

## Referensi

- Package Transmatic: https://github.com/andrewdwallo/transmatic
- Filament Documentation: https://filamentphp.com/docs
- Laravel Localization: https://laravel.com/docs/localization
