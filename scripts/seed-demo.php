<?php
declare(strict_types=1);

/**
 * Seed data demo untuk penggunaan LOKAL saja.
 *
 * Membuat akun demo dan karyawan contoh. Idempoten: baris yang sudah
 * ada dilewati. JANGAN jalankan di produksi — kredensial demo di
 * bawah ini diketahui publik.
 */

if (PHP_SAPI !== 'cli') {
    exit("Skrip ini hanya dapat dijalankan dari CLI.\n");
}

require_once __DIR__ . '/../app/config/database.php';

$demoUsers = [
    ['Admin Demo', 'admin@demo.test', 'password', 'admin'],
    ['HR Demo', 'hr@demo.test', 'password', 'hr'],
];

$demoEmployees = [
    // kode, nama, email, departemen, jabatan, status, gaji, tanggal masuk
    ['EMP-1001', 'Andi Pratama', 'andi.pratama@demo.test', 'IT', 'Web Developer', 'active', 8500000, '2023-02-01'],
    ['EMP-1002', 'Budi Santoso', 'budi.santoso@demo.test', 'IT', 'System Administrator', 'active', 9000000, '2022-08-15'],
    ['EMP-1003', 'Citra Lestari', 'citra.lestari@demo.test', 'IT', 'Web Developer', 'active', 8000000, '2024-01-10'],
    ['EMP-1004', 'Dewi Anggraini', 'dewi.anggraini@demo.test', 'HRD', 'HR Staff', 'active', 6500000, '2023-05-02'],
    ['EMP-1005', 'Eko Wijaya', 'eko.wijaya@demo.test', 'Finance', 'Accountant', 'active', 7500000, '2021-11-20'],
    ['EMP-1006', 'Fitri Rahmawati', 'fitri.rahmawati@demo.test', 'Finance', 'Accountant', 'on_leave', 7200000, '2023-09-01'],
    ['EMP-1007', 'Galih Permana', 'galih.permana@demo.test', 'Marketing', 'Marketing Staff', 'active', 6800000, '2024-03-04'],
    ['EMP-1008', 'Hana Kusuma', 'hana.kusuma@demo.test', 'Marketing', 'Marketing Staff', 'active', 6600000, '2024-06-17'],
    ['EMP-1009', 'Irfan Hakim', 'irfan.hakim@demo.test', 'IT', 'Web Developer', 'inactive', 7800000, '2020-04-01'],
    ['EMP-1010', 'Joko Susilo', 'joko.susilo@demo.test', 'HRD', 'HR Staff', 'active', 6200000, '2022-01-24'],
    ['EMP-1011', 'Kartika Sari', 'kartika.sari@demo.test', 'Finance', 'Accountant', 'active', 7900000, '2023-07-11'],
    ['EMP-1012', 'Lukman Nulhakim', 'lukman.nulhakim@demo.test', 'Marketing', 'Marketing Staff', 'resigned', 6400000, '2019-10-07'],
];

$pdo->beginTransaction();

try {
    $userCheck = $pdo->prepare(
        'SELECT id FROM users WHERE email = :email LIMIT 1'
    );
    $userInsert = $pdo->prepare(
        'INSERT INTO users (name, email, password, role)
         VALUES (:name, :email, :password, :role)'
    );

    foreach ($demoUsers as [$name, $email, $password, $role]) {
        $userCheck->execute(['email' => $email]);

        if ($userCheck->fetch()) {
            echo "Pengguna demo dilewati (sudah ada): {$email}\n";
            continue;
        }

        $userInsert->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);
        echo "Pengguna demo dibuat: {$email} ({$role})\n";
    }

    $positionLookup = $pdo->prepare(
        'SELECT p.id AS position_id, p.department_id
         FROM positions p
         JOIN departments d ON d.id = p.department_id
         WHERE d.name = :department AND p.name = :position
         LIMIT 1'
    );
    $employeeCheck = $pdo->prepare(
        'SELECT id FROM employees
         WHERE employee_code = :code OR email = :email LIMIT 1'
    );
    $employeeInsert = $pdo->prepare(
        'INSERT INTO employees
            (employee_code, full_name, email, hire_date,
             department_id, position_id, employment_status, salary)
         VALUES
            (:code, :name, :email, :hire_date,
             :department_id, :position_id, :status, :salary)'
    );

    foreach ($demoEmployees as $row) {
        [$code, $name, $email, $department, $position,
            $status, $salary, $hireDate] = $row;

        $employeeCheck->execute(['code' => $code, 'email' => $email]);

        if ($employeeCheck->fetch()) {
            echo "Karyawan demo dilewati (sudah ada): {$code}\n";
            continue;
        }

        $positionLookup->execute([
            'department' => $department,
            'position' => $position,
        ]);
        $ids = $positionLookup->fetch();

        if (!$ids) {
            throw new RuntimeException(
                "Departemen/jabatan demo tidak ditemukan: "
                . "{$department} / {$position}. Impor database/schema.sql dulu."
            );
        }

        $employeeInsert->execute([
            'code' => $code,
            'name' => $name,
            'email' => $email,
            'hire_date' => $hireDate,
            'department_id' => $ids['department_id'],
            'position_id' => $ids['position_id'],
            'status' => $status,
            'salary' => $salary,
        ]);
        echo "Karyawan demo dibuat: {$code} {$name}\n";
    }

    $pdo->commit();
} catch (Throwable $exception) {
    $pdo->rollBack();
    fwrite(STDERR, 'Seed demo gagal: ' . $exception->getMessage() . "\n");
    exit(1);
}

echo "\nSelesai. Login demo (LOKAL saja, jangan produksi):\n";
echo "  admin@demo.test / password (admin)\n";
echo "  hr@demo.test / password (hr)\n";
