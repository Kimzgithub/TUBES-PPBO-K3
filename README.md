# Social Media Backend & Web UI — Beragam (Kelompok 3)

Proyek Tugas Besar **Pemrograman Berorientasi Objek (PBO) & Praktikum** — Program Studi S1 Sistem Informasi.

## 1. Spesifikasi Lingkungan & Tech Stack (Mandatory Poin 3)
- **Framework:** Laravel 13 (`^13.17` / `13.39.0`)
- **Bahasa Pemrograman:** PHP `8.5.12` (kompatibel minimal PHP `8.3.36` / `8.4.27`)
- **Database:** MySQL (`tubes_ppbo_k3`)
- **Authentication & Security:** Laravel Sanctum (`Bearer Token`) + Rate Limiting (`throttle:auth` 5x/menit)

## 2. Penerapan Prinsip OOP (Bobot 35%)
1. **Inheritance & Abstraction (`feature/post`):** `AbstractPost` diturunkan ke `TextPost`, `MediaPost`, dan `PollPost` melalui `PostTypeFactory`.
2. **Polymorphism & Interface (`feature/notification`):** `NotificationChannelInterface` diimplementasikan oleh `InAppChannel` (MySQL) dan `EmailChannel` (SMTP/Log) dengan pemanggilan seragam `$channel->send()`.
3. **Reusable Trait:** `ApiResponse` (format JSON seragam), `HandlesFileUpload` (manajemen file storage), dan `HasReactions` (relasi polimorfik + cascade delete otomatis saat Post/Comment dihapus).
4. **Encapsulation & Dependency Injection:** Seluruh Service menggunakan constructor property promotion `private readonly` terhadap kontrak `RepositoryInterface`.

## 3. Cara Instalasi & Menjalankan di Localhost
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
```
Buka **`http://127.0.0.1:8000`** di browser untuk mencoba langsung antarmuka Web Beragam yang terhubung ke database MySQL.

## 4. Konfigurasi Produksi Aman (Ketentuan Poin 3.6)
Pada server produksi, pastikan variabel berikut di `.env`:
```ini
APP_ENV=production
APP_DEBUG=false
```
Dan pastikan hasil `composer audit` menunjukkan **No security vulnerability advisories found**.

---

## 5. Bukti Pengujian Antarmuka Web UI (Skenario Interaksi 2 POV Akun)

Seluruh fitur Web UI diuji secara langsung pada server lokal (`php artisan serve`) menggunakan **2 sudut pandang akun (POV Akun 1 `@lintang_ui` & POV Akun 2 `@budi_ui`)** untuk membuktikan alur *end-to-end* mulai dari autentikasi, pembuatan 3 jenis postingan OOP (`TextPost`, `MediaPost`, `PollPost`), pencarian & follow pengguna, interaksi like/komentar/voting, hingga penerimaan notifikasi secara langsung.

Seluruh file gambar asli tersimpan di folder [`docs/bukti-uji-ui/`](docs/bukti-uji-ui/).

