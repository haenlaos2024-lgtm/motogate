<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_title = 'ຫ້ອງແຊັດ - MotoGate';
require_once '../includes/header.php';
require_once '../includes/navbar.php';

// รับ ID แชັດ
$chat_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ดึงข้อมูลแชັດและลูกค้า (Real DB)
$chat = null;
try {
    $stmt = $conn->prepare("SELECT * FROM chats WHERE id = ?");
    $stmt->execute([$chat_id]);
    $chat = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

if (!$chat) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>ບໍ່ພົບລາຍການແຊັດ</div></div>";
    include '../includes/footer.php';
    exit();
}

// ดึงข้อความย้อนหลัง (Real DB)
$messages = [];
try {
    $stmt = $conn->prepare("SELECT *, DATE_FORMAT(created_at, '%h:%i %p') as time FROM chat_messages WHERE chat_id = ? ORDER BY id ASC");
    $stmt->execute([$chat_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

// ดึง Quick Replies (Real DB)
$quick_replies = [];
try {
    $stmt = $conn->query("SELECT * FROM quick_replies WHERE status = 'active'");
    $quick_replies = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>

        <div class="col-lg-10 p-0">
            <div class="chat-wrapper d-flex shadow-sm" style="height: calc(100vh - 70px);">
                
                <div class="chat-sidebar bg-white border-end d-none d-md-block" style="width: 300px;">
                    <div class="p-3 border-bottom text-center">
                        <h6 class="fw-bold mb-0">ລາຍການແຊັດ</h6>
                    </div>
                    <div class="list-group list-group-flush overflow-auto" id="chat-list-sidebar" style="max-height: 80vh;">
                        <a href="#" class="list-group-item list-group-item-action active p-3 border-0">
                            <div class="d-flex align-items-center">
                                <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; font-weight: bold;">
                                    <?= mb_substr($chat['customer_name'], 0, 1) ?>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="fw-bold mb-0 text-truncate"><?= htmlspecialchars($chat['customer_name']) ?></div>
                                    <small class="text-white-50"><?= htmlspecialchars($chat['last_message']) ?></small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="chat-main d-flex flex-column flex-grow-1 bg-light">
                    <div class="p-3 bg-white border-bottom d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <a href="support_list.php" class="btn btn-sm btn-light me-3 d-md-none"><i class="fas fa-arrow-left"></i></a>
                            <div>
                                <h6 class="mb-0 fw-bold"><?= htmlspecialchars($chat['customer_name']) ?></h6>
                                <small class="text-success"><i class="fas fa-circle me-1" style="font-size: 8px;"></i> Online</small>
                            </div>
                        </div>
                    </div>

                    <div id="message-container" class="flex-grow-1 p-4 overflow-auto d-flex flex-column gap-3">
                        <?php foreach ($messages as $msg): ?>
                            <div class="d-flex <?= $msg['sender_type'] === 'admin' ? 'justify-content-end' : '' ?>" data-id="<?= $msg['id'] ?>">
                                <div class="message-bubble p-3 shadow-sm <?= $msg['sender_type'] === 'admin' ? 'bg-primary text-white admin-bubble' : 'bg-white text-dark customer-bubble' ?>" style="max-width: 70%; border-radius: 20px;">
                                    <?php if ($msg['message_type'] === 'image'): ?>
                                        <img src="../<?= $msg['file_path'] ?>" class="img-fluid rounded-3 mb-2 shadow-sm" style="max-height: 300px; cursor: pointer;" onclick="window.open(this.src)">
                                    <?php else: ?>
                                        <div><?= htmlspecialchars($msg['message_content']) ?></div>
                                    <?php endif; ?>
                                    <div class="text-end mt-1" style="font-size: 10px; opacity: 0.8;">
                                        <?= $msg['time'] ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="p-3 bg-white border-top">
                        <form id="chat-form" class="d-flex gap-2 align-items-center">
                            <input type="text" id="chat-input" class="form-control border-0 bg-light rounded-pill px-4" placeholder="ພິມຂໍ້ຄວາມຂອງທ່ານ..." autocomplete="off">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
    const chatId = <?= $chat_id ?>;
    let lastMsgId = <?= !empty($messages) ? end($messages)['id'] : 0 ?>;

    const chatInput = document.getElementById('chat-input');
    const msgContainer = document.getElementById('message-container');

    // Polling from support_fetch.php
    function fetchMessages() {
        $.ajax({
            url: 'support_fetch.php',
            data: { chat_id: chatId, last_id: lastMsgId },
            success: function(res) {
                if (res.status === 'success' && res.messages.length > 0) {
                    res.messages.forEach(msg => {
                        appendMessage(msg);
                        lastMsgId = msg.id;
                    });
                    scrollToBottom();
                }
            }
        });
    }
    setInterval(fetchMessages, 3000);

    function appendMessage(msg) {
        const isAdmin = msg.sender_type === 'admin';
        const bubbleClass = isAdmin ? 'bg-primary text-white admin-bubble' : 'bg-white text-dark customer-bubble';
        const justifyClass = isAdmin ? 'justify-content-end' : '';
        const html = `
            <div class="d-flex ${justifyClass}" data-id="${msg.id}">
                <div class="message-bubble p-3 shadow-sm ${bubbleClass}" style="max-width: 70%; border-radius: 20px;">
                    <div>${msg.message_content}</div>
                    <div class="text-end mt-1" style="font-size: 10px; opacity: 0.8;">${msg.time}</div>
                </div>
            </div>
        `;
        msgContainer.insertAdjacentHTML('beforeend', html);
    }

    document.getElementById('chat-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const message = chatInput.value.trim();
        if (message === '') return;

        $.ajax({
            url: 'support_action.php',
            type: 'POST',
            data: { chat_id: chatId, message: message },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    chatInput.value = '';
                    fetchMessages();
                }
            }
        });
    });

    function scrollToBottom() { msgContainer.scrollTop = msgContainer.scrollHeight; }
    scrollToBottom();
</script>

<style>
    .chat-wrapper { background: #f0f2f5; }
    .customer-bubble { border-bottom-left-radius: 5px !important; }
    .admin-bubble { border-bottom-right-radius: 5px !important; background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%) !important; border: none; }
</style>

<?php include '../includes/footer.php'; ?>