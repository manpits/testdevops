# Praktikum Uji Kompetensi Matakuliah DevOps: CI/CD Laravel (Branch -> PR -> Merge -> Auto-Deploy)

Selamat datang di **Praktikum Uji Kompetensi Matakuliah DevOps**! Di praktikum ini, adik-adik mahasiswa boleh menggunakan bantuan AI untuk menulis kode fitur dan unit test pada aplikasi **Laravel** ini, **tetapi wajib menerapkan alur kerja Git & CI/CD yang benar**.

> Repository template ini sudah berisi proyek **Laravel** siap pakai lengkap dengan `Dockerfile`, `docker-compose.yml`, dan `.github/workflows/ci-cd.yml` (port `8080`, tanpa database).

---

## Langkah Setup Awal (Wajib Sebelum Fitur 1)
1. **Siapkan Akun GitHub & Personal Access Token (PAT):**
   - Pastikan memiliki akun GitHub pribadi yang aktif.
   - Buat **Personal Access Token (PAT)** di GitHub: **Settings → Developer settings → Personal access tokens → Tokens (classic) → Generate new token (classic)**, centang scope **`repo`** dan **`workflow`**, lalu simpan token (`ghp_...`) tersebut sebagai pengganti password saat melakukan `git push`.
2. Klik **`Use this template` → `Create a new repository`** di akun GitHub adik-adik mahasiswa (set **Public**).
3. Hubungkan **VM Debian** masing-masing ke repository ini menggunakan **Self-Hosted Runner**:
   - Buka **Settings → Actions → Runners → New self-hosted runner** (Linux).
   - SSH ke VM Debian masing-masing (`ssh <NIM>@<IP-VM>`, password `<NIM>`), lalu jalankan:
     ```bash
     cd /opt/actions-runner
     ./config.sh --url https://github.com/<USERNAME>/<NAMA-REPO> --token <TOKEN_DARI_GITHUB>
     sudo ./svc.sh install
     sudo ./svc.sh start
     ```
   - Pastikan status runner di GitHub berubah menjadi **Idle** (hijau).
4. Clone repository milik sendiri ke laptop:
   ```bash
   git clone https://github.com/<USERNAME>/<NAMA-REPO>.git
   cd <NAMA-REPO>
   ```
5. Aktifkan **Branch Protection** pada branch `main`:
   - Buka **Settings → Branches → Add classic branch protection rule**.
   - Branch name pattern: `main`.
   - Centang **Require a pull request before merging** → **Create**.
   - *(Setelah PR #1 hijau)* Edit rule `main` → centang **Require status checks to pass before merging** dan pilih `test`.

---

## Aturan Pengerjaan 5 Fitur
1. **Dilarang `push` langsung ke `main`.**
2. Setiap fitur wajib dikerjakan pada **branch terpisah** (contoh: `feat/fitur-1`, `feat/fitur-2`, dst.).
3. Setiap fitur wajib memiliki **minimal 1 unit/feature test** di folder `tests/` yang diuji otomatis oleh `php artisan test`.
4. Alur per fitur:
   ```text
   git checkout main && git pull origin main
   git checkout -b feat/fitur-X
     -> buat fitur Laravel + test
     -> git add . && git commit -m "feat: ..." && git push -u origin feat/fitur-X
     -> buat Pull Request ke main
     -> pastikan CI (test) HIJAU / tidak ada error
     -> Merge Pull Request ke main
     -> cek tab Actions (deploy) & akses http://<IP-VM>:8080
   ```
5. Aplikasi harus berjalan di port **8080** pada VM Debian masing-masing.
