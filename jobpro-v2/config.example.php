<?php
// Bu dosyayı config.php olarak kopyalayıp gerçek değerleri gir.
// config.php ASLA GitHub'a commit edilmez (.gitignore'da).
return [
    // Bluehost MySQL bilgileri (cPanel > MySQL Databases)
    'db_host' => 'localhost',
    'db_name' => 'KULLANICI_jobpro',
    'db_user' => 'KULLANICI_jobpro',
    'db_pass' => 'BURAYA_GERCEK_SIFRE',
    // Arayüz giriş şifresi (güçlü bir şifre seç)
    'app_password' => 'BURAYA_GUCLU_SIFRE',
    // Yerel test için: 'sqlite' yaparsan MySQL gerekmez
    'driver' => 'mysql',
    'sqlite_path' => __DIR__ . '/jobpro-test.db',
];
