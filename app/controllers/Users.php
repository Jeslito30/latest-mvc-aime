<?php
// app/controllers/Users.php

class Users extends Controller {

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function login() {
        $data = [
            'email' => '',
            'password' => '',
            'email_err' => '',
            'password_err' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'email_err' => '',
                'password_err' => '',
            ];

            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email.';
            }
            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter password.';
            }

            if (empty($data['email_err']) && empty($data['password_err'])) {
                $loggedInUser = $this->userModel->login($data['email'], $data['password']);

                if ($loggedInUser) {
                    if ($loggedInUser === 'admin_deactivated') {
                        $data['email_err'] = 'Your admin account has been deactivated.';
                        $this->view('users/login', $data);
                    } elseif ($loggedInUser['type'] === 'admin') {
                        $this->createAdminSession($loggedInUser['data']);
                        header('location:/admin/dashboard');
                    } else {
                        $this->createUserSession($loggedInUser['data']);
                        header('location:/tours');
                    }
                } else {
                    $data['password_err'] = 'Password or email is incorrect';
                    $this->view('users/login', $data);
                }
            }

        } else {
            $this->view('users/login', $data);
        }
    }

    public function register() {
        $data = [
            'firstname' => '',
            'lastname' => '',
            'email' => '',
            'password' => '',
            'confirm_password' => '',
            'dob' => '',
            'gender' => '',
            'nationality' => '',
            'country' => '',
            'city' => '',
            'address' => '',
            'mobile' => '',
            'firstname_err' => '',
            'lastname_err' => '',
            'email_err' => '',
            'password_err' => '',
            'confirm_password_err' => '',
            'mobile_err' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'firstname' => trim($_POST['firstname']),
                'lastname' => trim($_POST['lastname']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'dob' => trim($_POST['dob']),
                'gender' => trim($_POST['gender']),
                'nationality' => trim($_POST['nationality']),
                'country' => trim($_POST['country']),
                'city' => trim($_POST['city']),
                'address' => trim($_POST['address']),
                'mobile' => trim($_POST['mobile']),
                'firstname_err' => '',
                'lastname_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => '',
                'mobile_err' => '',
            ];

            // Validation
            if (empty($data['firstname'])) {
                $data['firstname_err'] = 'Please enter first name.';
            }
            if (empty($data['lastname'])) {
                $data['lastname_err'] = 'Please enter last name.';
            }
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email.';
            } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $data['email_err'] = 'Please enter the correct format.';
            } else {
                if ($this->userModel->findUserByEmail($data['email'])) {
                    $data['email_err'] = 'Email is already taken.';
                }
            }
            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter password.';
            } elseif (strlen($data['password']) < 6) {
                $data['password_err'] = 'Password must be at least 8 characters.';
            }
            if (empty($data['confirm_password'])) {
                $data['confirm_password_err'] = 'Please confirm password.';
            } else {
                if ($data['password'] != $data['confirm_password']) {
                    $data['confirm_password_err'] = 'Passwords do not match.';
                }
            }
            if (empty($data['mobile'])) {
                $data['mobile_err'] = 'Please enter mobile number.';
            } elseif (!preg_match('/^\d{11}$/', $data['mobile'])) {
                $data['mobile_err'] = 'Mobile number must be exactly 11 digits.';
            }


            if (empty($data['firstname_err']) && empty($data['lastname_err']) && empty($data['email_err']) && empty($data['password_err']) && empty($data['confirm_password_err']) && empty($data['mobile_err'])) {
                if ($this->userModel->register($data)) {
                    // Redirect to login
                    header('location: /users/login');
                } else {
                    die('Something went wrong.');
                }
            }
        }
        $this->view('users/register', $data);
    }
    
    public function createUserSession($user) {
        session_start();
        $_SESSION['user_id'] = $user->user_id;
        $_SESSION['email'] = $user->email;
        $_SESSION['firstname'] = $user->firstname;
    }

    public function createAdminSession($admin) {
        session_start();
        $_SESSION['admin_id'] = $admin->admin_id;
        $_SESSION['admin_username'] = $admin->username;
    }

    public function logout() {
        session_start();
        unset($_SESSION['user_id']);
        unset($_SESSION['email']);
        unset($_SESSION['firstname']);
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_username']);
        session_destroy();
        header('location:/users/login');
    }
}
