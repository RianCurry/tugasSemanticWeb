# 05 — Setup GitHub & Deploy Trigger

## Status Saat Ini (Lokal)
- Repo git: ada (`master`, commit awal ada).
- Remote: **belum ada** (`git remote -v` kosong).
- Working tree: ada perubahan lokal (termasuk file deployment ini) yang belum di-commit.

## Langkah Aman (Manual oleh Pengguna)
1. Buat repository GitHub kosong (private direkomendasikan untuk proyek akademik).
2. Jangan upload `.env` atau secret.
3. Tambahkan remote:
   ```bash
   git remote add origin <URL_REPO_GITHUB>
   git branch -M main
   git push -u origin main
   ```
4. Jika GitHub meminta autentikasi (PAT/SSH/SSO), lakukan login manual. Agen tidak boleh mengarang keberhasilan push.

## Sebelum Push — Checklist
- [ ] `git status` tidak memuat `.env`, credential, dump data pribadi.
- [ ] `.gitignore` aktif.
- [ ] `APP_KEY`, password DB, `PII_HMAC_KEY`, token Fuseki tidak ada di kode.
- [ ] Data demo bersifat sintetis.

## Hubungkan ke Render
1. Render Dashboard > New + > Web Service.
2. Pilih repo GitHub.
3. Runtime: Docker.
4. Branch: `main` (atau branch yang dipilih).
5. Set environment variables (lihat `09-environment-variables.md`).
6. Deploy.

## Update Aplikasi
```bash
git add <file>
git commit -m "deskripsi"
git push origin main
```
Render auto-deploy jika diaktifkan.

## Catatan Secret
- Jika secret pernah ter-commit: rotasi secret segera, hapus dari riwayat dengan prosedur yang disetujui (mis. git filter-repo/BFG), paksa review akses. Jangan hanya hapus di commit terbaru.
