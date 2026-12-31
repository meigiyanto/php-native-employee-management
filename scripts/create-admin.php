<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit("Skrip ini hanya dapat dijalankan dari CLI.\n");
}

require_once __DIR__ . '/../app/config/database.php';

$name = trim((string) ($argv[1] ?? getenv('ADMIN_NAME') ?: ''));
$email = trim((string) ($argv[2] ?? getenv('ADMIN_EMAIL') ?: ''));
$password = (string) ($argv[3] ?? getenv('ADMIN_PASSWORD') ?: '');

if ($name === '' || $email === '' || $password === '') {
    fwrite(STDERR, "Penggunaan:\n");
    fwrite(STDERR, "  php scripts/create-admin.php \"Nama\" email@contoh.id \"kata-sandi\"\n");
    fwrite(STDERR, "atau atur ADMIN_NAME, ADMIN_EMAIL, dan ADMIN_PASSWORD.\n");
    exit(1);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Alamat email tidak valid.\n");
    exit(1);
}

if (strlen($password) < 8) {
    fwrite(STDERR, "Kata sandi minimal 8 karakter.\n");
    exit(1);
}

$check = $pdo->prepare(
    'SELECT id FROM users WHERE email = :email LIMIT 1'
);
$check->execute(['email' => $email]);

if ($check->fetch()) {
    exit("Email admin sudah terdaftar.\n");
}

$stmt = $pdo->prepare(
    'INSERT INTO users (name, email, password, role)
     VALUES (:name, :email, :password, :role)'
);
$stmt->execute([
    'name' => $name,
    'email' => $email,
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'role' => 'admin',
]);

echo "Akun admin berhasil dibuat.\n";
echo "Email: {$email}\n";
