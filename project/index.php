<?php
require_once __DIR__ . '/controllers/MahasiswaController.php';

$controller = new MahasiswaController();

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'tambah':
        $controller->tambah();
        break;
    case 'simpan':
        $controller->simpan();
        break;
    case 'edit':
        $controller->edit($_GET['id']);
        break;
    case 'update':
        $controller->update($_GET['id']);
        break;
    case 'hapus':
        $controller->hapus($_GET['id']);
        break;
    default:
        $controller->index();
        break;
}
?>
