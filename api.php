
<?php
// Налаштування заголовка, щоб браузер розумів, що це Джсон відповідь
header('Content-Type: application/json; charset=utf-8');

//Підключаємо ваші дані з файлу дата пхп)
$data = require __DIR__ . '/data.php';
// Отримуємо параметри з Аякс запиту (Гет або Пост)
$type = $_GET['type'] ?? ''; 
$parentId = isset($_GET['parent_id']) ? (int)$_GET['parent_id'] : 0; 

$result = []; 
// Логіка Контроллера залежно від запиту фільтруємо потрібні дані 
if ($type === 'districts') {
    // Шукаємо райони які належать обраній області
    foreach($data['districts'] as $district) {
        if ($district['parent_id'] === $parentId) {
            $result[] = $district; 
        }
    }
} elseif ($type === 'communities') {
    // Шукаємо ТГб які належать обраному району 
    foreach ($data['communities'] as $community) {
        if ($community['parent_id'] === $parentId) {
            $result[] =$community;
        }
    }
}
// Перетворюємо пхп масив у формат Джсон і виводимо його
echo json_encode($result, JSON_UNESCAPED_UNICODE); 