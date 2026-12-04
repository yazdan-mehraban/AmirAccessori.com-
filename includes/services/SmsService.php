<?php
declare(strict_types=1);

interface StoreSmsService
{
    /** @return array{ok:bool,provider:string,simulated:bool,message:string,code?:string} */
    public function sendOtp(string $phone, string $code, string $purpose = 'login'): array;

    /** @return array{ok:bool,provider:string,simulated:bool,message:string} */
    public function sendMessage(string $phone, string $body, string $template = 'generic'): array;
}

final class SimulatedSmsService implements StoreSmsService
{
    public function sendOtp(string $phone, string $code, string $purpose = 'login'): array
    {
        if (!$this->isValidPhone($phone)) {
            return ['ok' => false, 'provider' => 'simulated', 'simulated' => true, 'message' => 'invalid phone'];
        }
        $body = "کد تایید امیر اکسسوری ({$purpose}): {$code}";
        $this->log($phone, $body, $purpose, true);
        return [
            'ok' => true,
            'provider' => 'simulated',
            'simulated' => true,
            'message' => 'OTP logged locally (not sent to carrier)',
            'code' => $code, // exposed only by simulator for local QA
        ];
    }

    public function sendMessage(string $phone, string $body, string $template = 'generic'): array
    {
        if (!$this->isValidPhone($phone)) {
            return ['ok' => false, 'provider' => 'simulated', 'simulated' => true, 'message' => 'invalid phone'];
        }
        $this->log($phone, $body, $template, true);
        return [
            'ok' => true,
            'provider' => 'simulated',
            'simulated' => true,
            'message' => 'message logged locally (not sent to carrier)',
        ];
    }

    private function isValidPhone(string $phone): bool
    {
        return (bool) preg_match('/^09\d{9}$/', $phone);
    }

    private function log(string $phone, string $body, string $template, bool $simulated): void
    {
        $dir = dirname(STORE_SMS_LOG);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $line = date('c') . ' phone=' . $phone
            . ' template=' . $template
            . ' simulated=' . ($simulated ? '1' : '0')
            . ' body=' . str_replace(["\r", "\n"], ' ', $body)
            . PHP_EOL;
        @file_put_contents(STORE_SMS_LOG, $line, FILE_APPEND | LOCK_EX);
    }
}

function store_sms_service(): StoreSmsService
{
    // Future: switch on STORE_SMS_DRIVER to Kavenegar/etc.
    return new SimulatedSmsService();
}

/**
 * Issue a short-lived OTP into the session and dispatch via SMS adapter.
 *
 * @return array{ok:bool,simulated:bool,hint:?string,message:string}
 */
function store_issue_login_otp(string $phone): array
{
    $phone = trim($phone);
    if (!preg_match('/^09\d{9}$/', $phone)) {
        return ['ok' => false, 'simulated' => true, 'hint' => null, 'message' => 'شماره موبایل نامعتبر است.'];
    }

    $code = (string) random_int(10000, 99999);
    $_SESSION['otp_phone'] = $phone;
    $_SESSION['otp_code'] = $code;
    $_SESSION['otp_expires'] = time() + 300;
    $_SESSION['otp_attempts'] = 0;

    $result = store_sms_service()->sendOtp($phone, $code, 'login');
    $hint = !empty($result['simulated']) ? $code : null;

    return [
        'ok' => (bool) $result['ok'],
        'simulated' => !empty($result['simulated']),
        'hint' => $hint,
        'message' => $result['ok']
            ? 'کد تایید ارسال شد.'
            : 'ارسال کد ممکن نشد.',
    ];
}

function store_verify_login_otp(string $phone, string $code): bool
{
    $phone = trim($phone);
    $code = trim($code);
    if (($phone === '') || ($code === '')) {
        return false;
    }
    if (empty($_SESSION['otp_phone']) || empty($_SESSION['otp_code']) || empty($_SESSION['otp_expires'])) {
        return false;
    }
    if ((string) $_SESSION['otp_phone'] !== $phone) {
        return false;
    }
    if (time() > (int) $_SESSION['otp_expires']) {
        return false;
    }
    $attempts = (int) ($_SESSION['otp_attempts'] ?? 0);
    if ($attempts >= 8) {
        return false;
    }
    $_SESSION['otp_attempts'] = $attempts + 1;

    if (!hash_equals((string) $_SESSION['otp_code'], $code)) {
        return false;
    }

    unset($_SESSION['otp_phone'], $_SESSION['otp_code'], $_SESSION['otp_expires'], $_SESSION['otp_attempts']);
    return true;
}
