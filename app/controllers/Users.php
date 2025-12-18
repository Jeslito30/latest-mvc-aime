<?php
class Users extends Controller {
    public function __construct(){
        $this->userModel = $this->model('User');
    }

    public function login(){
        // Check for POST
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            // Process form
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'email_err' => '',
                'password_err' => '',
            ];

            // Validate Email
            if(empty($data['email'])){
                $data['email_err'] = 'Please enter email';
            }

            // Validate Password
            if(empty($data['password'])){
                $data['password_err'] = 'Please enter password';
            }

            // Check for user/email
            if($this->userModel->findUserByEmail($data['email'])){
                // User found
            } else {
                // User not found
                $data['email_err'] = 'No user found';
            }

            // Make sure errors are empty
            if(empty($data['email_err']) && empty($data['password_err'])){
                // Validated
                // Check and set logged in user
                $loggedInUser = $this->userModel->login($data['email'], $data['password']);

                if($loggedInUser){
                    // Create Session
                    $this->createUserSession($loggedInUser);
                } else {
                    $data['password_err'] = 'Password incorrect';
                    $this->view('users/login', $data);
                }
            } else {
                // Load view with errors
                $this->view('users/login', $data);
            }

        } else {
            // Init data
            $data = [
                'email' => '',
                'password' => '',
                'email_err' => '',
                'password_err' => '',
            ];

            // Load view
            $this->view('users/login', $data);
        }
    }

    public function register(){
        // Check for POST
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            // Process form
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'firstname' => trim($_POST['firstname']),
                'lastname' => trim($_POST['lastname']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'firstname_err' => '',
                'lastname_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => ''
            ];

            // Validate Email
            if(empty($data['email'])){
                $data['email_err'] = 'Please enter email';
            } else {
                // Check email
                if($this->userModel->findUserByEmail($data['email'])){
                    $data['email_err'] = 'Email is already taken';
                }
            }

            // Validate Name
            if(empty($data['firstname'])){
                $data['firstname_err'] = 'Please enter first name';
            }
            if(empty($data['lastname'])){
                $data['lastname_err'] = 'Please enter last name';
            }

            // Validate Password
            if(empty($data['password'])){
                $data['password_err'] = 'Please enter password';
            } elseif(strlen($data['password']) < 6){
                $data['password_err'] = 'Password must be at least 6 characters';
            }

            // Validate Confirm Password
            if(empty($data['confirm_password'])){
                $data['confirm_password_err'] = 'Please confirm password';
            } else {
                if($data['password'] != $data['confirm_password']){
                    $data['confirm_password_err'] = 'Passwords do not match';
                }
            }

            // Make sure errors are empty
            if(empty($data['email_err']) && empty($data['firstname_err']) && empty($data['lastname_err']) && empty($data['password_err']) && empty($data['confirm_password_err'])){
                // Validated
                
                // Hash Password
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

                // Register User
                if($this->userModel->register($data)){
                    flash('register_success', 'You are registered and can log in');
                    redirect('users/login');
                } else {
                    die('Something went wrong');
                }

            } else {
                // Load view with errors
                $this->view('users/register', $data);
            }

        } else {
            // Init data
            $data = [
                'firstname' => '',
                'lastname' => '',
                'email' => '',
                'password' => '',
                'confirm_password' => '',
                'firstname_err' => '',
                'lastname_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => ''
            ];

            // Load view
            $this->view('users/register', $data);
        }
    }

    public function edit_profile(){
        if(!isset($_SESSION['user_id'])){
            redirect('users/login');
        }

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $_SESSION['user_id'],
                'firstname' => trim($_POST['firstname']),
                'lastname' => trim($_POST['lastname']),
                'email' => trim($_POST['email']),
                'mobile' => trim($_POST['mobile']),
                'dob' => trim($_POST['dob']),
                'gender' => trim($_POST['gender']),
                'nationality' => trim($_POST['nationality']),
                'country' => trim($_POST['country']),
                'city' => trim($_POST['city']),
                'address' => trim($_POST['address']),
                'firstname_err' => '',
                'lastname_err' => '',
                'email_err' => ''
            ];

            // Validate Email
            if(empty($data['email'])){
                $data['email_err'] = 'Please enter email';
            } else {
                // Check email
                $user = $this->userModel->findUserByEmail($data['email']);
                if($user && $user->user_id != $_SESSION['user_id']){
                    $data['email_err'] = 'Email is already taken';
                }
            }

            // Validate Name
            if(empty($data['firstname'])){
                $data['firstname_err'] = 'Please enter first name';
            }
            if(empty($data['lastname'])){
                $data['lastname_err'] = 'Please enter last name';
            }

            // Make sure errors are empty
            if(empty($data['email_err']) && empty($data['firstname_err']) && empty($data['lastname_err'])){
                // Validated
                if($this->userModel->updateUser($data)){
                    flash('profile_message', 'Profile Updated');
                    redirect('users/profile');
                } else {
                    die('Something went wrong');
                }
            } else {
                // Load view with errors
                $this->view('users/edit_profile', $data);
            }

        } else {
            $user = $this->userModel->findUserById($_SESSION['user_id']);

            $data = [
                'id' => $_SESSION['user_id'],
                'firstname' => $user->firstname,
                'lastname' => $user->lastname,
                'email' => $user->email,
                'mobile' => $user->mobile,
                'dob' => $user->dob,
                'gender' => $user->gender,
                'nationality' => $user->nationality,
                'country' => $user->country,
                'city' => $user->city,
                'address' => $user->address,
                'firstname_err' => '',
                'lastname_err' => '',
                'email_err' => ''
            ];
    
            $this->view('users/edit_profile', $data);
        }
    }

    public function upload(){
        if(!isset($_SESSION['user_id'])){
            redirect('users/login');
        }

        if(isset($_POST['upload_photo'])){
            $file = $_FILES['avatar'];
            $fileName = time() . "_" . basename($file['name']);
            $targetDir = "uploads/avatars/";
            $targetFile = $targetDir . $fileName;

            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            $allowedTypes = ["image/jpeg", "image/png", "image/jpg", "image/webp"];

            if (!in_array($file['type'], $allowedTypes)) {
                flash('profile_message', 'Only JPG, PNG, and WEBP files are allowed.', 'alert alert-danger');
                redirect('users/profile');
            } else {
                if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                    if($this->userModel->updateAvatar($_SESSION['user_id'], $fileName)){
                        flash('profile_message', 'Profile photo updated!');
                        redirect('users/profile');
                    } else {
                        die('Something went wrong');
                    }
                } else {
                    flash('profile_message', 'Failed to upload image.', 'alert alert-danger');
                    redirect('users/profile');
                }
            }
        } else {
            redirect('users/profile');
        }
    }

    public function profile(){
        if(!isset($_SESSION['user_id'])){
            redirect('users/login');
        }

        $user = $this->userModel->findUserById($_SESSION['user_id']);

        $data = [
            'user' => $user
        ];

        $this->view('users/profile', $data);
    }

    public function createUserSession($user){
        $_SESSION['user_id'] = $user->user_id;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_name'] = $user->firstname;
        redirect('tours');
    }

    public function logout(){
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_name']);
        session_destroy();
        redirect('users/login');
    }
}