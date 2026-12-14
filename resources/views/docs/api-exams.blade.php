<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>API Import Exam - Bankir Academy</title>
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
    <h1>API Import Exam</h1>
    <p>API ini memvalidasi file menggunakan template import Exam admin. Data tidak disimpan sampai endpoint confirm dipanggil.</p>

    <h2>Autentikasi</h2>
    <p>Buat API key scope Exam dari <code>/docs/api/exams-key</code>, lalu kirim melalui header <code>X-Scraper-Api-Key</code>. Key hanya ditampilkan satu kali dan tidak dapat diganti dengan key artikel atau kelas.</p>

    <h2>1. Buat preview</h2>
    <p><code>POST /api/v1/exams/import/preview</code> memakai <code>multipart/form-data</code> dengan field file <code>file</code>. Format XLSX, XLS, atau CSV; maksimal 10 MB.</p>
    <pre><code>curl -X POST "https://bankiracademy.co.id/api/v1/exams/import/preview" \
  -H "X-Scraper-Api-Key: ***" \
  -F "file=@template_import_exam.xlsx"</code></pre>
    <p>Respons preview berisi <code>preview_token</code>, masa berlaku 15 menit, jumlah exam/soal, dan isi data yang tervalidasi. Respons ini belum menyimpan data.</p>
    <pre><code>{
  "success": true,
  "data": {
    "preview_token": "uuid",
    "expires_in_minutes": 15,
    "exam_count": 1,
    "question_count": 2,
    "exams": []
  }
}</code></pre>

    <h2>2. Konfirmasi import</h2>
    <p>Setelah pengguna melihat dan menyetujui preview, kirim token yang sama ke <code>POST /api/v1/exams/import/confirm</code> dengan API key yang sama.</p>
    <pre><code>curl -X POST "https://bankiracademy.co.id/api/v1/exams/import/confirm" \
  -H "X-Scraper-Api-Key: ***" \
  -H "Content-Type: application/json" \
  -d '{"preview_token":"uuid"}'</code></pre>

    <h2>Aturan file</h2>
    <ul>
        <li>Header file mengikuti template admin: <code>exam_code</code>, <code>title</code>, <code>class_id</code>, <code>description</code>, <code>status</code>, <code>question</code>, opsi A–E, dan <code>answer</code>.</li>
        <li><code>class_id</code> boleh kosong. Jika diisi, ID harus cocok dengan kelas yang tersedia.</li>
        <li>Jika ada kesalahan pada baris mana pun, seluruh file ditolak; tidak ada data yang diimpor.</li>
        <li>Preview hanya dapat dikonfirmasi dengan API key yang membuatnya, berlaku 15 menit, dan hanya dapat dipakai sekali.</li>
    </ul>

    <p class="note">Jangan mengirim API key di URL, log, atau chat. Untuk lingkungan lokal, endpoint Laravel harus dapat dijangkau Hermes melalui HTTPS (misalnya lewat tunnel); tidak perlu mengalihkan webhook Telegram Hermes ke Laravel.</p>
</body>
</html>
