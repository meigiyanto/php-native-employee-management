<?php
$currentUser = $_SESSION['auth_user'] ?? [];
$userName = trim((string) ($currentUser['name'] ?? 'Pengguna'));
?>
<!-- Header dashboard -->
<section class="dashboard-welcome mb-4 mb-lg-5">
    <div>
        <span class="welcome-eyebrow">OVERVIEW</span>
        <h1 class="welcome-title">
            Selamat datang, <?= e($userName) ?>!
        </h1>
        <p class="text-secondary mb-0">
            Pantau data karyawan dan struktur organisasi Anda
            melalui ringkasan berikut.
        </p>
    </div>

    <div class="welcome-date">
        <i class="bi bi-calendar3"></i>
        <span><?= e(date('d-m-Y')) ?></span>
    </div>
</section>

<!-- Statistik -->
<section class="mb-4 mb-lg-5">
    <div class="section-heading">
        <div>
            <h2 class="section-title">Ringkasan Data</h2>
            <p class="section-description">
                Kondisi data organisasi saat ini.
            </p>
        </div>
    </div>

    <div class="row g-3 g-xl-4">
        <?php foreach ($cards as $card): ?>
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="stat-card h-100">
                    <div class="stat-card-top">
                        <span class="stat-label">
                            <?= e($card['title']) ?>
                        </span>

                        <span class="stat-icon stat-icon-<?= e($card['color']) ?>">
                            <i class="bi <?= e($card['icon']) ?>"></i>
                        </span>
                    </div>

                    <div class="stat-value">
                        <?= e(number_format((int) $card['value'], 0, ',', '.')) ?>
                    </div>

                    <div class="stat-card-bottom">
                        <span class="stat-dot stat-dot-<?= e($card['color']) ?>"></span>
                        Data terdaftar dalam sistem
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Akses cepat -->
<section class="mb-4 mb-lg-5">
    <div class="section-heading">
        <div>
            <h2 class="section-title">Akses Cepat</h2>
            <p class="section-description">
                Buka bagian yang ingin Anda kelola.
            </p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-md-4">
            <a href="index.php?page=employees" class="quick-link">
                <span class="quick-link-icon quick-icon-blue">
                    <i class="bi bi-people"></i>
                </span>
                <span class="quick-link-content">
                    <strong>Data Karyawan</strong>
                    <small>Lihat dan kelola data karyawan</small>
                </span>
                <i class="bi bi-arrow-up-right quick-link-arrow"></i>
            </a>
        </div>

        <div class="col-12 col-md-4">
            <a href="index.php?page=departments" class="quick-link">
                <span class="quick-link-icon quick-icon-purple">
                    <i class="bi bi-building"></i>
                </span>
                <span class="quick-link-content">
                    <strong>Departemen</strong>
                    <small>Kelola unit organisasi</small>
                </span>
                <i class="bi bi-arrow-up-right quick-link-arrow"></i>
            </a>
        </div>

        <div class="col-12 col-md-4">
            <a href="index.php?page=positions" class="quick-link">
                <span class="quick-link-icon quick-icon-orange">
                    <i class="bi bi-briefcase"></i>
                </span>
                <span class="quick-link-content">
                    <strong>Jabatan</strong>
                    <small>Kelola jabatan karyawan</small>
                </span>
                <i class="bi bi-arrow-up-right quick-link-arrow"></i>
            </a>
        </div>
    </div>
</section>

<!-- Karyawan terbaru -->
<section class="recent-card">
    <div class="recent-card-header">
        <div>
            <h2 class="section-title">Karyawan Terbaru</h2>
            <p class="section-description mb-0">
                Lima data karyawan yang terakhir ditambahkan.
            </p>
        </div>

        <a
            href="index.php?page=employees"
            class="btn btn-primary btn-sm"
        >
            Lihat semua
            <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table dashboard-table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3 ps-lg-4">Karyawan</th>
                    <th>Departemen</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
            <?php if ($recentEmployees === []): ?>
                <tr>
                    <td colspan="4" class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <strong>Belum ada data karyawan</strong>
                        <span>
                            Data karyawan akan ditampilkan di sini
                            setelah ditambahkan.
                        </span>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($recentEmployees as $employee): ?>
                    <?php
                    $statusClass = match (
                        $employee['employment_status']
                    ) {
                        'active' => 'success',
                        'inactive' => 'secondary',
                        'on_leave' => 'warning',
                        'resigned' => 'danger',
                        default => 'secondary',
                    };
                    ?>

                    <tr>
                        <td class="ps-3 ps-lg-4">
                            <div class="employee-cell">
                                <div class="employee-avatar">
                                    <?= e(strtoupper(substr(
                                        (string) $employee['full_name'],
                                        0,
                                        1
                                    ))) ?>
                                </div>

                                <div class="employee-details">
                                    <strong>
                                        <?= e($employee['full_name']) ?>
                                    </strong>
                                    <span>
                                        <?= e($employee['employee_code']) ?>
                                    </span>
                                    <small>
                                        <?= e($employee['email']) ?>
                                    </small>
                                </div>
                            </div>
                        </td>

                        <td><?= e($employee['department_name']) ?></td>
                        <td><?= e($employee['position_name']) ?></td>

                        <td>
                            <span class="status-pill status-<?= e($statusClass) ?>">
                                <span class="status-indicator"></span>
                                <?= e(statusLabel(
                                    $employee['employment_status']
                                )) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="recent-card-footer">
        <span>
            <i class="bi bi-info-circle me-1"></i>
            Data diperbarui berdasarkan catatan terbaru.
        </span>
        <a href="index.php?page=employees">
            Buka data karyawan
            <i class="bi bi-chevron-right ms-1"></i>
        </a>
    </div>
</section>

