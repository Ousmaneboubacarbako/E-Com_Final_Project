<?php
/*
 * AI Contribution: 50%
 * Independent Contribution: 50%
 *
 * AI-assisted sections:
 * - Password-reset token storage, expiry, single-use handling, request
 *   limiting, and password-update persistence.
 * - Selected database access and prefix-aware query changes.
 *
 * Independently developed:
 * - The requirement for password recovery and the application's data and
 *   deployment constraints.
 * - Review and testing of the resulting behavior.
 *
 * These are approximate folder-level estimates, not line-count measurements.
 */
namespace Models;

use Core\Model;

/**
 * Stores hashed, one-time password reset tokens and request-rate data.
 */
class PasswordReset extends Model
{
    protected $table = 'password_resets';

    private const EMAIL_LIMIT = 3;
    private const IP_LIMIT = 10;

    public function isRateLimited($email, $ipAddress)
    {
        $table = $this->tableName();
        $this->db->query(
            "DELETE FROM {$table}
             WHERE created_at < DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 1 DAY)"
        );

        $emailHash = $this->hash($email);
        $ipHash = $this->hash($ipAddress);
        $emailCount = $this->countRecentRequests('email_hash', $emailHash);
        if ($emailCount >= self::EMAIL_LIMIT) {
            return true;
        }

        return $this->countRecentRequests('ip_hash', $ipHash) >= self::IP_LIMIT;
    }

    public function invalidateActiveForUser($userId)
    {
        $table = $this->tableName();
        $this->db->query(
            "UPDATE {$table}
             SET used_at = CURRENT_TIMESTAMP
             WHERE user_id = ?
               AND token_hash IS NOT NULL
               AND used_at IS NULL",
            [$userId]
        );
    }

    public function recordRequest($userId, $email, $ipAddress, $tokenHash = null)
    {
        $table = $this->tableName();
        $emailHash = $this->hash($email);
        $ipHash = $this->hash($ipAddress);

        if ($tokenHash === null) {
            return $this->db->insert(
                "INSERT INTO {$table} (user_id, email_hash, ip_hash)
                 VALUES (?, ?, ?)",
                [$userId, $emailHash, $ipHash]
            );
        }

        return $this->db->insert(
            "INSERT INTO {$table} (user_id, email_hash, ip_hash, token_hash, expires_at)
             VALUES (?, ?, ?, ?, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 MINUTE))",
            [$userId, $emailHash, $ipHash, $tokenHash]
        );
    }

    public function findValidToken($token)
    {
        if (!\is_string($token) || preg_match('/\A[a-f0-9]{64}\z/', $token) !== 1) {
            return false;
        }

        $table = $this->tableName();
        return $this->db->fetch(
            "SELECT id, user_id
             FROM {$table}
             WHERE token_hash = ?
               AND used_at IS NULL
               AND expires_at > CURRENT_TIMESTAMP
             LIMIT 1",
            [hash('sha256', $token)]
        );
    }

    public function invalidateToken($tokenHash)
    {
        $table = $this->tableName();
        $this->db->query(
            "UPDATE {$table}
             SET used_at = CURRENT_TIMESTAMP
             WHERE token_hash = ? AND used_at IS NULL",
            [$tokenHash]
        );
    }

    public function completeReset($token, $passwordHash)
    {
        if (!\is_string($token) || preg_match('/\A[a-f0-9]{64}\z/', $token) !== 1) {
            return false;
        }

        $table = $this->tableName();
        $usersTable = $this->tableName('users');
        $this->db->beginTransaction();

        try {
            $reset = $this->db->fetch(
                "SELECT id, user_id
                 FROM {$table}
                 WHERE token_hash = ?
                   AND used_at IS NULL
                   AND expires_at > CURRENT_TIMESTAMP
                 LIMIT 1
                 FOR UPDATE",
                [hash('sha256', $token)]
            );

            if (!$reset || empty($reset['user_id'])) {
                $this->db->rollback();
                return false;
            }

            $update = $this->db->query(
                "UPDATE {$usersTable} SET password = ? WHERE id = ?",
                [$passwordHash, $reset['user_id']]
            );

            if ($update->rowCount() !== 1) {
                $this->db->rollback();
                return false;
            }

            $this->db->query(
                "UPDATE {$table}
                 SET used_at = CURRENT_TIMESTAMP
                 WHERE user_id = ? AND used_at IS NULL",
                [$reset['user_id']]
            );

            $this->db->commit();
            return true;
        } catch (\Exception $exception) {
            if ($this->db->getConnection()->inTransaction()) {
                $this->db->rollback();
            }

            throw $exception;
        }
    }

    private function countRecentRequests($column, $hash)
    {
        $allowedColumns = ['email_hash', 'ip_hash'];
        if (!\in_array($column, $allowedColumns, true)) {
            throw new \InvalidArgumentException('Unsupported password reset identifier.');
        }

        $table = $this->tableName();
        $result = $this->db->fetch(
            "SELECT COUNT(*) AS request_count
             FROM {$table}
             WHERE {$column} = ?
               AND created_at >= DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 15 MINUTE)",
            [$hash]
        );

        return (int)($result['request_count'] ?? 0);
    }

    private function hash($value)
    {
        return hash('sha256', strtolower(trim($value)));
    }
}
