<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>API Pembuatan Kelas - Bankir Academy</title>
    <style>
        body { font: 16px/1.6 system-ui, sans-serif; margin: 0 auto; max-width: 900px; padding: 32px 20px; color: #172033; }
        h1, h2 { line-height: 1.25; }
        code, pre { background: #f1f5f9; border-radius: 6px; }
        code { padding: 2px 5px; }
        pre { overflow: auto; padding: 16px; }
        .note { background: #eff6ff; border-left: 4px solid #2563eb; padding: 12px 16px; }
    </style>
</head>
<body>
    <h1>API Pembuatan Kelas</h1>
    <p>Endpoint ini membuat kelas baru sebagai draft. Admin perlu memeriksa lalu mengaktifkannya dari panel admin.</p>

    <h2>Autentikasi</h2>
    <p>Buat API key dengan scope kelas dari <code>/docs/api/classes-key</code>, lalu kirim melalui header <code>X-Scraper-Api-Key</code>. Key hanya ditampilkan satu kali.</p>

    <h2>Daftar instruktur aktif</h2>
    <p><code>GET /api/v1/classes/instructors</code> memakai autentikasi yang sama dan mengembalikan ID, nama, serta jabatan instruktur aktif. Gunakan nama untuk memilih instruktur di UI; kirim ID hasil pencocokan secara internal saat membuat kelas.</p>
    <pre><code>{
  "success": true,
  "data": [
    { "id": 12, "name": "Siti Rahma", "title": "Instruktur Perbankan" }
  ]
}</code></pre>

    <h2>Request</h2>
    <p><code>POST /api/v1/classes</code> menggunakan <code>multipart/form-data</code>. Gambar desktop wajib; gambar mobile opsional dan akan memakai gambar desktop jika tidak dikirim. Maksimum setiap gambar 1 MB; format JPG, PNG atau WebP.</p>

    <pre><code>curl -X POST "https://bankiracademy.co.id/api/v1/classes" \
  -H "X-Scraper-Api-Key: &lt;API_KEY&gt;" \
  -F "title=Dasar Analisis Kredit" \
  -F "category=Perbankan" \
  -F "content=Deskripsi lengkap kelas" \
  -F "instructor_ids[]=12" \
  -F "image=@cover.jpg" \
  -F "image_mobile=@cover-mobile.jpg" \
  -F "price=250000" \
  -F "date_start=2027-01-01" \
  -F "date_end=2027-01-20" \
  -F "class_date=2027-01-25" \
  -F "class_types[]=BANK" \
  -F "audiences[]=CALON_BANKIR"</code></pre>

    <h2>Field</h2>
    <ul>
        <li>Wajib: <code>title</code>, <code>category</code>, <code>content</code>, <code>instructor_ids[]</code> (ID instruktur aktif), <code>image</code>, dan <code>price</code>.</li>
        <li>Opsional: <code>image_mobile</code>, <code>tags[]</code>, <code>sub_categories[]</code>, <code>participant_limit</code> (default 13), <code>date_start</code>, <code>date_end</code>, <code>class_date</code>, <code>class_types[]</code> (default BANK), <code>audiences[]</code> (default CALON_BANKIR), <code>level</code> (1 pemula, 2 menengah, 3 lanjutan), <code>mode</code> (0 online, 1 offline), <code>start_time</code> (HH:mm), <code>location</code>, <code>points</code>, dan <code>is_iht</code>.</li>
        <li>Nilai <code>price=0</code> akan membuat kelas gratis.</li>
    </ul>

    <h2>Respons berhasil</h2>
    <pre><code>{
  "success": true,
  "message": "Kelas berhasil dibuat sebagai draft. Aktifkan kelas melalui admin setelah diperiksa.",
  "data": {
    "id": 123,
    "title": "Dasar Analisis Kredit",
    "slug": "dasar-analisis-kredit",
    "status": "draft",
    "url": "https://bankiracademy.co.id/kelas/dasar-analisis-kredit"
  }
}</code></pre>

    <p class="note">Jangan mengirim API key di URL, log, atau percakapan publik. Request dibatasi hingga 30 kali per menit per IP.</p>
</body>
</html>
