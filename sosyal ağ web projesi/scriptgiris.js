// JavaScript doğrulama (isteğe bağlı)
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    // Basit doğrulama (gerçek uygulamada sunucu tarafı doğrulama gerekir)
    if (username === '' || password === '') {
        alert('Lütfen tüm alanları doldurun.');
    } else {
        // Burada backend'e gönderim yapılır (şu an sadece formun post işlemi var)
        alert('Giriş başarılı! (Sunucu doğrulaması gerekli)');
        // Formu gerçek bir server endpoint'ine gönderme işlemi burada yapılır.
        // this.submit(); 
    }
});
