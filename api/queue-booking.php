<?php
// api/queue-booking.php
// Public endpoint untuk pelanggan booking antrian (tanpa login)
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function respond(bool $ok, string $msg, $data = null, int $code = 200): void {
    http_response_code($code);
    echo json_encode([
        'success'   => $ok,
        'message'   => $msg,
        'data'      => $data,
        'timestamp' => date('Y-m-d H:i:s'),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db     = Database::getConnection();
    $method = $_SERVER['REQUEST_METHOD'];
    $action = $_GET['action'] ?? '';

    if ($method === 'GET') {

        if ($action === 'status' && isset($_GET['queue_id'])) {
            $qid  = (int)$_GET['queue_id'];
            $stmt = $db->prepare("
                SELECT q.id, q.queue_number, q.customer_name, q.status,
                       q.call_event_id, q.created_at,
                       b.name as barber_name, s.name as service_name
                FROM queue q
                LEFT JOIN barbers b ON q.barber_id = b.id
                LEFT JOIN services s ON q.service_id = s.id
                WHERE q.id = ?
            ");
            $stmt->execute([$qid]);
            $myQueue = $stmt->fetch();
            if (!$myQueue) respond(false, 'Data antrian tidak ditemukan.', null, 404);

            $stmtBefore = $db->prepare("
                SELECT COUNT(*) FROM queue
                WHERE DATE(created_at) = CURDATE()
                  AND status = 'waiting'
                  AND queue_number < ?
            ");
            $stmtBefore->execute([$myQueue['queue_number']]);
            $ahead = (int)$stmtBefore->fetchColumn();

            $stmtServing = $db->prepare("
                SELECT q.queue_number, q.customer_name, b.name as barber_name
                FROM queue q
                LEFT JOIN barbers b ON q.barber_id = b.id
                WHERE DATE(q.created_at) = CURDATE() AND q.status = 'serving'
                ORDER BY q.queue_number ASC
            ");
            $stmtServing->execute();
            $serving = $stmtServing->fetchAll();

            respond(true, 'OK', [
                'my_queue' => $myQueue,
                'ahead'    => $ahead,
                'serving'  => $serving,
            ]);
        }

        $stmtSvc = $db->query("SELECT id, name, price FROM services WHERE is_active = 1 ORDER BY name ASC");
        $services = $stmtSvc->fetchAll();

        $stmtBarb = $db->query("SELECT id, name FROM barbers WHERE status = 'active' ORDER BY name ASC");
        $barbers = $stmtBarb->fetchAll();

        $stmtStats = $db->prepare("
            SELECT
                COALESCE(SUM(status = 'waiting'),0) as waiting,
                COALESCE(SUM(status = 'serving'),0) as serving,
                COALESCE(SUM(status = 'done'),0)    as done
            FROM queue
            WHERE DATE(created_at) = CURDATE()
        ");
        $stmtStats->execute();
        $stats = $stmtStats->fetch();

        respond(true, 'OK', [
            'services' => $services,
            'barbers'  => $barbers,
            'stats'    => $stats,
        ]);
    }

    if ($method === 'POST') {
        $input       = json_decode(file_get_contents('php://input'), true) ?? [];
        $custName    = trim($input['customer_name'] ?? '');
        $barberId    = !empty($input['barber_id'])  ? (int)$input['barber_id']  : null;
        $serviceId   = !empty($input['service_id']) ? (int)$input['service_id'] : null;
        $serviceNote = trim($input['service_note'] ?? '');

        if (empty($custName)) {
            respond(false, 'Nama pelanggan wajib diisi.', null, 422);
        }

        if (empty($serviceNote) && $serviceId) {
            $stmtS = $db->prepare("SELECT name FROM services WHERE id = ? AND is_active = 1");
            $stmtS->execute([$serviceId]);
            $serviceNote = $stmtS->fetchColumn() ?: '';
        }

        if ($barberId) {
            $chk = $db->prepare("SELECT id FROM barbers WHERE id = ? AND status = 'active'");
            $chk->execute([$barberId]);
            if (!$chk->fetchColumn()) respond(false, 'Kapster tidak ditemukan atau tidak aktif.', null, 422);
        }
        if ($serviceId) {
            $chk = $db->prepare("SELECT id FROM services WHERE id = ? AND is_active = 1");
            $chk->execute([$serviceId]);
            if (!$chk->fetchColumn()) respond(false, 'Layanan tidak ditemukan.', null, 422);
        }

        $stmtNum = $db->prepare("SELECT COUNT(*) FROM queue WHERE DATE(created_at) = CURDATE()");
        $stmtNum->execute();
        $queueNum = (int)$stmtNum->fetchColumn() + 1;

        $stmt = $db->prepare("
            INSERT INTO queue (queue_number, customer_name, barber_id, service_id, service_note, status)
            VALUES (?, ?, ?, ?, ?, 'waiting')
        ");
        $stmt->execute([$queueNum, $custName, $barberId, $serviceId, $serviceNote]);
        $newId = (int)$db->lastInsertId();

        $stmtAhead = $db->prepare("
            SELECT COUNT(*) FROM queue
            WHERE DATE(created_at) = CURDATE()
              AND status = 'waiting'
              AND queue_number < ?
        ");
        $stmtAhead->execute([$queueNum]);
        $ahead = (int)$stmtAhead->fetchColumn();

        respond(true, 'Antrian berhasil didaftarkan!', [
            'id'            => $newId,
            'queue_number'  => $queueNum,
            'customer_name' => $custName,
            'ahead'         => $ahead,
            'service_note'  => $serviceNote,
        ], 201);
    }

    respond(false, 'Metode tidak didukung.', null, 405);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
