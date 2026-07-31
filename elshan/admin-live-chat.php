<?php
require_once '../config/db.php';

$selectedSession = $_GET['session_id'] ?? '';
$selectedSession = trim($selectedSession);

if (isset($_POST['reply_message']) && $selectedSession !== '') {
    $reply = trim($_POST['reply_message']);

    $sessionStmt = $pdo->prepare("
        SELECT status 
        FROM live_chat_sessions 
        WHERE session_id = :session_id 
        LIMIT 1
    ");
    $sessionStmt->execute([
        ':session_id' => $selectedSession
    ]);

    $session = $sessionStmt->fetch(PDO::FETCH_ASSOC);

    if ($reply !== '' && $session && $session['status'] === 'active') {
        $stmt = $pdo->prepare("
            INSERT INTO live_chat_messages 
            (session_id, sender, message, is_read, created_at)
            VALUES 
            (:session_id, 'admin', :message, 1, NOW())
        ");

        $stmt->execute([
            ':session_id' => $selectedSession,
            ':message' => $reply
        ]);

        $updateSession = $pdo->prepare("
            UPDATE live_chat_sessions 
            SET updated_at = NOW()
            WHERE session_id = :session_id
        ");

        $updateSession->execute([
            ':session_id' => $selectedSession
        ]);
    }

    header("Location: admin-live-chat.php?session_id=" . urlencode($selectedSession));
    exit;
}

if (isset($_POST['close_chat']) && $selectedSession !== '') {
    $stmt = $pdo->prepare("
        UPDATE live_chat_sessions
        SET status = 'closed', updated_at = NOW()
        WHERE session_id = :session_id
    ");

    $stmt->execute([
        ':session_id' => $selectedSession
    ]);

    header("Location: admin-live-chat.php?session_id=" . urlencode($selectedSession));
    exit;
}

if (isset($_POST['reopen_chat']) && $selectedSession !== '') {
    $stmt = $pdo->prepare("
        UPDATE live_chat_sessions
        SET status = 'active', updated_at = NOW()
        WHERE session_id = :session_id
    ");

    $stmt->execute([
        ':session_id' => $selectedSession
    ]);

    header("Location: admin-live-chat.php?session_id=" . urlencode($selectedSession));
    exit;
}

$sessionsStmt = $pdo->query("
    SELECT 
        s.session_id,
        s.status,
        s.created_at,
        s.updated_at,
        (
            SELECT m.message 
            FROM live_chat_messages m
            WHERE m.session_id = s.session_id
            ORDER BY m.id DESC
            LIMIT 1
        ) AS last_message,
        (
            SELECT COUNT(*) 
            FROM live_chat_messages m
            WHERE m.session_id = s.session_id 
            AND m.sender = 'user' 
            AND m.is_read = 0
        ) AS unread_count
    FROM live_chat_sessions s
    ORDER BY s.updated_at DESC
");

$sessions = $sessionsStmt->fetchAll(PDO::FETCH_ASSOC);

$messages = [];
$currentSession = null;

if ($selectedSession !== '') {
    $sessionInfo = $pdo->prepare("
        SELECT * 
        FROM live_chat_sessions 
        WHERE session_id = :session_id 
        LIMIT 1
    ");

    $sessionInfo->execute([
        ':session_id' => $selectedSession
    ]);

    $currentSession = $sessionInfo->fetch(PDO::FETCH_ASSOC);

    $msgStmt = $pdo->prepare("
        SELECT sender, message, created_at
        FROM live_chat_messages
        WHERE session_id = :session_id
        ORDER BY id ASC
    ");

    $msgStmt->execute([
        ':session_id' => $selectedSession
    ]);

    $messages = $msgStmt->fetchAll(PDO::FETCH_ASSOC);

    $markRead = $pdo->prepare("
        UPDATE live_chat_messages
        SET is_read = 1
        WHERE session_id = :session_id
        AND sender = 'user'
    ");

    $markRead->execute([
        ':session_id' => $selectedSession
    ]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Live Chat Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #ffffff;
            font-family: Inter, Arial, sans-serif;
            color: #111114;
        }

        .admin-chat {
            display: grid;
            grid-template-columns: 360px 1fr;
            min-height: 100vh;
            background: #ffffff;
        }

        .chat-sidebar {
            background: #f7f7f8;
            border-right: 1px solid #e6e7eb;
            padding: 20px;
            overflow-y: auto;
        }

        .chat-sidebar h2 {
            margin: 0 0 18px;
            font-size: 24px;
            letter-spacing: -1px;
            font-weight: 900;
        }

        .session-link {
            display: block;
            padding: 15px;
            margin-bottom: 11px;
            background: #ffffff;
            border: 1px solid #e6e7eb;
            border-radius: 18px;
            text-decoration: none;
            color: #111114;
            transition: .2s ease;
        }

        .session-link:hover {
            transform: translateY(-2px);
            border-color: #2563eb;
            box-shadow: 0 12px 28px rgba(37,99,235,.10);
        }

        .session-link.active {
            background: #eff6ff;
            border-color: #2563eb;
        }

        .session-top {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: center;
            margin-bottom: 7px;
        }

        .session-id {
            font-size: 12px;
            font-weight: 900;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 22px;
            border-radius: 999px;
            background: #2563eb;
            color: #ffffff;
            font-size: 11px;
            font-weight: 900;
            padding: 0 7px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .status::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #22c55e;
        }

        .status.closed {
            color: #dc2626;
        }

        .status.closed::before {
            background: #dc2626;
        }

        .session-message {
            color: #73737c;
            font-size: 12px;
            font-weight: 650;
            line-height: 1.45;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .chat-main {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .chat-header {
            padding: 20px 24px;
            background: #ffffff;
            border-bottom: 1px solid #e6e7eb;
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
        }

        .chat-header h1 {
            margin: 0;
            font-size: 22px;
            letter-spacing: -0.8px;
            font-weight: 900;
        }

        .chat-header p {
            margin: 5px 0 0;
            color: #73737c;
            font-size: 13px;
            font-weight: 700;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            height: 42px;
            border: none;
            border-radius: 999px;
            padding: 0 18px;
            font-weight: 900;
            cursor: pointer;
        }

        .btn-close {
            background: #fef3f2;
            color: #b42318;
            border: 1px solid #fecdca;
        }

        .btn-open {
            background: #ecfdf3;
            color: #067647;
            border: 1px solid #abefc6;
        }

        .chat-messages {
            flex: 1;
            padding: 24px;
            overflow-y: auto;
            background:
                radial-gradient(circle at 0% 0%, rgba(37,99,235,.05), transparent 32%),
                #ffffff;
        }

        .message-row {
            display: flex;
            margin-bottom: 12px;
        }

        .message-row.user {
            justify-content: flex-start;
        }

        .message-row.admin {
            justify-content: flex-end;
        }

        .message {
            max-width: 70%;
            padding: 13px 15px;
            border-radius: 18px;
            font-size: 14px;
            line-height: 1.55;
            font-weight: 650;
        }

        .message.user {
            background: #f4f4f5;
            border: 1px solid #e6e7eb;
            color: #111114;
            border-bottom-left-radius: 6px;
        }

        .message.admin {
            background: #2563eb;
            color: #ffffff;
            border-bottom-right-radius: 6px;
            box-shadow: 0 14px 28px rgba(37,99,235,.18);
        }

        .reply-form {
            display: flex;
            gap: 10px;
            padding: 16px;
            background: #ffffff;
            border-top: 1px solid #e6e7eb;
        }

        .reply-form input {
            flex: 1;
            height: 50px;
            border: 1px solid #dfe0e4;
            border-radius: 999px;
            padding: 0 17px;
            outline: none;
            font-weight: 700;
        }

        .reply-form input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37,99,235,.10);
        }

        .reply-form button {
            height: 50px;
            border: none;
            border-radius: 999px;
            padding: 0 24px;
            background: #2563eb;
            color: #ffffff;
            font-weight: 900;
            cursor: pointer;
        }

        .closed-note,
        .empty-state {
            padding: 40px;
            color: #73737c;
            font-weight: 700;
        }

        .closed-note {
            background: #fef3f2;
            color: #b42318;
            border-top: 1px solid #fecdca;
        }

        @media (max-width: 850px) {
            .admin-chat {
                grid-template-columns: 1fr;
            }

            .chat-sidebar {
                max-height: 330px;
                border-right: none;
                border-bottom: 1px solid #e6e7eb;
            }

            .message {
                max-width: 86%;
            }

            .chat-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="admin-chat">

    <aside class="chat-sidebar">
        <h2>Live Chats</h2>

        <?php foreach ($sessions as $session): ?>
            <a 
                class="session-link <?= $selectedSession === $session['session_id'] ? 'active' : ''; ?>"
                href="admin-live-chat.php?session_id=<?= urlencode($session['session_id']); ?>"
            >
                <div class="session-top">
                    <div class="session-id"><?= htmlspecialchars($session['session_id']); ?></div>

                    <?php if ((int)$session['unread_count'] > 0): ?>
                        <div class="badge"><?= (int)$session['unread_count']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="status <?= $session['status'] === 'closed' ? 'closed' : ''; ?>">
                    <?= $session['status'] === 'closed' ? 'Closed' : 'Active'; ?>
                </div>

                <div class="session-message">
                    <?= htmlspecialchars($session['last_message'] ?: 'No messages yet'); ?>
                </div>
            </a>
        <?php endforeach; ?>
    </aside>

    <main class="chat-main">
        <div class="chat-header">
            <div>
                <h1>
                    <?= $selectedSession ? 'Live Chat' : 'Select a chat'; ?>
                </h1>

                <?php if ($selectedSession): ?>
                    <p><?= htmlspecialchars($selectedSession); ?></p>
                <?php else: ?>
                    <p>Choose a conversation from the left side.</p>
                <?php endif; ?>
            </div>

            <?php if ($currentSession): ?>
                <div class="header-actions">
                    <?php if ($currentSession['status'] === 'active'): ?>
                        <form method="POST">
                            <button class="btn btn-close" name="close_chat" type="submit">
                                Close chat
                            </button>
                        </form>
                    <?php else: ?>
                        <form method="POST">
                            <button class="btn btn-open" name="reopen_chat" type="submit">
                                Reopen chat
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($selectedSession && $currentSession): ?>
            <div class="chat-messages" id="chatMessages">
                <?php foreach ($messages as $msg): ?>
                    <div class="message-row <?= htmlspecialchars($msg['sender']); ?>">
                        <div class="message <?= htmlspecialchars($msg['sender']); ?>">
                            <?= nl2br(htmlspecialchars($msg['message'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($currentSession['status'] === 'active'): ?>
                <form method="POST" class="reply-form">
                    <input 
                        type="text" 
                        name="reply_message" 
                        placeholder="Write your reply..." 
                        autocomplete="off"
                        required
                    >
                    <button type="submit">Send</button>
                </form>
            <?php else: ?>
                <div class="closed-note">
                    This chat is closed. User cannot send new messages until you reopen it.
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="empty-state">
                Select a conversation from the left side.
            </div>
        <?php endif; ?>
    </main>

</div>

<script>
const chatMessages = document.getElementById('chatMessages');

if (chatMessages) {
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

setTimeout(function () {
    const url = new URL(window.location.href);
    if (url.searchParams.get('session_id')) {
        window.location.reload();
    }
}, 5000);
</script>

</body>
</html>