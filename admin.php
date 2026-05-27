<?php
session_start();

$admin_password = 'admin';
$file = 'briefs.json';

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['logged_in'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $login_error = "Невірний пароль!";
    }
}

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вхід в Адмін-панель</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0fdfa; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 300px; text-align: center; }
        input[type="password"] { width: 100%; padding: 10px; margin: 15px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #0ea5e9; color: white; border: none; padding: 10px 15px; cursor: pointer; border-radius: 4px; width: 100%; font-weight: bold; }
        button:hover { background: #0284c7; }
        .error { color: #e74c3c; margin-bottom: 10px; font-size: 14px; }
        .back-link { display: block; margin-top: 15px; font-size: 14px; color: #64748b; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Авторизація</h2>
        <?php if($login_error) echo "<div class='error'>$login_error</div>"; ?>
        <form method="POST">
            <input type="password" name="password" placeholder="Введіть пароль" required autofocus>
            <button type="submit">Увійти</button>
        </form>
        <a href="index.php" class="back-link">← Повернутися на сайт</a>
    </div>
</body>
</html>
<?php
    exit;
}

$briefs = [];
if (file_exists($file)) {
    $jsonData = file_get_contents($file);
    if ($jsonData) {
        $briefs = json_decode($jsonData, true) ?? [];
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $briefs = array_filter($briefs, function($b) use ($id) { return $b['id'] !== $id; });
    file_put_contents($file, json_encode(array_values($briefs), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    foreach ($briefs as &$b) {
        if ($b['id'] === $_POST['edit_id']) {
            $b['client_name'] = $_POST['client_name'];
            $b['email'] = $_POST['email'];
            $b['project_goal'] = $_POST['project_goal'];
            $b['protocols'] = $_POST['protocols'];
            $b['network_topology'] = $_POST['network_topology'];
            $b['auth_system'] = $_POST['auth_system'];
            $b['deployment_env'] = $_POST['deployment_env'];
            $b['testing_req'] = $_POST['testing_req'];
            $b['budget'] = $_POST['budget'];
            break;
        }
    }
    file_put_contents($file, json_encode($briefs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: admin.php");
    exit;
}

$edit_item = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    foreach ($briefs as $b) {
        if ($b['id'] === $id) {
            $edit_item = $b;
            break;
        }
    }
}

$briefs_display = array_reverse($briefs);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Адмін-панель брифів</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f4f9; padding: 20px; color: #333; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); overflow-x: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #0ea5e9; padding-bottom: 10px; margin-bottom: 20px; }
        h1 { font-size: 22px; color: #2c3e50; margin: 0; }
        .links a { color: #3498db; text-decoration: none; margin-left: 15px; font-weight: bold; }
        .links a:hover { text-decoration: underline; }
        .logout-link { color: #e74c3c !important; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; font-size: 13px; }
        th { background: #f8f9fa; font-weight: bold; color: #2c3e50; }
        tr:hover { background-color: #f1f1f1; }
        td { max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        td:hover { white-space: normal; overflow: visible; word-break: break-all; }
        
        .action-btn { padding: 4px 8px; color: white; text-decoration: none; border-radius: 3px; font-size: 12px; margin-right: 4px; display: inline-block; margin-bottom: 4px; }
        .btn-edit { background: #f39c12; }
        .btn-edit:hover { background: #d68910; }
        .btn-delete { background: #e74c3c; }
        .btn-delete:hover { background: #c0392b; }
        
        .edit-form { background: #f8fafc; padding: 20px; border: 1px solid #cbd5e1; border-radius: 5px; margin-bottom: 30px; }
        .edit-form input, .edit-form textarea { width: 100%; padding: 8px; margin: 5px 0 15px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background: #2ecc71; color: white; border: none; padding: 10px 15px; cursor: pointer; border-radius: 4px; font-weight: bold; }
        .btn-cancel { background: #95a5a6; color: white; border: none; padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Панель адміністратора (JSON БД)</h1>
            <div class="links">
                <a href="index.php">Заповнити форму</a>
                <a href="?logout=1" class="logout-link">Вийти</a>
            </div>
        </div>

        <?php if ($edit_item): ?>
            <div class="edit-form">
                <h2>Редагування брифу</h2>
                <form method="POST">
                    <input type="hidden" name="edit_id" value="<?= $edit_item['id'] ?>">
                    
                    Клієнт: <input type="text" name="client_name" value="<?= htmlspecialchars($edit_item['client_name']) ?>" required>
                    Email: <input type="email" name="email" value="<?= htmlspecialchars($edit_item['email']) ?>" required>
                    Завдання: <textarea name="project_goal" required><?= htmlspecialchars($edit_item['project_goal']) ?></textarea>
                    Топологія: <input type="text" name="network_topology" value="<?= htmlspecialchars($edit_item['network_topology']) ?>" required>
                    Протоколи: <input type="text" name="protocols" value="<?= htmlspecialchars($edit_item['protocols']) ?>" required>
                    Система Auth: <input type="text" name="auth_system" value="<?= htmlspecialchars($edit_item['auth_system']) ?>" required>
                    Розгортання: <input type="text" name="deployment_env" value="<?= htmlspecialchars($edit_item['deployment_env']) ?>" required>
                    Тестування: <input type="text" name="testing_req" value="<?= htmlspecialchars($edit_item['testing_req']) ?>" required>
                    Бюджет: <input type="text" name="budget" value="<?= htmlspecialchars($edit_item['budget']) ?>" required>
                    
                    <button type="submit" class="btn-save">Зберегти зміни</button>
                    <a href="admin.php" class="btn-cancel">Скасувати</a>
                </form>
            </div>
        <?php endif; ?>

        <table>
            <tr>
                <th>Дата</th>
                <th>Клієнт / Компанія</th>
                <th>Email</th>
                <th>Завдання</th>
                <th>Топологія</th>
                <th>Протоколи</th>
                <th>Автентифікація</th>
                <th>Розгортання</th>
                <th>Тестування</th>
                <th>Бюджет</th>
                <th style="min-width: 140px;">Операції</th>
            </tr>
            <?php foreach ($briefs_display as $b): ?>
            <tr>
                <td><?= date('d.m.Y H:i', strtotime($b['created_at'])) ?></td>
                <td><?= htmlspecialchars($b['client_name']) ?></td>
                <td><a href="mailto:<?= htmlspecialchars($b['email']) ?>"><?= htmlspecialchars($b['email']) ?></a></td>
                <td><?= htmlspecialchars($b['project_goal']) ?></td>
                <td><?= htmlspecialchars($b['network_topology']) ?></td>
                <td><?= htmlspecialchars($b['protocols']) ?></td>
                <td><?= htmlspecialchars($b['auth_system']) ?></td>
                <td><?= htmlspecialchars($b['deployment_env']) ?></td>
                <td><?= htmlspecialchars($b['testing_req']) ?></td>
                <td><?= htmlspecialchars($b['budget']) ?></td>
                <td>
                    <a href="?edit=<?= $b['id'] ?>" class="action-btn btn-edit">Редагувати</a>
                    <a href="?delete=<?= $b['id'] ?>" class="action-btn btn-delete" onclick="return confirm('Ви точно хочете видалити цей бриф?')">Видалити</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($briefs_display)): ?>
            <tr>
                <td colspan="11" style="text-align: center; padding: 20px;">Поки що немає надісланих брифів.</td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>