<table>
  <tr>
    <td width="50%" valign="top" align="center">
      <a href="docs/bukti-uji-ui/01_pov1_halaman_login.png"><img src="docs/bukti-uji-ui/01_pov1_halaman_login.png" alt="1. Halaman Login Awal" width="100%" /></a><br />
      <strong>1. Halaman Login Awal</strong><br />
      <sub>Tampilan awal antarmuka web Beragam K3 saat pertama kali dibuka di localhost:8000.</sub>
    </td>
    <td width="50%" valign="top" align="center">
      <a href="docs/bukti-uji-ui/02_pov1_register_akun1.png"><img src="docs/bukti-uji-ui/02_pov1_register_akun1.png" alt="2. [POV Akun 1] Form Register" width="100%" /></a><br />
      <strong>2. [POV Akun 1] Form Register</strong><br />
      <sub>Akun 1 (Lintang Pratama) mengisi form pendaftaran akun baru.</sub>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top" align="center">
      <a href="docs/bukti-uji-ui/03_pov1_buat_textpost.png"><img src="docs/bukti-uji-ui/03_pov1_buat_textpost.png" alt="3. [POV Akun 1] Buat TextPost" width="100%" /></a><br />
      <strong>3. [POV Akun 1] Buat TextPost</strong><br />
      <sub>Akun 1 mempublikasikan postingan teks (OOP Inheritance: TextPost).</sub>
    </td>
    <td width="50%" valign="top" align="center">
      <a href="docs/bukti-uji-ui/04_pov1_buat_mediapost.png"><img src="docs/bukti-uji-ui/04_pov1_buat_mediapost.png" alt="4. [POV Akun 1] Buat MediaPost" width="100%" /></a><br />
      <strong>4. [POV Akun 1] Buat MediaPost</strong><br />
      <sub>Akun 1 mengunggah gambar ke storage public dan tampil langsung di Feed Timeline.</sub>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top" align="center">
      <a href="docs/bukti-uji-ui/05_pov1_buat_pollpost.png"><img src="docs/bukti-uji-ui/05_pov1_buat_pollpost.png" alt="5. [POV Akun 1] Buat PollPost" width="100%" /></a><br />
      <strong>5. [POV Akun 1] Buat PollPost</strong><br />
      <sub>Akun 1 membuat postingan polling dengan 3 opsi pilihan voting.</sub>
    </td>
    <td width="50%" valign="top" align="center">
      <a href="docs/bukti-uji-ui/06_pov2_register_akun2.png"><img src="docs/bukti-uji-ui/06_pov2_register_akun2.png" alt="6. [POV Akun 2] Register Akun 2" width="100%" /></a><br />
      <strong>6. [POV Akun 2] Register Akun 2</strong><br />
      <sub>Logout dari Akun 1, lalu mendaftarkan Akun 2 (Budi Santoso) untuk pengujian lintas akun.</sub>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top" align="center">
      <a href="docs/bukti-uji-ui/07_pov2_cari_dan_follow.png"><img src="docs/bukti-uji-ui/07_pov2_cari_dan_follow.png" alt="7. [POV Akun 2] Cari & Follow Akun 1" width="100%" /></a><br />
      <strong>7. [POV Akun 2] Cari & Follow Akun 1</strong><br />
      <sub>Akun 2 mencari username Akun 1 melalui fitur pencarian dan menekan tombol Follow.</sub>
    </td>
    <td width="50%" valign="top" align="center">
      <a href="docs/bukti-uji-ui/08_pov2_feed_dan_like.png"><img src="docs/bukti-uji-ui/08_pov2_feed_dan_like.png" alt="8. [POV Akun 2] Feed Timeline & Like" width="100%" /></a><br />
      <strong>8. [POV Akun 2] Feed Timeline & Like</strong><br />
      <sub>Postingan Akun 1 muncul di Feed Akun 2; Akun 2 memberikan reaksi Like.</sub>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top" align="center">
      <a href="docs/bukti-uji-ui/09_pov2_komentar_dan_vote.png"><img src="docs/bukti-uji-ui/09_pov2_komentar_dan_vote.png" alt="9. [POV Akun 2] Vote Polling & Komentar" width="100%" /></a><br />
      <strong>9. [POV Akun 2] Vote Polling & Komentar</strong><br />
      <sub>Akun 2 melakukan voting (jumlah suara bertambah menjadi 1 suara) dan mengirim komentar.</sub>
    </td>
    <td width="50%" valign="top" align="center">
      <a href="docs/bukti-uji-ui/10_pov1_login_kembali.png"><img src="docs/bukti-uji-ui/10_pov1_login_kembali.png" alt="10. [POV Akun 1] Login Kembali" width="100%" /></a><br />
      <strong>10. [POV Akun 1] Login Kembali</strong><br />
      <sub>Logout dari Akun 2 lalu masuk kembali menggunakan email dan password Akun 1.</sub>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top" align="center">
      <a href="docs/bukti-uji-ui/11_pov1_notifikasi_masuk.png"><img src="docs/bukti-uji-ui/11_pov1_notifikasi_masuk.png" alt="11. [POV Akun 1] Notifikasi Masuk Lengkap" width="100%" /></a><br />
      <strong>11. [POV Akun 1] Notifikasi Masuk Lengkap</strong><br />
      <sub>Ke-4 notifikasi (Komentar Baru, Vote Polling, Like/Reaksi, Pengikut Baru) tampil otomatis.</sub>
    </td>
    <td width="50%" valign="top" align="center">
      <a href="docs/bukti-uji-ui/12_pov1_tandai_dibaca_dan_hapus.png"><img src="docs/bukti-uji-ui/12_pov1_tandai_dibaca_dan_hapus.png" alt="12. [POV Akun 1] Tandai Dibaca & Hapus Post" width="100%" /></a><br />
      <strong>12. [POV Akun 1] Tandai Dibaca & Hapus Post</strong><br />
      <sub>Menandai seluruh notifikasi telah dibaca (teks redup) serta menguji penghapusan postingan.</sub>
    </td>
  </tr>
