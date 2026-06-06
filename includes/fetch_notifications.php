<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    // Check if table exists
    $stmt = $conn->query("SHOW TABLES LIKE 'notifications'");
    $has_table = ($stmt->rowCount() > 0);

    if (!$has_table) {
        // --- DATA MOCKUP FOR TESTING ---
        $mock_notifications = [
            [
                'id' => 101,
                'title' => 'ມີພາຫະນະໃໝ່ເຂົ້າມາ',
                'message' => 'ລົດເກັງ Toyota Camry ທະບຽນ ກນ 1234 ໄດ້ລົງທະບຽນໃໝ່',
                'type' => 'success',
                'time' => '2 ນາທີ ກ່ອນ',
                'link' => 'modules/vehicle_view.php?id=1'
            ],
            [
                'id' => 102,
                'title' => 'ປະກັນໄພໃກ້ຈະໝົດອາຍຸ',
                'message' => 'ລົດບັນທຸກ 6 ລໍ້ ທະບຽນ ກຊ 8888 ປະກັນໄພຈະໝົດໃນອີກ 3 ມື້',
                'type' => 'warning',
                'time' => '15 ນາທີ ກ່ອນ',
                'link' => 'modules/dashboard_insurance.php'
            ],
            [
                'id' => 103,
                'title' => 'ຂໍ້ຄວາມໃໝ່ຈາກລູກຄ້າ',
                'message' => 'ທ່ານ ສົມໃຈ ມີໄຊ ສົ່ງຂໍ້ຄວາມສອບຖາມລາຄາປະກັນໄພ',
                'type' => 'info',
                'time' => '1 ຊົ່ວໂມງ ກ່ອນ',
                'link' => 'modules/support_room.php?id=1'
            ],
            [
                'id' => 104,
                'title' => 'ການຊຳລະເງິນຜິດພາດ',
                'message' => 'ລາຍການຊຳລະຄ່າທາງຂອງລົດ ປກສ 4567 ບໍ່ສຳເລັດ',
                'type' => 'danger',
                'time' => '3 ຊົ່ວໂມງ ກ່ອນ',
                'link' => 'modules/road_tax_report.php'
            ]
        ];

        echo json_encode([
            'status' => 'success',
            'count' => count($mock_notifications),
            'notifications' => $mock_notifications
        ]);
        exit();
    }

    // Fetch unread notifications for this user or for all users (user_id IS NULL)
    $stmt = $conn->prepare("SELECT id, title, message, type, link, created_at 
                            FROM notifications 
                            WHERE (user_id = ? OR user_id IS NULL) AND is_read = 0 
                            ORDER BY created_at DESC 
                            LIMIT 10");
    $stmt->execute([$user_id]);
    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format time
    foreach ($notifications as &$n) {
        $n['time'] = time_elapsed_string($n['created_at']);
    }

    $count = count($notifications);

    echo json_encode([
        'status' => 'success',
        'count' => $count,
        'notifications' => $notifications
    ]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'ປີ',
        'm' => 'ເດືອນ',
        'w' => 'ອາທິດ',
        'd' => 'ມື້',
        'h' => 'ຊົ່ວໂມງ',
        'i' => 'ນາທີ',
        's' => 'ວິນາທີ',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? '' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ກ່ອນ' : 'ດຽວນີ້';
}
?>
