<?php
namespace Controllers;

use Core\Controller;
use Core\Mailer;
use Models\LoginAttempt;
use Models\PasswordReset;
use Models\User;

/**
 * Authentication Controller
 */
class AuthController extends Controller
{
    private $userModel;
    private $loginAttempts;
    private $passwordResets;
    private $mailer;

    public function __construct()
    {
        $this->userModel = new User();
        $this->loginAttempts = new LoginAttempt();
        $this->passwordResets = new PasswordReset();
        $this->mailer = new Mailer();
    }

    /**
     * Show login form
     */
    public function login()
    {
        if ($this->isAuthenticated()) {
            $this->redirect('/');
            return;
        }

        $this->render('auth/login', ['title' => 'Login']);
    }

    /**
     * Process login
     */
    public function doLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/auth/login');
            return;
        }

        $emailInput = $_POST['email'] ?? '';
        $passwordInput = $_POST['password'] ?? '';
        $email = \is_string($emailInput) ? trim($emailInput) : '';
        $password = \is_string($passwordInput) ? $passwordInput : '';
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (!\is_string($ipAddress) || $ipAddress === '') {
            $ipAddress = 'unknown';
        }

        if ($this->loginAttempts->isRateLimited($email, $ipAddress)) {
            $_SESSION['error'] = 'Too many failed sign-in attempts. Please wait 15 minutes before trying again.';
            $this->redirect('/auth/login');
            return;
        }

        if (empty($email) || empty($password)) {
            $this->loginAttempts->recordFailure($email, $ipAddress);
            $_SESSION['error'] = 'Email and password are required';
            $this->redirect('/auth/login');
            return;
        }

        $user = $this->userModel->verify($email, $password);

        if ($user) {
            $this->loginAttempts->clearForEmail($email);
            session_regenerate_id(true);
            unset($_SESSION['csrf_token']);

            $role = $user['role'] ?? 'customer';
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'name' => $user['name'],
                'role' => $role
            ];

            // Update last login
            $this->userModel->updateLastLogin($user['id']);

            $_SESSION['welcome'] = $user['name'];

            unset($_SESSION['redirect_after_login']);
            $this->redirect($role === 'admin' ? '/admin' : '/');
        } else {
            $this->loginAttempts->recordFailure($email, $ipAddress);
            $_SESSION['error'] = 'Invalid email or password';
            $this->redirect('/auth/login');
        }
    }

    /**
     * Show password reset request form
     */
    public function forgotPassword()
    {
        if ($this->isAuthenticated()) {
            $this->redirect('/');
            return;
        }

        $this->render('auth/forgot-password', ['title' => 'Forgot Password']);
    }

    /**
     * Send a one-time password reset link when the email belongs to an account
     */
    public function requestPasswordReset()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/auth/forgot-password');
            return;
        }

        $emailInput = $_POST['email'] ?? '';
        $email = \is_string($emailInput) ? trim($emailInput) : '';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Enter a valid email address.';
            $this->redirect('/auth/forgot-password');
            return;
        }

        if (!$this->mailer->isConfigured()) {
            error_log('Password reset requested but the PHP mail sender is not configured.');
            $_SESSION['error'] = 'Secure password reset email is not available yet. Please contact store support.';
            $this->redirect('/auth/forgot-password');
            return;
        }

        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (!\is_string($ipAddress) || $ipAddress === '') {
            $ipAddress = 'unknown';
        }

        if (!$this->passwordResets->isRateLimited($email, $ipAddress)) {
            $user = $this->userModel->findByEmail($email);
            $token = null;
            $tokenHash = null;

            if ($user) {
                $token = bin2hex(random_bytes(32));
                $tokenHash = hash('sha256', $token);
                $this->passwordResets->invalidateActiveForUser($user['id']);
            }

            $this->passwordResets->recordRequest(
                $user['id'] ?? null,
                $email,
                $ipAddress,
                $tokenHash
            );

            if ($user) {
                $resetUrl = BASE_URL . '/auth/reset-password?token=' . rawurlencode($token);
                if (!$this->mailer->sendPasswordReset($email, $resetUrl)) {
                    $this->passwordResets->invalidateToken($tokenHash);
                }
            }
        }

        $_SESSION['success'] = 'If an account exists for that email, reset instructions will be sent. Check your inbox and spam folder; if no email arrives, contact store support.';
        $this->redirect('/auth/forgot-password');
    }

    /**
     * Validate the emailed link and show the password form without keeping the token in the URL
     */
    public function showResetPassword()
    {
        header('Cache-Control: no-store, private');
        header('Referrer-Policy: no-referrer');

        $tokenInput = $_GET['token'] ?? '';
        if (\is_string($tokenInput) && $tokenInput !== '') {
            if ($this->passwordResets->findValidToken($tokenInput)) {
                $_SESSION['password_reset_token'] = $tokenInput;
                $this->redirect('/auth/reset-password');
                return;
            }

            unset($_SESSION['password_reset_token']);
            $this->render('auth/reset-password', [
                'title' => 'Reset Password',
                'tokenValid' => false
            ]);
            return;
        }

        $token = $_SESSION['password_reset_token'] ?? '';
        $tokenValid = \is_string($token) && (bool)$this->passwordResets->findValidToken($token);
        if (!$tokenValid) {
            unset($_SESSION['password_reset_token']);
        }

        $this->render('auth/reset-password', [
            'title' => 'Reset Password',
            'tokenValid' => $tokenValid
        ]);
    }

    /**
     * Validate and save the new password
     */
    public function resetPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/auth/reset-password');
            return;
        }

        header('Cache-Control: no-store, private');
        header('Referrer-Policy: no-referrer');

        $token = $_SESSION['password_reset_token'] ?? '';
        if (!\is_string($token) || !$this->passwordResets->findValidToken($token)) {
            unset($_SESSION['password_reset_token']);
            $this->render('auth/reset-password', [
                'title' => 'Reset Password',
                'tokenValid' => false
            ]);
            return;
        }

        $passwordInput = $_POST['password'] ?? '';
        $confirmInput = $_POST['confirm_password'] ?? '';
        $password = \is_string($passwordInput) ? $passwordInput : '';
        $confirmPassword = \is_string($confirmInput) ? $confirmInput : '';
        $errors = [];

        if (\strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        } elseif (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter.';
        } elseif (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain at least one lowercase letter.';
        } elseif (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number.';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match.';
        }

        if ($errors) {
            $this->render('auth/reset-password', [
                'title' => 'Reset Password',
                'tokenValid' => true,
                'errors' => $errors
            ]);
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        if (!$this->passwordResets->completeReset($token, $passwordHash)) {
            unset($_SESSION['password_reset_token']);
            $this->render('auth/reset-password', [
                'title' => 'Reset Password',
                'tokenValid' => false
            ]);
            return;
        }

        unset($_SESSION['password_reset_token']);
        $_SESSION['success'] = 'Your password has been reset. Please log in with your new password.';
        $this->redirect('/auth/login');
    }

    /**
     * Show registration form
     */
    public function register()
    {
        if ($this->isAuthenticated()) {
            $this->redirect('/');
            return;
        }

        $this->render('auth/register', ['title' => 'Register']);
    }

    /**
     * Process registration
     */
    public function doRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/auth/register');
            return;
        }

        $errors = [];
        
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validation
        if (empty($name)) {
            $errors[] = 'Name is required';
        }
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required';
        }
        
        // Password validation with regex
        if (empty($password)) {
            $errors[] = 'Password is required';
        } elseif (\strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters';
        } elseif (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter';
        } elseif (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain at least one lowercase letter';
        } elseif (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number';
        }
        
        // Confirm password match
        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match';
        }

        // Check if email exists
        if ($this->userModel->emailExists($email)) {
            $errors[] = 'Email already registered';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['form_data'] = $_POST;
            $this->redirect('/auth/register');
            return;
        }

        // Create user
        $userId = $this->userModel->register([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'customer'
        ]);

        if ($userId) {
            $_SESSION['success'] = 'Registration successful! Please login.';
            $this->redirect('/auth/login');
        } else {
            $_SESSION['error'] = 'Registration failed. Please try again.';
            $this->redirect('/auth/register');
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
            return;
        }

        session_destroy();
        $this->redirect('/');
    }
}
