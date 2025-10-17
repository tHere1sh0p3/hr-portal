<?php
require_once 'config.php';
checkAuth();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление сотрудниками</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; text-align: center; }
        .stat-number { font-size: 2em; font-weight: bold; color: #007cba; }
        .form-section { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007cba; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #005a87; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .employees-table { background: white; border-radius: 8px; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; }
        .status-working { color: #28a745; font-weight: bold; }
        .status-fired { color: #dc3545; font-weight: bold; }
        .actions { display: flex; gap: 5px; }
        .logout { float: right; background: #6c757d; }
        .logout:hover { background: #545b62; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Управление сотрудниками</h1>
            <button class="logout" onclick="location.href='logout.php'">Выйти</button>
            <div class="stats">
                <?php
                $total = $pdo->query("SELECT COUNT(*) FROM employees")->fetchColumn();
                $working = $pdo->query("SELECT COUNT(*) FROM employees WHERE status = 'working'")->fetchColumn();
                $fired = $pdo->query("SELECT COUNT(*) FROM employees WHERE status = 'fired'")->fetchColumn();
                $avgSalary = $pdo->query("SELECT AVG(salary) FROM employees WHERE status = 'working'")->fetchColumn();
                ?>
                <div class="stat-card">
                    <div class="stat-number"><?= $total ?></div>
                    <div>Всего сотрудников</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $working ?></div>
                    <div>Работают</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $fired ?></div>
                    <div>Уволены</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= number_format($avgSalary, 2) ?> ₽</div>
                    <div>Средняя зарплата</div>
                </div>
            </div>
        </div>

        <!-- Форма добавления сотрудника -->
        <div class="form-section">
            <h2>Добавить нового сотрудника</h2>
            <form action="add_employee.php" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Имя *</label>
                        <input type="text" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label>Фамилия *</label>
                        <input type="text" name="last_name" required>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Должность *</label>
                        <input type="text" name="position" required>
                    </div>
                    <div class="form-group">
                        <label>Отдел *</label>
                        <input type="text" name="department" required>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Зарплата *</label>
                        <input type="number" name="salary" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>Дата приема *</label>
                        <input type="date" name="hire_date" required>
                    </div>
                </div>
                <button type="submit">Добавить сотрудника</button>
            </form>
        </div>

        <!-- Список сотрудников -->
        <div class="employees-table">
            <h2>Список сотрудников</h2>
            <?php
            $stmt = $pdo->query("SELECT * FROM employees ORDER BY status, hire_date DESC");
            $employees = $stmt->fetchAll();
            ?>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ФИО</th>
                        <th>Должность</th>
                        <th>Отдел</th>
                        <th>Зарплата</th>
                        <th>Дата приема</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees as $employee): ?>
                    <tr>
                        <td><?= $employee['id'] ?></td>
                        <td><?= htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']) ?></td>
                        <td><?= htmlspecialchars($employee['position']) ?></td>
                        <td><?= htmlspecialchars($employee['department']) ?></td>
                        <td><?= number_format($employee['salary'], 2) ?> ₽</td>
                        <td><?= $employee['hire_date'] ?></td>
                        <td>
                            <span class="status-<?= $employee['status'] ?>">
                                <?= $employee['status'] == 'working' ? 'Работает' : 'Уволен' ?>
                            </span>
                        </td>
                        <td class="actions">
                            <?php if ($employee['status'] == 'working'): ?>
                                <button onclick="fireEmployee(<?= $employee['id'] ?>)" class="btn-danger">Уволить</button>
                            <?php else: ?>
                                <span>Уволен <?= $employee['fired_date'] ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function fireEmployee(employeeId) {
        if (confirm('Вы уверены, что хотите уволить этого сотрудника?')) {
            fetch('fire_employee.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'employee_id=' + employeeId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Сотрудник уволен');
                    location.reload();
                } else {
                    alert('Ошибка: ' + data.message);
                }
            });
        }
    }
    </script>
</body>
</html>