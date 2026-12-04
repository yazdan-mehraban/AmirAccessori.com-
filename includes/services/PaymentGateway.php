<?php
declare(strict_types=1);

interface StorePaymentGateway
{
    /** @return array{ok:bool,ref:string,redirect_url:string,message:string} */
    public function initiate(string $orderCode, int $userId, int $amount, string $callbackUrl): array;

    /** @return array{ok:bool,status:string,ref:string,order_code:string,amount:int,message:string} */
    public function verify(string $ref, array $payload = []): array;
}

final class SimulatedPaymentGateway implements StorePaymentGateway
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function initiate(string $orderCode, int $userId, int $amount, string $callbackUrl): array
    {
        $ref = 'SIM-' . strtoupper(bin2hex(random_bytes(6)));
        $now = date('Y-m-d H:i:s');
        $status = 'initiated';
        $provider = 'simulated';

        $stmt = mysqli_prepare(
            $this->db,
            'INSERT INTO payment_transactions (order_code, user_id, amount, provider, provider_ref, status, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        if (!$stmt) {
            return ['ok' => false, 'ref' => '', 'redirect_url' => '', 'message' => 'db prepare failed'];
        }
        mysqli_stmt_bind_param($stmt, 'siissss', $orderCode, $userId, $amount, $provider, $ref, $status, $now);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        if (!$ok) {
            return ['ok' => false, 'ref' => '', 'redirect_url' => '', 'message' => 'db insert failed'];
        }

        store_payment_log('initiate', ['ref' => $ref, 'order' => $orderCode, 'amount' => $amount]);

        $redirect = 'payment-gateway.php?ref=' . urlencode($ref) . '&callback=' . urlencode($callbackUrl);
        return ['ok' => true, 'ref' => $ref, 'redirect_url' => $redirect, 'message' => 'simulated checkout ready'];
    }

    public function verify(string $ref, array $payload = []): array
    {
        $stmt = mysqli_prepare(
            $this->db,
            'SELECT id, order_code, user_id, amount, status, provider_ref FROM payment_transactions WHERE provider_ref = ? LIMIT 1'
        );
        mysqli_stmt_bind_param($stmt, 's', $ref);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if (!$row) {
            return ['ok' => false, 'status' => 'not_found', 'ref' => $ref, 'order_code' => '', 'amount' => 0, 'message' => 'unknown ref'];
        }

        $outcome = (string) ($payload['outcome'] ?? '');
        if (!in_array($outcome, ['success', 'failed', 'cancelled'], true)) {
            return [
                'ok' => false,
                'status' => (string) $row['status'],
                'ref' => $ref,
                'order_code' => (string) $row['order_code'],
                'amount' => (int) $row['amount'],
                'message' => 'missing simulated outcome',
            ];
        }

        // Idempotent: already verified
        if (in_array((string) $row['status'], ['paid', 'failed', 'cancelled'], true)) {
            return [
                'ok' => (string) $row['status'] === 'paid',
                'status' => (string) $row['status'],
                'ref' => $ref,
                'order_code' => (string) $row['order_code'],
                'amount' => (int) $row['amount'],
                'message' => 'already finalized',
            ];
        }

        $map = [
            'success' => 'paid',
            'failed' => 'failed',
            'cancelled' => 'cancelled',
        ];
        $newStatus = $map[$outcome];
        $now = date('Y-m-d H:i:s');
        $upd = mysqli_prepare(
            $this->db,
            'UPDATE payment_transactions SET status = ?, verified_at = ? WHERE provider_ref = ? AND status = ?'
        );
        $from = (string) $row['status'];
        mysqli_stmt_bind_param($upd, 'ssss', $newStatus, $now, $ref, $from);
        mysqli_stmt_execute($upd);
        mysqli_stmt_close($upd);

        store_payment_log('verify', ['ref' => $ref, 'outcome' => $outcome, 'status' => $newStatus]);

        return [
            'ok' => $newStatus === 'paid',
            'status' => $newStatus,
            'ref' => $ref,
            'order_code' => (string) $row['order_code'],
            'amount' => (int) $row['amount'],
            'message' => 'simulated ' . $outcome,
        ];
    }
}

function store_payment_log(string $event, array $context = []): void
{
    $dir = dirname(STORE_PAYMENT_LOG);
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $line = date('c') . ' [' . $event . '] ' . json_encode($context, JSON_UNESCAPED_UNICODE) . PHP_EOL;
    @file_put_contents(STORE_PAYMENT_LOG, $line, FILE_APPEND | LOCK_EX);
}

function store_payment_gateway(mysqli $db): StorePaymentGateway
{
    // Future: switch on STORE_PAYMENT_DRIVER to real providers.
    return new SimulatedPaymentGateway($db);
}
