<?php
class User {
    private $db;

    public function __construct(){
        $this->db = new Database;
    }

    // Find user by email
    public function findUserByEmail($email){
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        // Check row
        if($this->db->rowCount() > 0){
            return $row;
        } else {
            return false;
        }
    }

    public function updateUser($data){
        $this->db->query('UPDATE users SET firstname = :firstname, lastname = :lastname, email = :email, mobile = :mobile, dob = :dob, gender = :gender, nationality = :nationality, country = :country, city = :city, address = :address WHERE user_id = :id');
        // Bind values
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':firstname', $data['firstname']);
        $this->db->bind(':lastname', $data['lastname']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':mobile', $data['mobile']);
        $this->db->bind(':dob', $data['dob']);
        $this->db->bind(':gender', $data['gender']);
        $this->db->bind(':nationality', $data['nationality']);
        $this->db->bind(':country', $data['country']);
        $this->db->bind(':city', $data['city']);
        $this->db->bind(':address', $data['address']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function updateAvatar($id, $avatar){
        $this->db->query('UPDATE users SET avatar = :avatar WHERE user_id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':avatar', $avatar);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Find user by id
    public function findUserById($id){
        $this->db->query('SELECT * FROM users WHERE user_id = :id');
        $this->db->bind(':id', $id);

        $row = $this->db->single();

        // Check row
        if($this->db->rowCount() > 0){
            return $row;
        } else {
            return false;
        }
    }

    // Login User
    public function login($email, $password){
        $row = $this->findUserByEmail($email);

        if($row === false){
            return false;
        }

        $hashed_password = $row->password;
        if(password_verify($password, $hashed_password)){
            return $row;
        } else {
            return false;
        }

    // Register User
    public function register($data){
        $this->db->query('INSERT INTO users (firstname, lastname, email, password) VALUES(:firstname, :lastname, :email, :password)');
        // Bind values
        $this->db->bind(':firstname', $data['firstname']);
        $this->db->bind(':lastname', $data['lastname']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }
}