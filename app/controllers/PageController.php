<?php
namespace Controllers;

use Core\Controller;

/**
 * Static Pages Controller
 */
class PageController extends Controller
{
    /**
     * About Us page
     */
    public function about()
    {
        $data = ['title' => 'About Us'];
        $this->render('pages/about', $data);
    }

    /**
     * Contact Us page
     */
    public function contact()
    {
        $data = ['title' => 'Contact Us'];
        $this->render('pages/contact', $data);
    }

    /**
     * Shipping Info page
     */
    public function shipping()
    {
        $data = ['title' => 'Shipping Information'];
        $this->render('pages/shipping', $data);
    }

    /**
     * Returns Policy page
     */
    public function returns()
    {
        $data = ['title' => 'Returns & Refunds'];
        $this->render('pages/returns', $data);
    }

    /**
     * Privacy Policy page
     */
    public function privacy()
    {
        $data = ['title' => 'Privacy Policy'];
        $this->render('pages/privacy', $data);
    }

    /**
     * Terms & Conditions page
     */
    public function terms()
    {
        $data = ['title' => 'Terms & Conditions'];
        $this->render('pages/terms', $data);
    }

    /**
     * Process contact form
     */
    public function submitContact()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/contact');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        $errors = [];

        if (empty($name)) {
            $errors[] = 'Name is required';
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required';
        }
        if (empty($subject)) {
            $errors[] = 'Subject is required';
        }
        if (empty($message)) {
            $errors[] = 'Message is required';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['form_data'] = $_POST;
            $this->redirect('/contact');
            return;
        }

        // Here you would typically send an email or save to database
        // For now, just show success message

        $_SESSION['success'] = 'Thank you for contacting us! We will get back to you soon.';
        $this->redirect('/contact');
    }
}
