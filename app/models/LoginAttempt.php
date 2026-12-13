<?php
namespace Models;

use Core\Model;

/**
 * Persistent login rate-limit tracking.
 */
class LoginAttempt extends Model
{
    protected $table = 'auth_login_attempts';

    private const WINDOW_MINUTES = 15;
    private const EMAIL_ATTEMPT_LIMIT = 5;
    private const IP_ATTEMPT_LIMIT = 20;

    public function isRateLimited($email, $ipAddress)
    {
        $emailHash = $this->hashEmail($email);
        $ipHash = hash('sha256', $ipAddress);

        $emailAttempts = $this->countRecentAttempts('email_hash', $emailHash);
        if ($emailAttempts >= self::EMAIL_ATTEMPT_LIMIT) {
            return true;
        }

        return $this->countRecentAttempts('ip_hash', $ipHash) >= self::IP_ATTEMPT_LIMIT;
    }

    public function recordFailure($email, $ipAddress)
    {
        $table = $this->tableName();
        $this->db->query(
            "DELETE FROM {$table}
             WHERE attempted_at < DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 1 DAY)"
        );
        $this->db->query(
            "INSERT INTO {$table} (email_hash, ip_hash)
             VALUES (?, ?)",
            [$this->hashEmail($email), hash('sha256', $ipAddress)]
        );
    }

    public function clearForEmail($email)
    {
        $table = $this->tableName();
        $this->db->query(
            "DELETE FROM {$table} WHERE email_hash = ?",
            [$this->hashEmail($email)]
        );
    }

    private function countRecentAttempts($column, $hash)
    {
        $table = $this->tableName();
        $allowedColumns = ['email_hash', 'ip_hash'];
        if (!\in_array($column, $allowedColumns, true)) {
            throw new \InvalidArgumentException('Unsupported login attempt identifier.');
        }

        $result = $this->db->fetch(
            "SELECT COUNT(*) AS attempt_count
             FROM {$table}
             WHERE {$column} = ?
               AND attempted_at >= DATE_SUB(CURRENT_TIMESTAMP, INTERVAL " . self::WINDOW_MINUTES . " MINUTE)",
            [$hash]
        );

        return (int)($result['attempt_count'] ?? 0);
    }

    private function hashEmail($email)
    {
        return hash('sha256', strtolower(trim($email)));
    }
}
