<?php
// Veritabanı bağlantı bilgileri
$servername = "localhost";  // XAMPP varsayılan olarak localhost kullanır
$username = "root";         // XAMPP'ye varsayılan MySQL kullanıcı adı 'root' olduğundan, şifre boş bırakılır
$password = "";             // XAMPP'de varsayılan olarak şifre yoktur
$dbname = "user_database";  // Bağlanılacak veritabanı adı

// Veritabanı bağlantısını oluşturma
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı kontrol etme
if ($conn->connect_error) {
    die("Bağlantı başarısız: " . $conn->connect_error);
} else {
    echo "Veritabanına başarıyla bağlanıldı!";
}

// Bağlantıyı kapatma
$conn->close();
?>
