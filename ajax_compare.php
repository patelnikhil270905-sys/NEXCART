<?php
// ajax_compare.php
session_start();

if (!isset($_SESSION['compare'])) {
    $_SESSION['compare'] = [];
}

$id = (int)$_POST['id'];
$action = $_POST['action'] ?? 'toggle';

if ($action == 'toggle') {
    if (($key = array_search($id, $_SESSION['compare'])) !== false) {
        unset($_SESSION['compare'][$key]);
        $_SESSION['compare'] = array_values($_SESSION['compare']);
        echo json_encode(['status' => 'removed', 'count' => count($_SESSION['compare'])]);
    } else {
        if (count($_SESSION['compare']) >= 3) {
            echo json_encode(['status' => 'full', 'message' => 'You can compare up to 3 products.']);
        } else {
            $_SESSION['compare'][] = $id;
            echo json_encode(['status' => 'added', 'count' => count($_SESSION['compare'])]);
        }
    }
} elseif ($action == 'clear') {
    $_SESSION['compare'] = [];
    echo json_encode(['status' => 'cleared']);
}
?>
