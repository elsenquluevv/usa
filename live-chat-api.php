<?php
require_once 'config/db.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

function jsonResponse($data) {
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$rawInput = file_get_contents('php://input');
$jsonInput = json_decode($rawInput, true);

if (!is_array($jsonInput)) {
    $jsonInput = [];
}

$action = $_POST['action']
    ?? $_GET['action']
    ?? $jsonInput['action']
    ?? '';

$sessionId = $_POST['session_id']
    ?? $_GET['session_id']
    ?? $jsonInput['session_id']
    ?? $_COOKIE['uiex_live_chat_session']
    ?? '';

$sessionId = trim($sessionId);

if ($sessionId === '') {
    jsonResponse([
        'status' => 'error',
        'message' => 'Session ID missing'
    ]);
}

$sessionId = preg_replace('/[^a-zA-Z0-9_\-]/', '', $sessionId);

if ($sessionId === '') {
    jsonResponse([
        'status' => 'error',
        'message' => 'Invalid session ID'
    ]);
}

setcookie('uiex_live_chat_session', $sessionId, time() + (86400 * 30), '/', '', false, true);

try {
    $checkSession = $pdo->prepare("
        SELECT session_id, status 
        FROM live_chat_sessions 
        WHERE session_id = :session_id 
        LIMIT 1
    ");

    $checkSession->execute([
        ':session_id' => $sessionId
    ]);

    $session = $checkSession->fetch(PDO::FETCH_ASSOC);

    if (!$session) {
        $createSession = $pdo->prepare("
            INSERT INTO live_chat_sessions 
            (session_id, status, created_at, updated_at)
            VALUES 
            (:session_id, 'active', NOW(), NOW())
        ");

        $createSession->execute([
            ':session_id' => $sessionId
        ]);

        $session = [
            'session_id' => $sessionId,
            'status' => 'active'
        ];
    }

    if ($action === 'send') {
        if ($session['status'] === 'closed') {
            jsonResponse([
                'status' => 'closed',
                'message' => 'This chat has been closed by support.'
            ]);
        }

        $message = $_POST['message']
            ?? $jsonInput['message']
            ?? '';

        $message = trim($message);

        if ($message === '') {
            jsonResponse([
                'status' => 'error',
                'message' => 'Message is empty'
            ]);
        }

        if (mb_strlen($message, 'UTF-8') > 2000) {
            jsonResponse([
                'status' => 'error',
                'message' => 'Message is too long'
            ]);
        }

        $stmt = $pdo->prepare("
            INSERT INTO live_chat_messages 
            (session_id, sender, message, is_read, created_at)
            VALUES 
            (:session_id, 'user', :message, 0, NOW())
        ");

        $stmt->execute([
            ':session_id' => $sessionId,
            ':message' => $message
        ]);

        $updateSession = $pdo->prepare("
            UPDATE live_chat_sessions 
            SET updated_at = NOW()
            WHERE session_id = :session_id
        ");

        $updateSession->execute([
            ':session_id' => $sessionId
        ]);

        jsonResponse([
            'status' => 'success',
            'message_id' => $pdo->lastInsertId(),
            'session_id' => $sessionId
        ]);
    }

    if ($action === 'fetch') {
        $stmt = $pdo->prepare("
            SELECT id, sender, message, created_at
            FROM live_chat_messages
            WHERE session_id = :session_id
            ORDER BY id ASC
        ");

        $stmt->execute([
            ':session_id' => $sessionId
        ]);

        jsonResponse([
            'status' => 'success',
            'session_id' => $sessionId,
            'chat_status' => $session['status'],
            'messages' => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ]);
    }

    jsonResponse([
        'status' => 'error',
        'message' => 'Invalid action'
    ]);

} catch (PDOException $e) {
    jsonResponse([
        'status' => 'error',
        'message' => 'Database error',
        'detail' => $e->getMessage()
    ]);
}