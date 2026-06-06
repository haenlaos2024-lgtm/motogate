<?php
/**
 * Activity Logging Helper
 * This function records user actions into the activity_logs table.
 */
function log_activity($conn, $user_id, $action, $module, $description) {
    // ตรวจสอบ IP จริงผ่าน Cloudflare ถ้ามี
    $ip_address = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '0.0.0.0';
    if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
        $ip_address = $_SERVER["HTTP_CF_CONNECTING_IP"];
    }
    
    try {
        $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, module, description, ip_address, created_at) 
                                VALUES (:user_id, :action, :module, :description, :ip_address, NOW())");
        $stmt->execute([
            ':user_id' => $user_id,
            ':action' => $action,
            ':module' => $module,
            ':description' => $description,
            ':ip_address' => $ip_address
        ]);
        return true;
    } catch (PDOException $e) {
        // Log error to file instead of breaking the app
        error_log("Logging failed: " . $e->getMessage());
        return false;
    }
}
?>