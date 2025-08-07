<?php
include('baglanti.php'); // Veritabanı bağlantısı

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $sifre = $_POST['sifre'];

    // Kullanıcıyı veritabanında bulma
    $sql = "SELECT * FROM kullanicilar WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Şifreyi kontrol et
        if (password_verify($sifre, $row['sifre'])) {
            // Başarılı giriş, oturum başlat
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_email'] = $row['email'];
            echo "Hoşgeldiniz, " . $row['ad'] . "!";
        } else {
            echo "Yanlış şifre!";
        }
    } else {
        echo "Kullanıcı bulunamadı!";
    }

    $conn->close();
}
?>
