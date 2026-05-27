<?php
$file = 'briefs.json';
$message = '';
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $protocols = isset($_POST['protocols']) ? implode(', ', $_POST['protocols']) : 'Не вказано';
        $auth_system = isset($_POST['auth_system']) ? implode(', ', $_POST['auth_system']) : 'Не вказано';
        
        $newEntry = [
            'id' => uniqid(),
            'client_name' => htmlspecialchars($_POST['client_name']),
            'email' => htmlspecialchars($_POST['email']),
            'project_goal' => htmlspecialchars($_POST['project_goal']),
            'protocols' => $protocols,
            'network_topology' => htmlspecialchars($_POST['network_topology']),
            'auth_system' => $auth_system,
            'deployment_env' => htmlspecialchars($_POST['deployment_env']),
            'testing_req' => htmlspecialchars($_POST['testing_req']),
            'budget' => htmlspecialchars($_POST['budget']),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $briefs = [];
        if (file_exists($file)) {
            $jsonData = file_get_contents($file);
            if ($jsonData) {
                $briefs = json_decode($jsonData, true) ?? [];
            }
        }
        $briefs[] = $newEntry;
        
        // Зберігаємо у JSON файл замість бази даних
        if (file_put_contents($file, json_encode($briefs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            $message = "Дякуємо! Ваш розширений технічний бриф успішно збережено.";
            $status = "success";
        } else {
            throw new Exception("Не вдалося записати у файл.");
        }
    } catch (Exception $e) {
        $message = "Помилка збереження: " . $e->getMessage();
        $status = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enterprise Бриф: DPI Bypass & VPN | SecureNet</title>
    <style>
        :root {
            --primary: #0ea5e9;
            --primary-hover: #0284c7;
            --bg: #f0fdfa;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --border: #cbd5e1;
            --section-bg: #f8fafc;
        }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text-main); line-height: 1.6; padding: 20px; }
        .container { max-width: 800px; margin: 20px auto; background: var(--card-bg); padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid var(--border); }
        h1 { font-size: 26px; color: #0f172a; border-bottom: 3px solid var(--primary); padding-bottom: 10px; margin-top: 0; }
        .author { font-size: 14px; color: #475569; margin-bottom: 30px; background: var(--section-bg); padding: 12px; border-left: 4px solid var(--primary); border-radius: 0 6px 6px 0; }
        
        fieldset { border: 1px solid var(--border); border-radius: 8px; padding: 20px; margin-bottom: 25px; background: var(--section-bg); }
        legend { background: var(--primary); color: white; padding: 6px 15px; border-radius: 20px; font-weight: 600; font-size: 14px; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; color: #334155; font-size: 14px; }
        input[type="text"], input[type="email"], textarea, select { width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 6px; box-sizing: border-box; font-family: inherit; font-size: 14px; transition: 0.3s; }
        input:focus, textarea:focus, select:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15); }
        textarea { resize: vertical; min-height: 80px; }
        
        .checkbox-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        @media (max-width: 600px) { .checkbox-grid { grid-template-columns: 1fr; } }
        .checkbox-label { display: flex; align-items: center; font-weight: normal; font-size: 14px; cursor: pointer; }
        .checkbox-label input { margin-right: 8px; width: 16px; height: 16px; cursor: pointer; }
        
        button { background: var(--primary); color: white; border: none; padding: 16px; cursor: pointer; border-radius: 8px; font-size: 16px; font-weight: bold; width: 100%; transition: 0.3s; margin-top: 10px; }
        button:hover { background: var(--primary-hover); transform: translateY(-1px); }
        
        .msg { padding: 15px; margin-bottom: 25px; border-radius: 6px; font-weight: 500; }
        .msg.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .msg.error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .admin-link { display: block; text-align: center; margin-top: 25px; color: #64748b; text-decoration: none; font-size: 14px; }
        .admin-link:hover { color: var(--primary); }
    </style>
</head>
<body>
    <div class="container">
        <h1>Технічний бриф: Мережева інфраструктура та DPI Bypass</h1>
        <div class="author">
            <strong>Розробка:</strong> Студент<br>
            <small>Напрямок: Обчислювальна техніка, Мережева інженерія та Інформаційна безпека</small>
        </div>
        
        <?php if($message): ?>
            <div class="msg <?= $status ?>"><?= $message ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <fieldset>
                <legend>1. Загальна інформація</legend>
                <div class="form-group">
                    <label>Назва компанії / Організації:</label>
                    <input type="text" name="client_name" required>
                </div>
                <div class="form-group">
                    <label>Контактний Email технічного ліда:</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Опис проблеми (Який тип трафіку блокується?):</label>
                    <textarea name="project_goal" placeholder="Наприклад: Провайдер блокує корпоративний VPN-трафік за допомогою Active Probing..." required></textarea>
                </div>
            </fieldset>

            <fieldset>
                <legend>2. Архітектура та Протоколи</legend>
                <div class="form-group">
                    <label>Існуюча мережева топологія та маршрутизація:</label>
                    <select name="network_topology" required>
                        <option value="" disabled selected>Оберіть базову інфраструктуру</option>
                        <option value="pfSense / OPNsense на межі мережі">pfSense / OPNsense на межі мережі</option>
                        <option value="Cisco інфраструктура (OSPF/BGP)">Cisco інфраструктура (з використанням OSPF/BGP)</option>
                        <option value="Хмарна VPC (AWS, GCP, Azure)">Хмарна VPC (AWS, GCP, Azure)</option>
                        <option value="Гібридна інфраструктура (On-Premise + Cloud)">Гібридна інфраструктура (On-Premise + Cloud)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Бажані протоколи обходу (DPI Evasion):</label>
                    <div class="checkbox-grid">
                        <label class="checkbox-label"><input type="checkbox" name="protocols[]" value="V2Ray (VLESS+XTLS)"> V2Ray (VLESS + XTLS)</label>
                        <label class="checkbox-label"><input type="checkbox" name="protocols[]" value="Shadowsocks-Rust"> Shadowsocks-Rust</label>
                        <label class="checkbox-label"><input type="checkbox" name="protocols[]" value="WireGuard over WebSocket"> WireGuard (обгорнутий у WebSocket)</label>
                        <label class="checkbox-label"><input type="checkbox" name="protocols[]" value="OpenVPN over Stunnel"> OpenVPN over Stunnel (TCP 443)</label>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>3. Безпека, ОС та Розгортання</legend>
                <div class="form-group">
                    <label>Вимоги до контролю доступу (Identity Management):</label>
                    <div class="checkbox-grid">
                        <label class="checkbox-label"><input type="checkbox" name="auth_system[]" value="Zero Trust Architecture (ZTA)"> Впровадження Zero Trust Architecture</label>
                        <label class="checkbox-label"><input type="checkbox" name="auth_system[]" value="FreeIPA / LDAP"> Інтеграція з FreeIPA / LDAP</label>
                        <label class="checkbox-label"><input type="checkbox" name="auth_system[]" value="Security Onion"> Моніторинг через Security Onion</label>
                        <label class="checkbox-label"><input type="checkbox" name="auth_system[]" value="Базова локальна база"> Локальна база користувачів</label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Середовище розгортання (Host OS):</label>
                    <select name="deployment_env" required>
                        <option value="Контейнеризація Docker (Ubuntu/CentOS)">Контейнеризація Docker (Ubuntu/CentOS)</option>
                        <option value="LXC Контейнери (Proxmox)">LXC Контейнери (Proxmox)</option>
                        <option value="Виділені Linux-сервери (Bare Metal)">Виділені Linux-сервери (Bare Metal)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Чи потрібна попередня емуляція мережі для тестування?</label>
                    <select name="testing_req" required>
                        <option value="Так, необхідна побудова моделі у GNS3">Так, необхідна побудова моделі у GNS3</option>
                        <option value="Так, необхідна побудова моделі у EVE-NG">Так, необхідна побудова моделі у EVE-NG</option>
                        <option value="Ні, розгортання одразу в Production-середовищі">Ні, розгортання одразу в Production-середовищі</option>
                    </select>
                </div>
            </fieldset>

            <fieldset>
                <legend>4. Організаційні питання</legend>
                <div class="form-group">
                    <label>Затверджений бюджет проекту:</label>
                    <select name="budget" required>
                        <option value="До $2,000 (Прототип / MVP)">До $2,000 (Прототип / MVP)</option>
                        <option value="$2,000 - $10,000 (Повноцінне впровадження)">$2,000 - $10,000 (Повноцінне впровадження)</option>
                        <option value="Понад $10,000 (Enterprise рішення зі SLA)">Понад $10,000 (Enterprise рішення зі SLA)</option>
                    </select>
                </div>
            </fieldset>

            <button type="submit">Відправити технічне завдання на аналіз</button>
        </form>

        <a href="admin.php" class="admin-link">🔒 Вхід в панель адміністратора</a>
    </div>
</body>
</html>