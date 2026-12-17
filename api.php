<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';

$allowedCategories = ['food', 'transport', 'entertainment', 'bills', 'other'];

function sendJson(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

try {
    if ($method === 'GET') {
        $stmt = $pdo->query(
            "SELECT id, description, amount, category, expense_date AS date, UNIX_TIMESTAMP(created_at) * 1000 AS createdAt
             FROM expenses
             ORDER BY expense_date DESC, id DESC"
        );
        $rows = $stmt->fetchAll();

        foreach ($rows as &$row) {
            $row['id'] = (int) $row['id'];
            $row['amount'] = (float) $row['amount'];
            $row['createdAt'] = (int) $row['createdAt'];
        }
        unset($row);

        sendJson(['success' => true, 'expenses' => $rows]);
    }

    $rawBody = file_get_contents('php://input');
    $input = json_decode($rawBody ?: '{}', true);
    if (!is_array($input)) {
        $input = [];
    }

    if ($method === 'POST' && $action === 'add') {
        $description = trim((string) ($input['description'] ?? ''));
        $amount      = isset($input['amount']) ? (float) $input['amount'] : 0.0;
        $category    = (string) ($input['category'] ?? 'other');
        $date        = trim((string) ($input['date'] ?? ''));

        if ($amount <= 0) {
            sendJson(['success' => false, 'error' => 'Amount must be greater than ₱0.00.'], 422);
        }

        if (!in_array($category, $allowedCategories, true)) {
            $category = 'other';
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            sendJson(['success' => false, 'error' => 'Invalid transaction date.'], 422);
        }

        if (mb_strlen($description) > 100) {
            $description = mb_substr($description, 0, 100);
        }

        $roundedAmount = round($amount, 2);

        $stmt = $pdo->prepare(
            "INSERT INTO expenses (description, amount, category, expense_date)
             VALUES (:description, :amount, :category, :expense_date)"
        );
        $stmt->execute([
            ':description'  => $description,
            ':amount'       => $roundedAmount,
            ':category'     => $category,
            ':expense_date' => $date,
        ]);

        $newId = (int) $pdo->lastInsertId();

        sendJson([
            'success' => true,
            'expense' => [
                'id'          => $newId,
                'description' => $description,
                'amount'      => $roundedAmount,
                'category'    => $category,
                'date'        => $date,
                'createdAt'   => (int) (microtime(true) * 1000),
            ]
        ], 201);
    }

    if ($method === 'POST' && $action === 'seed') {
        $today = trim((string) ($input['date'] ?? date('Y-m-d')));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $today)) {
            $today = date('Y-m-d');
        }

        $samples = [
            ['Family Supermarket Groceries', 2450.75, 'food', $today],
            ['Monthly Electricity & Water Bill', 3280.00, 'bills', $today],
            ['Fuel Refill & Fare', 650.00, 'transport', $today],
            ['Family Snacks & Movie Night', 890.50, 'entertainment', $today],
            ['Household & Cleaning Supplies', 540.00, 'other', $today],
        ];

        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            "INSERT INTO expenses (description, amount, category, expense_date)
             VALUES (:description, :amount, :category, :expense_date)"
        );

        $firstInsertedId = null;
        foreach ($samples as $item) {
            $stmt->execute([
                ':description'  => $item[0],
                ':amount'       => $item[1],
                ':category'     => $item[2],
                ':expense_date' => $item[3],
            ]);
            if ($firstInsertedId === null) {
                $firstInsertedId = (int) $pdo->lastInsertId();
            }
        }
        $pdo->commit();

        sendJson([
            'success'         => true,
            'firstInsertedId' => $firstInsertedId
        ], 201);
    }

    if ($method === 'POST' && $action === 'delete') {
        $id = isset($input['id']) ? (int) $input['id'] : 0;
        if ($id <= 0) {
            sendJson(['success' => false, 'error' => 'Invalid expense ID.'], 422);
        }

        $stmt = $pdo->prepare("DELETE FROM expenses WHERE id = :id");
        $stmt->execute([':id' => $id]);

        sendJson(['success' => true]);
    }

    if ($method === 'POST' && $action === 'clear') {
        $pdo->exec("DELETE FROM expenses");
        sendJson(['success' => true]);
    }

    sendJson(['success' => false, 'error' => 'Unsupported endpoint or method.'], 400);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    sendJson(['success' => false, 'error' => 'Server error: ' . $e->getMessage()], 500);
}
