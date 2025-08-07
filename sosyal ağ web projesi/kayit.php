<?php
include('baglanti.php'); // Veritabanı bağlantısı

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad = $_POST['ad'];
    $email = $_POST['email'];
    $sifre = $_POST['sifre'];

    // Şifreyi güvenli bir şekilde hash'lemek
    $hashed_password = password_hash($sifre, PASSWORD_DEFAULT);

    // Kullanıcıyı veritabanına eklemek
    $sql = "INSERT INTO kullanicilar (ad, email, sifre) VALUES ('$ad', '$email', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        echo "Kayıt başarılı!";
    } else {
        echo "Hata: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
