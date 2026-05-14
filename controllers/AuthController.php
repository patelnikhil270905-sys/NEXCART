<?php
// controllers/AuthController.php

class AuthController extends Controller {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];

            if ($this->checkToken($_POST['csrf_token'])) {
                $userModel = $this->model('User');
                $user = $userModel->login($email, $password);

                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    session_regenerate_id(true);

                    if ($user['role'] == 'admin') {
                        $this->redirect('/admin/dashboard');
                    } else {
                        $this->redirect('/home');
                    }
                } else {
                    $error = "Invalid email or password";
                    $this->view('auth/login', ['error' => $error]);
                }
            } else {
                $error = "CSRF Token Validation Failed";
                $this->view('auth/login', ['error' => $error]);
            }
        } else {
            $this->view('auth/login');
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'name' => htmlspecialchars($_POST['name']),
                'email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
                'password' => $_POST['password']
            ];

            if ($this->checkToken($_POST['csrf_token'])) {
                $userModel = $this->model('User');
                
                if ($userModel->findByEmail($data['email'])) {
                    $error = "Email already exists";
                    $this->view('auth/register', ['error' => $error]);
                    return;
                }

                if ($userModel->register($data)) {
                    $_SESSION['success_message'] = "Registration successful! Please login.";
                    $this->redirect('/auth/login');
                } else {
                    $error = "Registration failed";
                    $this->view('auth/register', ['error' => $error]);
                }
            }
        } else {
            $this->view('auth/register');
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        $this->redirect('/home');
    }
}
?>
