<?php
require_once 'controllers/TransaksiController.php';

$controller = new TransaksiController();
$act = $_GET['act'] ?? 'index'; // Default ke index (Dashboard)

switch ($act) {
    case 'index':
        $controller->index();
        break;
    case 'create':          // <-- ROUTE BARU
        $controller->create();
        break;
    case 'store':
        $controller->store();
        break;
    case 'pay':
        $controller->pay();
        break;
    case 'laporan':
        $controller->laporan();
        break;
    default:
        $controller->index();
        break;
}
?>