</table>

---

## 6. Bukti Pengujian & Audit Seluruh Endpoint API Postman (42/42 PASS)

Seluruh **39 route API (42 skenario uji termasuk kasus keamanan 401, 403, dan 422)** telah diuji secara live dengan hasil **42/42 LULUS (0 error 500)**. Seluruh file gambar bukti pengujian tersimpan di folder [`docs/bukti-uji-postman/`](docs/bukti-uji-postman/).

<table>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/01-auth/01_register_user1.png"><img src="docs/bukti-uji-postman/01-auth/01_register_user1.png" alt="01. Register Akun 1" width="100%" /></a><br />
      <strong>01. Register Akun 1</strong><br />
      <sub>POST /api/v1/auth/register (201 Created)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/01-auth/02_register_user2.png"><img src="docs/bukti-uji-postman/01-auth/02_register_user2.png" alt="02. Register Akun 2" width="100%" /></a><br />
      <strong>02. Register Akun 2</strong><br />
      <sub>POST /api/v1/auth/register (201 Created)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/01-auth/03_login.png"><img src="docs/bukti-uji-postman/01-auth/03_login.png" alt="03. Login Akun 1" width="100%" /></a><br />
      <strong>03. Login Akun 1</strong><br />
      <sub>POST /api/v1/auth/login (200 OK)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/01-auth/04_me.png"><img src="docs/bukti-uji-postman/01-auth/04_me.png" alt="04. Cek User Login (Me)" width="100%" /></a><br />
      <strong>04. Cek User Login (Me)</strong><br />
      <sub>GET /api/v1/auth/me (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/01-auth/41_auth_logout.png"><img src="docs/bukti-uji-postman/01-auth/41_auth_logout.png" alt="05. Logout Akun" width="100%" /></a><br />
      <strong>05. Logout Akun</strong><br />
      <sub>POST /api/v1/auth/logout (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/05_profile_show.png"><img src="docs/bukti-uji-postman/02-user/05_profile_show.png" alt="06. Lihat Profil Sendiri" width="100%" /></a><br />
      <strong>06. Lihat Profil Sendiri</strong><br />
      <sub>GET /api/v1/profile (200 OK)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/06_profile_update.png"><img src="docs/bukti-uji-postman/02-user/06_profile_update.png" alt="07. Update Profil & Avatar" width="100%" /></a><br />
      <strong>07. Update Profil & Avatar</strong><br />
      <sub>POST /api/v1/profile (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/07_user_search.png"><img src="docs/bukti-uji-postman/02-user/07_user_search.png" alt="08. Cari Pengguna" width="100%" /></a><br />
      <strong>08. Cari Pengguna</strong><br />
      <sub>GET /api/v1/users/search (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/08_user_public_profile.png"><img src="docs/bukti-uji-postman/02-user/08_user_public_profile.png" alt="09. Profil Publik User Lain" width="100%" /></a><br />
      <strong>09. Profil Publik User Lain</strong><br />
      <sub>GET /api/v1/users/{username} (200 OK)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/09_user_follow.png"><img src="docs/bukti-uji-postman/02-user/09_user_follow.png" alt="10. Follow User" width="100%" /></a><br />
      <strong>10. Follow User</strong><br />
      <sub>POST /api/v1/users/{username}/follow (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/10_user_followers.png"><img src="docs/bukti-uji-postman/02-user/10_user_followers.png" alt="11. Daftar Followers" width="100%" /></a><br />
      <strong>11. Daftar Followers</strong><br />
      <sub>GET /api/v1/users/{username}/followers (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/11_user_following.png"><img src="docs/bukti-uji-postman/02-user/11_user_following.png" alt="12. Daftar Following" width="100%" /></a><br />
      <strong>12. Daftar Following</strong><br />
      <sub>GET /api/v1/users/{username}/following (200 OK)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/40_user_unfollow.png"><img src="docs/bukti-uji-postman/02-user/40_user_unfollow.png" alt="13. Unfollow User" width="100%" /></a><br />
      <strong>13. Unfollow User</strong><br />
      <sub>DELETE /api/v1/users/{username}/follow (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/42_profile_delete.png"><img src="docs/bukti-uji-postman/02-user/42_profile_delete.png" alt="14. Hapus Akun Sendiri" width="100%" /></a><br />
      <strong>14. Hapus Akun Sendiri</strong><br />
      <sub>DELETE /api/v1/profile (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/12_post_create_text.png"><img src="docs/bukti-uji-postman/03-post/12_post_create_text.png" alt="15. Buat TextPost (OOP)" width="100%" /></a><br />
      <strong>15. Buat TextPost (OOP)</strong><br />
      <sub>POST /api/v1/posts [type=text] (201 Created)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/13_post_create_media.png"><img src="docs/bukti-uji-postman/03-post/13_post_create_media.png" alt="16. Buat MediaPost (OOP)" width="100%" /></a><br />
      <strong>16. Buat MediaPost (OOP)</strong><br />
      <sub>POST /api/v1/posts [type=media] (201 Created)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/14_post_create_poll.png"><img src="docs/bukti-uji-postman/03-post/14_post_create_poll.png" alt="17. Buat PollPost (OOP)" width="100%" /></a><br />
      <strong>17. Buat PollPost (OOP)</strong><br />
      <sub>POST /api/v1/posts [type=poll] (201 Created)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/15_post_feed.png"><img src="docs/bukti-uji-postman/03-post/15_post_feed.png" alt="18. Ambil Feed Timeline" width="100%" /></a><br />
      <strong>18. Ambil Feed Timeline</strong><br />
      <sub>GET /api/v1/feed (200 OK)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/16_post_show.png"><img src="docs/bukti-uji-postman/03-post/16_post_show.png" alt="19. Detail Postingan" width="100%" /></a><br />
      <strong>19. Detail Postingan</strong><br />
      <sub>GET /api/v1/posts/{post} (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/17_post_update.png"><img src="docs/bukti-uji-postman/03-post/17_post_update.png" alt="20. Update Caption Post" width="100%" /></a><br />
      <strong>20. Update Caption Post</strong><br />
      <sub>PATCH /api/v1/posts/{post} (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/18_post_vote_poll.png"><img src="docs/bukti-uji-postman/03-post/18_post_vote_poll.png" alt="21. Vote Polling" width="100%" /></a><br />
      <strong>21. Vote Polling</strong><br />
      <sub>POST /api/v1/posts/{post}/vote (200 OK)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/39_post_delete.png"><img src="docs/bukti-uji-postman/03-post/39_post_delete.png" alt="22. Hapus Postingan" width="100%" /></a><br />
      <strong>22. Hapus Postingan</strong><br />
      <sub>DELETE /api/v1/posts/{post} (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/04-comment/19_comment_create.png"><img src="docs/bukti-uji-postman/04-comment/19_comment_create.png" alt="23. Tambah Komentar" width="100%" /></a><br />
      <strong>23. Tambah Komentar</strong><br />
      <sub>POST /api/v1/posts/{post}/comments (201 Created)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/04-comment/20_comment_reply.png"><img src="docs/bukti-uji-postman/04-comment/20_comment_reply.png" alt="24. Balas Komentar (Reply)" width="100%" /></a><br />
      <strong>24. Balas Komentar (Reply)</strong><br />
      <sub>POST /api/v1/posts/{post}/comments (201 Created)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/04-comment/21_comment_list.png"><img src="docs/bukti-uji-postman/04-comment/21_comment_list.png" alt="25. Daftar Komentar Post" width="100%" /></a><br />
      <strong>25. Daftar Komentar Post</strong><br />
      <sub>GET /api/v1/posts/{post}/comments (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/04-comment/22_comment_update.png"><img src="docs/bukti-uji-postman/04-comment/22_comment_update.png" alt="26. Edit Komentar" width="100%" /></a><br />
      <strong>26. Edit Komentar</strong><br />
      <sub>PATCH /api/v1/comments/{comment} (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/04-comment/38_comment_delete.png"><img src="docs/bukti-uji-postman/04-comment/38_comment_delete.png" alt="27. Hapus Komentar" width="100%" /></a><br />
      <strong>27. Hapus Komentar</strong><br />
      <sub>DELETE /api/v1/comments/{comment} (200 OK)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/23_reaction_post_store.png"><img src="docs/bukti-uji-postman/05-reaction/23_reaction_post_store.png" alt="28. Reaksi Like pada Post" width="100%" /></a><br />
      <strong>28. Reaksi Like pada Post</strong><br />
      <sub>POST /api/v1/posts/{post}/reactions (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/24_reaction_post_list.png"><img src="docs/bukti-uji-postman/05-reaction/24_reaction_post_list.png" alt="29. Daftar Reaksi Post" width="100%" /></a><br />
      <strong>29. Daftar Reaksi Post</strong><br />
      <sub>GET /api/v1/posts/{post}/reactions (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/25_reaction_post_delete.png"><img src="docs/bukti-uji-postman/05-reaction/25_reaction_post_delete.png" alt="30. Hapus Reaksi Post" width="100%" /></a><br />
      <strong>30. Hapus Reaksi Post</strong><br />
      <sub>DELETE /api/v1/posts/{post}/reactions (200 OK)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/26_reaction_comment_store.png"><img src="docs/bukti-uji-postman/05-reaction/26_reaction_comment_store.png" alt="31. Reaksi Love Komentar" width="100%" /></a><br />
      <strong>31. Reaksi Love Komentar</strong><br />
      <sub>POST /api/v1/comments/{comment}/reactions (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/27_reaction_comment_list.png"><img src="docs/bukti-uji-postman/05-reaction/27_reaction_comment_list.png" alt="32. Daftar Reaksi Komentar" width="100%" /></a><br />
      <strong>32. Daftar Reaksi Komentar</strong><br />
      <sub>GET /api/v1/comments/{comment}/reactions (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/28_reaction_comment_delete.png"><img src="docs/bukti-uji-postman/05-reaction/28_reaction_comment_delete.png" alt="33. Hapus Reaksi Komentar" width="100%" /></a><br />
      <strong>33. Hapus Reaksi Komentar</strong><br />
      <sub>DELETE /api/v1/comments/{comment}/reactions (200 OK)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/06-notification/29_notification_list.png"><img src="docs/bukti-uji-postman/06-notification/29_notification_list.png" alt="34. Daftar Notifikasi" width="100%" /></a><br />
      <strong>34. Daftar Notifikasi</strong><br />
      <sub>GET /api/v1/notifications (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/06-notification/30_notification_unread_count.png"><img src="docs/bukti-uji-postman/06-notification/30_notification_unread_count.png" alt="35. Jumlah Belum Dibaca" width="100%" /></a><br />
      <strong>35. Jumlah Belum Dibaca</strong><br />
      <sub>GET /api/v1/notifications/unread-count (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/06-notification/31_notification_mark_read.png"><img src="docs/bukti-uji-postman/06-notification/31_notification_mark_read.png" alt="36. Tandai 1 Dibaca" width="100%" /></a><br />
      <strong>36. Tandai 1 Dibaca</strong><br />
      <sub>PATCH /api/v1/notifications/{id}/read (200 OK)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/06-notification/32_notification_mark_all_read.png"><img src="docs/bukti-uji-postman/06-notification/32_notification_mark_all_read.png" alt="37. Tandai Semua Dibaca" width="100%" /></a><br />
      <strong>37. Tandai Semua Dibaca</strong><br />
      <sub>PATCH /api/v1/notifications/read-all (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/06-notification/33_notification_delete.png"><img src="docs/bukti-uji-postman/06-notification/33_notification_delete.png" alt="38. Hapus Notifikasi" width="100%" /></a><br />
      <strong>38. Hapus Notifikasi</strong><br />
      <sub>DELETE /api/v1/notifications/{id} (200 OK)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/07-security-negative/34_security_401_unauthenticated.png"><img src="docs/bukti-uji-postman/07-security-negative/34_security_401_unauthenticated.png" alt="39. Uji 401 Tanpa Token" width="100%" /></a><br />
      <strong>39. Uji 401 Tanpa Token</strong><br />
      <sub>GET /api/v1/auth/me (401 Unauthorized)</sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/07-security-negative/35_security_403_forbidden.png"><img src="docs/bukti-uji-postman/07-security-negative/35_security_403_forbidden.png" alt="40. Uji 403 Edit Post Lain" width="100%" /></a><br />
      <strong>40. Uji 403 Edit Post Lain</strong><br />
      <sub>PATCH /api/v1/posts/{post} (403 Forbidden)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/07-security-negative/36_security_422_self_follow.png"><img src="docs/bukti-uji-postman/07-security-negative/36_security_422_self_follow.png" alt="41. Uji 422 Follow Diri Sendiri" width="100%" /></a><br />
      <strong>41. Uji 422 Follow Diri Sendiri</strong><br />
      <sub>POST /api/v1/users/{self}/follow (422 BusinessRule)</sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/07-security-negative/37_security_422_duplicate_vote.png"><img src="docs/bukti-uji-postman/07-security-negative/37_security_422_duplicate_vote.png" alt="42. Uji 422 Vote Ganda" width="100%" /></a><br />
      <strong>42. Uji 422 Vote Ganda</strong><br />
      <sub>POST /api/v1/posts/{post}/vote (422 BusinessRule)</sub>
    </td>
  </tr>
</table>
