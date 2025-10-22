<?php
// Baca isi file pesan.txt
$file = "pesan.txt";
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Pesan Masuk</title>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #FFD700, #DAA520, #B8860B);
      min-height: 100vh;
      margin: 0;
      padding: 40px;
      color: #333;
    }
    h2 {
      text-align: center;
      color: #B8860B;
      background: #fff8dc;
      padding: 10px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      width: fit-content;
      margin: 0 auto 20px;
    }
    .pesan-box {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
      padding: 20px;
      margin-bottom: 20px;
      white-space: pre-wrap; /* agar format baris di file tetap rapi */
    }
    .no-data {
      text-align: center;
      color: white;
      background: rgba(0,0,0,0.4);
      padding: 20px;
      border-radius: 10px;
      font-size: 18px;
    }
    a {
      display: inline-block;
      margin-top: 10px;
      text-decoration: none;
      color: #B8860B;
      font-weight: bold;
      background: #fff;
      padding: 8px 15px;
      border-radius: 6px;
      transition: 0.3s;
    }
    a:hover {
      background: #FFD700;
      color: black;
    }
  </style>
</head>
<body>
  <h2>📬 Pesan Masuk</h2>

  <?php
  if (file_exists($file) && filesize($file) > 0) {
      // Tampilkan isi file
      $pesan = file_get_contents($file);
      // Pisahkan berdasarkan garis "=============================="
      $daftar = explode("==============================", $pesan);
      foreach (array_reverse($daftar) as $item) { // urutan terbaru di atas
          $trimmed = trim($item);
          if ($trimmed !== "") {
              echo "<div class='pesan-box'>==============================\n$trimmed</div>";
          }
      }
  } else {
      echo "<div class='no-data'>Belum ada pesan yang dikirim.</div>";
  }
  ?>

  <div style="text-align:center;">
    <a href="index.html">⬅️ Kembali ke Form</a>
  </div>
</body>
</html>