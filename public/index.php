<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config/app.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/config/database.php';

require_once __DIR__ . '/../app/controllers/DashboardController.php';

require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/controllers/UserController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

require_once __DIR__ . '/../app/models/Employee.php';
require_once __DIR__ . '/../app/controllers/EmployeeController.php';
require_once __DIR__ . '/../app/models/Department.php';
require_once __DIR__ . '/../app/controllers/DepartmentController.php';
require_once __DIR__ . '/../app/models/Position.php';
require_once __DIR__ . '/../app/controllers/PositionController.php';

if (isset($_GET['page'])) {
    $employeeController = new EmployeeController($pdo);

    $page = (string) ($_GET['page'] ?? '');
    $method = $_SERVER['REQUEST_METHOD'];

    $authController = new AuthController($pdo);

    // Tampilkan halaman login.
    if ($page === 'login' && $method === 'GET') {
        $authController->login();
        exit;
    }

    // Proses form login.
    if ($page === 'login-submit' && $method === 'POST') {
        $authController->authenticate();
        exit;
    }

    // Proses logout.
    if ($page === 'logout') {
        $authController->logout();
        exit;
    }

    // Lindungi halaman aplikasi dari pengguna yang belum login.
    if (empty($_SESSION['auth_user'])) {
        redirect('index.php?page=login');
    }

    // Pastikan role pengguna valid.
    if (!in_array($_SESSION['auth_user']['role'] ?? '', ['admin', 'hr'], true)) {
        renderError(403);
    }

    $routes = [
        'employees' => ['GET', 'index'],
        'employee-create' => ['GET', 'create'],
        'employee-show' => ['GET', 'show'],
        'employee-edit' => ['GET', 'edit'],
        'employee-store' => ['POST', 'store'],
        'employee-update' => ['POST', 'update'],
        'employee-delete' => ['POST', 'delete'],
        'employee-export' => ['GET', 'exportCsv'],
        'employee-import' => ['POST', 'importCsv'],
        'employee-import-template' => ['GET', 'downloadImportTemplate'],
        'employee-bulk-delete' => ['POST', 'bulkDelete'],

        'departments' => ['GET', 'index'],
        'department-create' => ['GET', 'create'],
        'department-show' => ['GET', 'show'],
        'department-edit' => ['GET', 'edit'],
        'department-store' => ['POST', 'store'],
        'department-update' => ['POST', 'update'],
        'department-delete' => ['POST', 'delete'],

        'positions' => ['GET', 'index'],
        'position-create' => ['GET', 'create'],
        'position-show' => ['GET', 'show'],
        'position-edit' => ['GET', 'edit'],
        'position-store' => ['POST', 'store'],
        'position-update' => ['POST', 'update'],
        'position-delete' => ['POST', 'delete'],

        // Manajemen pengguna — khusus admin
        'users' => ['GET', 'index'],
        'user-create' => ['GET', 'create'],
        'user-store' => ['POST', 'store'],
        'user-edit' => ['GET', 'edit'],
        'user-update' => ['POST', 'update'],
        'user-delete' => ['POST', 'delete'],
    ];

    if (!isset($routes[$page])) {
        renderError(404);
    }

    [$expectedMethod, $action] = $routes[$page];

    if ($method !== $expectedMethod) {
        header('Allow: ' . $expectedMethod);
        renderError(405);
    }


    $departmentPages = [
        'departments',
        'department-create',
        'department-show',
        'department-edit',
        'department-store',
        'department-update',
        'department-delete',
    ];

    $positionPages = [
        'positions',
        'position-create',
        'position-show',
        'position-edit',
        'position-store',
        'position-update',
        'position-delete',
    ];

    if (in_array($page, $departmentPages, true)) {
        $departmentController = new DepartmentController($pdo);
        $departmentController->$action();
    } elseif (in_array($page, $positionPages, true)) {
        $positionController = new PositionController($pdo);
        $positionController->$action();
    } elseif (in_array($page, [
        'users',
        'user-create',
        'user-store',
        'user-edit',
        'user-update',
        'user-delete',
    ], true)) {
        $userController = new UserController($pdo);
        $userController->$action();
    } else {
        $employeeController->$action();
    }

    exit;
}

if (empty($_SESSION['auth_user'])) {
    redirect('index.php?page=login');
}

if (!in_array(
    $_SESSION['auth_user']['role'] ?? '',
    ['admin', 'hr'],
    true
)) {
    renderError(403);
}

$controller = new DashboardController($pdo);
$controller->index();
