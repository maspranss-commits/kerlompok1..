<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama  = htmlspecialchars($_POST["nama"]);
  $email = htmlspecialchars($_POST["email"]);
  $pesan = htmlspecialchars($_POST["pesan"]);

  // Format pesan
  $data = "==============================\n";
  $data .= "Tanggal: " . date("Y-m-d H:i:s") . "\n";
  $data .= "Nama: $nama\n";
  $data .= "Email: $email\n";
  $data .= "Pesan:\n$pesan\n\n";

  // Simpan ke file pesan.txt
  file_put_contents("pesan.txt", $data, FILE_APPEND);

  echo "<h2>✅ Pesan berhasil disimpan!</h2>";
  echo "<p>Terima kasih, <b>$nama</b>. Pesanmu sudah kami terima.</p>";
  echo "<a href='kontak.html'>Kembali ke Form</a>";
} else {
  echo "Akses langsung tidak diizinkan.";
}
?>