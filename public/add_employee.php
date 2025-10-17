<?php
require_once 'config.php';
checkAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $position = trim($_POST['position']);
    $department = trim($_POST['department']);
    $salary = floatval($_POST['salary']);
    $hire_date = $_POST['hire_date'];

    try {
        $stmt = $pdo->prepare("INSERT INTO employees (first_name, last_name, position, department, salary, hire_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$first_name, $last_name, $position, $department, $salary, $hire_date]);
        
        $_SESSION['success'] = 'Сотрудник успешно добавлен!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Ошибка при добавлении сотрудника: ' . $e->getMessage();
    }
}

header('Location: cabinet.php');
exit;
?>