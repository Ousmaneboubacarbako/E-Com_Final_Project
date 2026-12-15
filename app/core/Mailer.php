<?php
/*
 * AI Contribution: 60%
 * Independent Contribution: 40%
 *
 * AI-assisted sections:
 * - The password-reset mail sender and its configuration checks.
 * - Selected shared database and request-flow infrastructure.
 *
 * Independently developed:
 * - The decision to use the host's PHP mail transport and the deployment
 *   constraints for sender configuration.
 * - Review and testing of the implementation.
 *
 */
namespace Core;

/**
 * Sends account emails through the server's configured PHP mail transport.
 */
class Mailer
{
    public function isConfigured()
    {
        if (!function_exists('mail')) {
            return false;
        }

        $baseUrlScheme = \defined('BASE_URL') ? parse_url(BASE_URL, PHP_URL_SCHEME) : null;
        $config = $this->loadConfig();
        $fromAddress = $config['from_address'] ?? '';
        $fromName = $config['from_name'] ?? '';

        return \is_string($baseUrlScheme) &&
            strtolower($baseUrlScheme) === 'https' &&
            \is_string($fromAddress) &&
            filter_var($fromAddress, FILTER_VALIDATE_EMAIL) !== false &&
            stripos($fromAddress, 'example.') === false &&
            \is_string($fromName) &&
            preg_match('/\A[A-Za-z0-9 ._-]{1,80}\z/', $fromName) === 1;
    }

    public function sendPasswordReset($recipient, $resetUrl)
    {
        $resetUrlScheme = \is_string($resetUrl) ? parse_url($resetUrl, PHP_URL_SCHEME) : null;
        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL) ||
            !\is_string($resetUrlScheme) ||
            strtolower($resetUrlScheme) !== 'https' ||
            !$this->isConfigured()) {
            error_log('Password reset email could not be sent: mail configuration is invalid.');
            return false;
        }

        $config = $this->loadConfig();
        $fromAddress = $config['from_address'];
        $fromName = $config['from_name'];
        $subject = 'Reset your II-Tech Accessories password';
        $body = "A request was received to reset your password.\n\n"
            . "Use the link below within 30 minutes to choose a new password:\n"
            . $resetUrl . "\n\n"
            . "If you did not request this, you can ignore this email.";
        $headers = [
            'From: ' . $fromName . ' <' . $fromAddress . '>',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8'
        ];

        $sent = mail($recipient, $subject, $body, implode("\r\n", $headers));
        if (!$sent) {
            error_log('Password reset email could not be sent by the configured PHP mail transport.');
        }

        return $sent;
    }

    private function loadConfig()
    {
        $configPath = APP_PATH . '/config/mail.php';
        if (!is_file($configPath)) {
            return [];
        }

        $config = include $configPath;
        return \is_array($config) ? $config : [];
    }
}
