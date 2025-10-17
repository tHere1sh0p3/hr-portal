<?php
require_once 'config.php';
checkAuth();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = intval($_POST['employee_id']);
    
    try {
        $stmt = $pdo->prepare("UPDATE employees SET status = 'fired', fired_date = CURDATE() WHERE id = ? AND status = 'working'");
        $stmt->execute([$employee_id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Сотрудник уволен']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Сотрудник не найден или уже уволен']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса']);
}
?>