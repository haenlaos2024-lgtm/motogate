<?php
require_once '../config/db.php';

/**
 * ຟັງຊັນການຈັດສັນຫມູ່ແອັດມິນແບບ Round Robin
 */
function assignNextAdmin($conn) {
    // 1. ກຳນົດລາຍຊື່ ID ຂອງ Admin 5 ຄົນທີ່ຕ້ອງການໃຫ້ຮັບແຊັດ
    // (ອ້າງອີງຈາກລາຍຊື່ໃນ users.php ເຊັ່ນ: id: 2, 3, 5, 6, 7)
    $target_admins = [2, 3, 5, 6, 7];

    // 2. ດຶງ ID ຂອງແອັດມິນຄົນລ່າສຸດທີ່ເຄີຍຮັບວຽກໄປ
    try {
        $query = "SELECT last_admin_id FROM chat_queues LIMIT 1";
        $stmt = $conn->query($query);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $last_admin_id = isset($row['last_admin_id']) ? $row['last_admin_id'] : 0;
    } catch(PDOException $e) {
        $last_admin_id = 0;
    }

    // 3. ຊອກຫາຕຳແຫນ່ງ (Index) ໃນ Array ວ່າລ່າສຸດແມ່ນໃຜ
    $currentIndex = array_search($last_admin_id, $target_admins);

    // 4. ຄຳນວນຫາລຳດັບຖັດໄປ (ຖ້າຊອກບໍ່ເຈັນ ຫຼື ເປັນຄົນສຸດທ້າຍ ໃຫ້ເລີ່ມທີ່ຄົນທຳອິດ)
    if ($currentIndex === false || $currentIndex === count($target_admins) - 1) {
        $nextAdminId = $target_admins[0];
    } else {
        $nextAdminId = $target_admins[$currentIndex + 1];
    }

    // 5. ບັນທຶກຄ່າໃໝ່ລົງໃນ chat_queues ເພື່ອໃຊ້ໃນຄັ້ງຕໍ່ໄປ
    try {
        $update_query = "UPDATE chat_queues SET last_admin_id = :admin_id";
        $stmt = $conn->prepare($update_query);
        $stmt->bindParam(':admin_id', $nextAdminId, PDO::PARAM_INT);
        $stmt->execute();
    } catch(PDOException $e) {
        // ຖ້າ table ບໍ່ມີ, ບໍ່ຕ້ອງເຮັດຫຍັງ
    }

    return $nextAdminId;
}

// --- ຕົວຢ່າງການໃຊ້ງານເມື່ອມີ Feedback ໃໝ່ຈາກລູກຄ້າ ---

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    $message = $_POST['message'];

    // ເອີ້ນໃຊ້ຟັງຊັນການຈັດສັນຫມູ່ແອັດມິນ
    $assigned_admin_id = assignNextAdmin($conn);

    // ບັນທຶກລົງຕາຕະລາງແຊັດ (ສົມມຸດຊື່ຕາຕະລາງ feedbacks)
    try {
        $sql = "INSERT INTO feedbacks (customer_id, message, assigned_to, status, created_at)
                VALUES (:customer_id, :message, :assigned_to, 'pending', NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->bindParam(':message', $message);
        $stmt->bindParam(':assigned_to', $assigned_admin_id, PDO::PARAM_INT);
        $stmt->execute();

        echo json_encode([
            'status' => 'success',
            'assigned_to_admin_id' => $assigned_admin_id,
            'message' => 'ມອບໝາຍວຽກໃຫ້ Admin ID: ' . $assigned_admin_id . ' ສຳເລັດ'
        ]);
    } catch(PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
?>