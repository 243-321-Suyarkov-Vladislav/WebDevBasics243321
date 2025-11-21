<?php
echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Записная книжка</title><link rel="stylesheet" href="style.css"></head><body>';

$action = $_GET['action'] ?? 'view';
$sort = $_GET['sort'] ?? 'created'; 
$page = (int)($_GET['page'] ?? 1);

require_once 'menu.php';
echo menu($action, $sort);

switch ($action) {
    case 'view':
        require_once 'viewer.php';
        echo viewer($sort, $page);
        break;
    case 'add':
        require_once 'add.php';
        echo add_form();
        break;
    case 'edit':
        require_once 'edit.php';
        echo edit_form();
        break;
    case 'delete':
        require_once 'delete.php';
        echo delete_form();
        break;
    default:
        require_once 'viewer.php';
        echo viewer($sort, $page);
        break;
}

echo '</body></html>';
?>
