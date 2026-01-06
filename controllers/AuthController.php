<?php
/**
 * Authentication Controller
 * Handles login, registration, and logout
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Show login form
     */
    public function showLogin(): void
    {
        // Redirect if already logged in
        if (Auth::check()) {
            redirect(Auth::dashboardUrl());
        }

        $this->view('auth/login', [
            'errors' => []
        ]);
    }

    /**
     * Handle login form submission
     */
    public function login(): void
    {
        // Redirect if already logged in
        if (Auth::check()) {
            redirect(Auth::dashboardUrl());
        }

        // Validate CSRF
        if (!$this->verifyCsrf()) {
            flash('Invalid security token. Please try again.', 'error');
            redirect(url('login'));
        }

        $email = sanitize($this->input('email', ''));
        $password = $this->input('password', '');

        // Store old input
        flashOldInput(['email' => $email]);

        // Validate input
        $errors = $this->validate([
            'email' => $email,
            'password' => $password
        ], [
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        if (!empty($errors)) {
            $this->view('auth/login', ['errors' => $errors]);
            return;
        }

        // Attempt login
        if (Auth::attempt($email, $password)) {
            clearOldInput();
            
            // Check for intended URL
            $intendedUrl = $_SESSION['intended_url'] ?? null;
            unset($_SESSION['intended_url']);
            
            flash('Welcome back, ' . Auth::name() . '!', 'success');
            redirect($intendedUrl ?: Auth::dashboardUrl());
        }

        // Login failed
        $this->view('auth/login', [
            'errors' => ['Invalid email or password.']
        ]);
    }

    /**
     * Show registration form
     */
    public function showRegister(): void
    {
        // Redirect if already logged in
        if (Auth::check()) {
            redirect(Auth::dashboardUrl());
        }

        $this->view('auth/register', [
            'errors' => []
        ]);
    }

    /**
     * Handle registration form submission
     */
    public function register(): void
    {
        // Redirect if already logged in
        if (Auth::check()) {
            redirect(Auth::dashboardUrl());
        }

        // Validate CSRF
        if (!$this->verifyCsrf()) {
            flash('Invalid security token. Please try again.', 'error');
            redirect(url('register'));
        }

        $data = [
            'role' => sanitize($this->input('role', '')),
            'name' => sanitize($this->input('name', '')),
            'email' => sanitize($this->input('email', '')),
            'phone' => sanitize($this->input('phone', '')),
            'password' => $this->input('password', ''),
            'password_confirmation' => $this->input('password_confirmation', '')
        ];

        // Store old input (except password)
        flashOldInput([
            'role' => $data['role'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone']
        ]);

        // Validate role (only tutor and student can register)
        if (!in_array($data['role'], [ROLE_TUTOR, ROLE_STUDENT])) {
            $this->view('auth/register', [
                'errors' => ['Please select a valid role.']
            ]);
            return;
        }

        // Validate input
        $errors = $this->validate($data, [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        if (!empty($errors)) {
            $this->view('auth/register', ['errors' => $errors]);
            return;
        }

        // Create user
        try {
            $userId = $this->userModel->create([
                'role' => $data['role'],
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Auth::hashPassword($data['password']),
                'status' => STATUS_ACTIVE
            ]);

            if ($userId) {
                clearOldInput();
                flash('Registration successful! Please login to continue.', 'success');
                redirect(url('login'));
            }
        } catch (Exception $e) {
            error_log('Registration Error: ' . $e->getMessage());
        }

        // Registration failed
        $this->view('auth/register', [
            'errors' => ['Registration failed. Please try again.']
        ]);
    }

    /**
     * Handle logout
     */
    public function logout(): void
    {
        Auth::logout();
        flash('You have been logged out successfully.', 'success');
        redirect(url('login'));
    }
}
