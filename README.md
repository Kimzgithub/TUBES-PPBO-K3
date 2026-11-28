# Social Media Backend RESTful API — Beragam (Kelompok 3)

Proyek Tugas Besar **Pemrograman Berorientasi Objek (PBO) & Praktikum** — Program Studi S1 Sistem Informasi, Fakultas Matematika dan Ilmu Pengetahuan Alam, Universitas Tanjungpura.

---

## 1. Spesifikasi Lingkungan & Tech Stack

| Komponen | Versi | Keterangan |
|---|---|---|
| **Framework** | Laravel 13 (`v13.43.0`) & Sanctum (`v4.5.0`) | Backend RESTful API murni (tanpa tampilan frontend) dengan autentikasi Bearer Token |
| **Bahasa Pemrograman** | PHP `8.5.12` (min. `8.3.36` / `8.4.27`) | Versi terbaru yang telah tertambal (*patched*) |
| **Database** | MySQL 8.0+ (`tubes_ppbo_k3`) | Penyimpanan relasional 10 tabel sesuai ERD |
| **Keamanan & Validasi** | Laravel Sanctum + Rate Limiter + Form Request | `throttle:auth` (5x/menit), `throttle:api` (60x/menit), Policy otorisasi, `composer audit` 0 CVE |
| **Pengujian & Dokumentasi** | Postman (46/46 Skenario Live PASS) & PHPUnit | Dokumentasi publik: [Fern API Docs](https://maulllllllllll-s-team.docs.buildwithfern.com/) |

---

## 2. Penerapan Prinsip Pemrograman Berorientasi Objek (OOP)

1. **Inheritance & Abstraction (`app/Domain/Posts/`):** Kelas abstrak `AbstractPost` diturunkan ke `TextPost`, `MediaPost`, dan `PollPost` dengan pemilihan dinamis melalui `PostTypeFactory`.
2. **Polymorphism & Interface (`app/Domain/Notifications/`):** `NotificationChannelInterface` diimplementasikan oleh `InAppChannel` (database MySQL) dan `EmailChannel` (`NotificationMail`) dengan pemanggilan seragam `$channel->send($recipient, $msg)` di `NotificationService`.
3. **Encapsulation (`app/Domain/Notifications/NotificationMessage.php`):** Seluruh atribut pesan notifikasi menggunakan `private readonly` dengan akses baca terkontrol melalui getter (`getActor()`, `getType()`, `getTitle()`, `getBody()`, `getData()`).
4. **Reusable Trait (`app/Traits/`):** `ApiResponse` (format respons JSON seragam), `HandlesFileUpload` (unggah/hapus file storage), dan `HasReactions` (relasi polimorfik + cascade delete otomatis).
5. **Repository Pattern & Dependency Injection (`app/Providers/RepositoryServiceProvider.php`):** 5 `RepositoryInterface` diikat ke kelas `Repository` masing-masing dan diinjeksikan ke lapisan Service.

---

## 3. Cara Instalasi & Menjalankan di Localhost

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
```

Uji seluruh endpoint menggunakan **Postman** pada `http://127.0.0.1:8000/api/v1` (atau lihat dokumentasi publik di https://maulllllllllll-s-team.docs.buildwithfern.com/).

---

## 4. Konfigurasi Produksi Aman & Verifikasi Teknis

```ini
APP_ENV=production
APP_DEBUG=false
```

- `php artisan --version` → `Laravel Framework 13.43.0`
- `composer audit` → `No security vulnerability advisories found.`
- `php artisan test` → seluruh pengujian otomatis (`NotificationTest` dkk.) lulus (`PASS`)
- File `.env` terdaftar di `.gitignore` dan dipastikan tidak di-track oleh Git (`git ls-files | grep '^\.env$'` kosong).

---

## 5. Bukti Pengujian Live Endpoint RESTful API — Postman (46/46 PASS)

Seluruh **37 route resmi `/api/v1`** beserta skenario **Authentication (Bab 4.2)**, **CRUD & Toggle Reaksi (Bab 4.3)**, **Validasi Form Request & Kasus Negatif (Bab 4.4)** telah diuji secara *live* terhadap server lokal Laravel 13 (`http://127.0.0.1:8000/api/v1`) dengan hasil **46/46 LULUS (0 error 500)**. Seluruh berkas bukti tersimpan di [`docs/bukti-uji-postman/`](docs/bukti-uji-postman/). Klik gambar untuk memperbesar.

### 5.1 Modul Authentication (`01-auth/`) — 5 Skenario

<table>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/01-auth/01_register_user1.png"><img src="docs/bukti-uji-postman/01-auth/01_register_user1.png" alt="01. Register Akun 1" width="100%" /></a><br />
      <strong>01. Register Akun 1</strong><br />
      <sub><code>POST /api/v1/auth/register</code> — <strong>201 Created</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/01-auth/02_register_user2.png"><img src="docs/bukti-uji-postman/01-auth/02_register_user2.png" alt="02. Register Akun 2" width="100%" /></a><br />
      <strong>02. Register Akun 2</strong><br />
      <sub><code>POST /api/v1/auth/register</code> — <strong>201 Created</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/01-auth/03_login.png"><img src="docs/bukti-uji-postman/01-auth/03_login.png" alt="03. Login Akun 1" width="100%" /></a><br />
      <strong>03. Login Akun 1</strong><br />
      <sub><code>POST /api/v1/auth/login</code> — <strong>200 OK</strong></sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/01-auth/04_me.png"><img src="docs/bukti-uji-postman/01-auth/04_me.png" alt="04. Get Current User (Me)" width="100%" /></a><br />
      <strong>04. Get Current User (Me)</strong><br />
      <sub><code>GET /api/v1/auth/me</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/01-auth/41_auth_logout.png"><img src="docs/bukti-uji-postman/01-auth/41_auth_logout.png" alt="05. Logout & Revoke Token" width="100%" /></a><br />
      <strong>05. Logout &amp; Revoke Token</strong><br />
      <sub><code>POST /api/v1/auth/logout</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center"></td>
  </tr>
</table>

### 5.2 Modul User & Follow (`02-user/`) — 9 Skenario

<table>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/05_profile_show.png"><img src="docs/bukti-uji-postman/02-user/05_profile_show.png" alt="06. Get My Profile" width="100%" /></a><br />
      <strong>06. Get My Profile</strong><br />
      <sub><code>GET /api/v1/profile</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/06_profile_update.png"><img src="docs/bukti-uji-postman/02-user/06_profile_update.png" alt="07. Update Profile & Upload Avatar" width="100%" /></a><br />
      <strong>07. Update Profile &amp; Upload Avatar</strong><br />
      <sub><code>POST /api/v1/profile</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/07_user_search.png"><img src="docs/bukti-uji-postman/02-user/07_user_search.png" alt="08. Search Users" width="100%" /></a><br />
      <strong>08. Search Users</strong><br />
      <sub><code>GET /api/v1/users/search?q=lintang</code> — <strong>200 OK</strong></sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/08_user_public_profile.png"><img src="docs/bukti-uji-postman/02-user/08_user_public_profile.png" alt="09. Show User by Username" width="100%" /></a><br />
      <strong>09. Show User by Username</strong><br />
      <sub><code>GET /api/v1/users/{username}</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/09_user_follow.png"><img src="docs/bukti-uji-postman/02-user/09_user_follow.png" alt="10. Follow User" width="100%" /></a><br />
      <strong>10. Follow User</strong><br />
      <sub><code>POST /api/v1/users/{username}/follow</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/10_user_followers.png"><img src="docs/bukti-uji-postman/02-user/10_user_followers.png" alt="11. List Followers" width="100%" /></a><br />
      <strong>11. List Followers</strong><br />
      <sub><code>GET /api/v1/users/{username}/followers</code> — <strong>200 OK</strong></sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/11_user_following.png"><img src="docs/bukti-uji-postman/02-user/11_user_following.png" alt="12. List Following" width="100%" /></a><br />
      <strong>12. List Following</strong><br />
      <sub><code>GET /api/v1/users/{username}/following</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/40_user_unfollow.png"><img src="docs/bukti-uji-postman/02-user/40_user_unfollow.png" alt="13. Unfollow User" width="100%" /></a><br />
      <strong>13. Unfollow User</strong><br />
      <sub><code>DELETE /api/v1/users/{username}/follow</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/02-user/42_profile_delete.png"><img src="docs/bukti-uji-postman/02-user/42_profile_delete.png" alt="14. Delete Account Permanen" width="100%" /></a><br />
      <strong>14. Delete Account Permanen</strong><br />
      <sub><code>DELETE /api/v1/profile</code> — <strong>200 OK</strong></sub>
    </td>
  </tr>
</table>

### 5.3 Modul Post & Poll — OOP Inheritance (`03-post/`) — 8 Skenario

<table>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/12_post_create_text.png"><img src="docs/bukti-uji-postman/03-post/12_post_create_text.png" alt="15. Create TextPost" width="100%" /></a><br />
      <strong>15. Create TextPost</strong><br />
      <sub><code>POST /api/v1/posts</code> (<code>type: text</code>) — <strong>201 Created</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/13_post_create_media.png"><img src="docs/bukti-uji-postman/03-post/13_post_create_media.png" alt="16. Create MediaPost (Upload)" width="100%" /></a><br />
      <strong>16. Create MediaPost (Upload)</strong><br />
      <sub><code>POST /api/v1/posts</code> (<code>type: media</code>) — <strong>201 Created</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/14_post_create_poll.png"><img src="docs/bukti-uji-postman/03-post/14_post_create_poll.png" alt="17. Create PollPost" width="100%" /></a><br />
      <strong>17. Create PollPost</strong><br />
      <sub><code>POST /api/v1/posts</code> (<code>type: poll</code>) — <strong>201 Created</strong></sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/15_post_feed.png"><img src="docs/bukti-uji-postman/03-post/15_post_feed.png" alt="18. Get Feed Timeline" width="100%" /></a><br />
      <strong>18. Get Feed Timeline</strong><br />
      <sub><code>GET /api/v1/feed</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/16_post_show.png"><img src="docs/bukti-uji-postman/03-post/16_post_show.png" alt="19. Show Post Detail" width="100%" /></a><br />
      <strong>19. Show Post Detail</strong><br />
      <sub><code>GET /api/v1/posts/{post}</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/17_post_update.png"><img src="docs/bukti-uji-postman/03-post/17_post_update.png" alt="20. Update Post Caption" width="100%" /></a><br />
      <strong>20. Update Post Caption</strong><br />
      <sub><code>PATCH /api/v1/posts/{post}</code> — <strong>200 OK</strong></sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/18_post_vote_poll.png"><img src="docs/bukti-uji-postman/03-post/18_post_vote_poll.png" alt="21. Vote on PollPost" width="100%" /></a><br />
      <strong>21. Vote on PollPost</strong><br />
      <sub><code>POST /api/v1/posts/{post}/vote</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/03-post/39_post_delete.png"><img src="docs/bukti-uji-postman/03-post/39_post_delete.png" alt="22. Delete Post (+ Cascade)" width="100%" /></a><br />
      <strong>22. Delete Post (+ Cascade)</strong><br />
      <sub><code>DELETE /api/v1/posts/{post}</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center"></td>
  </tr>
</table>

### 5.4 Modul Comment — Nested Reply 1 Level (`04-comment/`) — 5 Skenario

<table>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/04-comment/19_comment_create.png"><img src="docs/bukti-uji-postman/04-comment/19_comment_create.png" alt="23. Create Comment" width="100%" /></a><br />
      <strong>23. Create Comment</strong><br />
      <sub><code>POST /api/v1/posts/{post}/comments</code> — <strong>201 Created</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/04-comment/20_comment_reply.png"><img src="docs/bukti-uji-postman/04-comment/20_comment_reply.png" alt="24. Reply Comment (1 Level)" width="100%" /></a><br />
      <strong>24. Reply Comment (1 Level)</strong><br />
      <sub><code>POST /api/v1/posts/{post}/comments</code> (<code>parent_id</code>) — <strong>201 Created</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/04-comment/21_comment_list.png"><img src="docs/bukti-uji-postman/04-comment/21_comment_list.png" alt="25. List Comments & Replies" width="100%" /></a><br />
      <strong>25. List Comments &amp; Replies</strong><br />
      <sub><code>GET /api/v1/posts/{post}/comments</code> — <strong>200 OK</strong></sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/04-comment/22_comment_update.png"><img src="docs/bukti-uji-postman/04-comment/22_comment_update.png" alt="26. Update Comment" width="100%" /></a><br />
      <strong>26. Update Comment</strong><br />
      <sub><code>PATCH /api/v1/comments/{comment}</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/04-comment/38_comment_delete.png"><img src="docs/bukti-uji-postman/04-comment/38_comment_delete.png" alt="27. Delete Comment" width="100%" /></a><br />
      <strong>27. Delete Comment</strong><br />
      <sub><code>DELETE /api/v1/comments/{comment}</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center"></td>
  </tr>
</table>

### 5.5 Modul Reaction — Polymorphic & Toggle (`05-reaction/`) — 8 Skenario

<table>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/23_reaction_post_store.png"><img src="docs/bukti-uji-postman/05-reaction/23_reaction_post_store.png" alt="28. Toggle Post Reaction (Added)" width="100%" /></a><br />
      <strong>28. Toggle Post Reaction (Added)</strong><br />
      <sub><code>POST /api/v1/posts/{post}/reactions</code> — <strong>201 Created</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/23b_reaction_post_change.png"><img src="docs/bukti-uji-postman/05-reaction/23b_reaction_post_change.png" alt="29. Toggle Post Reaction (Changed)" width="100%" /></a><br />
      <strong>29. Toggle Post Reaction (Changed)</strong><br />
      <sub><code>POST /api/v1/posts/{post}/reactions</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/23c_reaction_post_toggle_remove.png"><img src="docs/bukti-uji-postman/05-reaction/23c_reaction_post_toggle_remove.png" alt="30. Toggle Post Reaction (Removed)" width="100%" /></a><br />
      <strong>30. Toggle Post Reaction (Removed)</strong><br />
      <sub><code>POST /api/v1/posts/{post}/reactions</code> — <strong>200 OK</strong></sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/24_reaction_post_list.png"><img src="docs/bukti-uji-postman/05-reaction/24_reaction_post_list.png" alt="31. List Post Reactions" width="100%" /></a><br />
      <strong>31. List Post Reactions</strong><br />
      <sub><code>GET /api/v1/posts/{post}/reactions</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/25_reaction_post_delete.png"><img src="docs/bukti-uji-postman/05-reaction/25_reaction_post_delete.png" alt="32. Delete Post Reaction" width="100%" /></a><br />
      <strong>32. Delete Post Reaction</strong><br />
      <sub><code>DELETE /api/v1/posts/{post}/reactions</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/26_reaction_comment_store.png"><img src="docs/bukti-uji-postman/05-reaction/26_reaction_comment_store.png" alt="33. Toggle Comment Reaction (Added)" width="100%" /></a><br />
      <strong>33. Toggle Comment Reaction (Added)</strong><br />
      <sub><code>POST /api/v1/comments/{comment}/reactions</code> — <strong>201 Created</strong></sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/27_reaction_comment_list.png"><img src="docs/bukti-uji-postman/05-reaction/27_reaction_comment_list.png" alt="34. List Comment Reactions" width="100%" /></a><br />
      <strong>34. List Comment Reactions</strong><br />
      <sub><code>GET /api/v1/comments/{comment}/reactions</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/05-reaction/28_reaction_comment_delete.png"><img src="docs/bukti-uji-postman/05-reaction/28_reaction_comment_delete.png" alt="35. Delete Comment Reaction" width="100%" /></a><br />
      <strong>35. Delete Comment Reaction</strong><br />
      <sub><code>DELETE /api/v1/comments/{comment}/reactions</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center"></td>
  </tr>
</table>

### 5.6 Modul Notification — Polymorphism Channel (`06-notification/`) — 3 Skenario Resmi

<table>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/06-notification/29_notification_list.png"><img src="docs/bukti-uji-postman/06-notification/29_notification_list.png" alt="36. List Notifications" width="100%" /></a><br />
      <strong>36. List Notifications</strong><br />
      <sub><code>GET /api/v1/notifications</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/06-notification/31_notification_mark_read.png"><img src="docs/bukti-uji-postman/06-notification/31_notification_mark_read.png" alt="37. Mark Notification as Read" width="100%" /></a><br />
      <strong>37. Mark Notification as Read</strong><br />
      <sub><code>PATCH /api/v1/notifications/{notification}/read</code> — <strong>200 OK</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/06-notification/32_notification_mark_all_read.png"><img src="docs/bukti-uji-postman/06-notification/32_notification_mark_all_read.png" alt="38. Mark All Notifications Read" width="100%" /></a><br />
      <strong>38. Mark All Notifications Read</strong><br />
      <sub><code>PATCH /api/v1/notifications/read-all</code> — <strong>200 OK</strong></sub>
    </td>
  </tr>
</table>

### 5.7 Pengujian Keamanan, Validasi Form Request & Kasus Negatif (`07-security-negative/`) — 8 Skenario

<table>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/07-security-negative/33_security_login_invalid.png"><img src="docs/bukti-uji-postman/07-security-negative/33_security_login_invalid.png" alt="39. Login Kredensial Salah (401)" width="100%" /></a><br />
      <strong>39. Login Kredensial Salah</strong><br />
      <sub><code>POST /api/v1/auth/login</code> — <strong>401 Unauthorized</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/07-security-negative/34_security_401_unauthenticated.png"><img src="docs/bukti-uji-postman/07-security-negative/34_security_401_unauthenticated.png" alt="40. Akses Tanpa Token (401)" width="100%" /></a><br />
      <strong>40. Akses Tanpa Token</strong><br />
      <sub><code>GET /api/v1/auth/me</code> — <strong>401 Unauthorized</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/07-security-negative/35_security_403_forbidden.png"><img src="docs/bukti-uji-postman/07-security-negative/35_security_403_forbidden.png" alt="41. Edit Post Milik Orang Lain (403)" width="100%" /></a><br />
      <strong>41. Edit Post Milik Orang Lain</strong><br />
      <sub><code>PATCH /api/v1/posts/{post}</code> — <strong>403 Forbidden</strong></sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/07-security-negative/36_security_422_self_follow.png"><img src="docs/bukti-uji-postman/07-security-negative/36_security_422_self_follow.png" alt="42. Follow Diri Sendiri (422)" width="100%" /></a><br />
      <strong>42. Follow Diri Sendiri</strong><br />
      <sub><code>POST /api/v1/users/{self}/follow</code> — <strong>422 Unprocessable Entity</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/07-security-negative/37_security_422_duplicate_vote.png"><img src="docs/bukti-uji-postman/07-security-negative/37_security_422_duplicate_vote.png" alt="43. Vote Ganda Polling (422)" width="100%" /></a><br />
      <strong>43. Vote Ganda Polling</strong><br />
      <sub><code>POST /api/v1/posts/{post}/vote</code> — <strong>422 Unprocessable Entity</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/07-security-negative/38_validation_422_register_invalid.png"><img src="docs/bukti-uji-postman/07-security-negative/38_validation_422_register_invalid.png" alt="44. Registrasi Input Tidak Valid (422)" width="100%" /></a><br />
      <strong>44. Registrasi Input Tidak Valid</strong><br />
      <sub><code>POST /api/v1/auth/register</code> — <strong>422 Unprocessable Entity</strong></sub>
    </td>
  </tr>
  <tr>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/07-security-negative/39_validation_422_reaction_invalid.png"><img src="docs/bukti-uji-postman/07-security-negative/39_validation_422_reaction_invalid.png" alt="45. Tipe Reaksi Tidak Valid (422)" width="100%" /></a><br />
      <strong>45. Tipe Reaksi Tidak Valid</strong><br />
      <sub><code>POST /api/v1/posts/{post}/reactions</code> — <strong>422 Unprocessable Entity</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center">
      <a href="docs/bukti-uji-postman/07-security-negative/40_validation_404_not_found.png"><img src="docs/bukti-uji-postman/07-security-negative/40_validation_404_not_found.png" alt="46. Post ID Tidak Ditemukan (404)" width="100%" /></a><br />
      <strong>46. Post ID Tidak Ditemukan</strong><br />
      <sub><code>POST /api/v1/posts/999999/reactions</code> — <strong>404 Not Found</strong></sub>
    </td>
    <td width="33.33%" valign="top" align="center"></td>
  </tr>
</table>

---

## 6. Pembagian Tugas Anggota Kelompok 3

| No | Nama Anggota | NIM | Branch / Peran Utama |
|---|---|---|---|
| 1 | Maulana Ardhi | `H1101251075` | `feature/auth` (Sanctum, Rate Limiter, `ApiResponse`, `README`) |
| 2 | Khalindra Maulita Syafitri | `H1101251070` | `feature/user` (Profil, Avatar, Follow/Unfollow, `HandlesFileUpload`) |
| 3 | Muhamad Sholichin Tafsir Srilintang | `H1101251016` | `develop` & `feature/post` (Fondasi API, `AbstractPost` Inheritance, Feed) |
| 4 | Lia Rarasari | `H1101251025` | `feature/comment` (CRUD Komentar, Nested Reply 1 Level, `CommentPolicy`) |
| 5 | LUQMANURHAKIM | `H1101251067` | `feature/reaction` (Polymorphic Reaction, `HasReactions`, Integrasi Main) |
| 6 | Gendis Setyawan Putri | `H1101251011` | `feature/notification` (Polymorphism `InAppChannel` & `EmailChannel`) |
