<?php
// app/models/Booking.php

class Booking {
    private $_db;

    public function __construct() {
        $this->_db = Database::getInstance()->getConnection();
    }

    public function createBooking($data) {
        $this->_db->beginTransaction();

        try {
            // Determine user_id
            $user_id = $this->findOrCreateUser($data['customer_email'], $data['customer_name']);
            if (!$user_id) {
                // In case findOrCreateUser returns false
                throw new Exception("Could not find or create user.");
            }
            $data['user_id'] = $user_id;

            // Create a booking record
            $booking_ref = 'BK' . time() . rand(100,999);
            $stmt = $this->_db->prepare(
                'INSERT INTO bookings (user_id, booking_type, booking_reference, status, total_amount, payment_status, created_at) 
                 VALUES (:uid, :type, :ref, :status, :total, :payment, NOW())'
            );
            $stmt->execute([
                'uid' => $data['user_id'],
                'type' => 'tour',
                'ref' => $booking_ref,
                'status' => 'pending',
                'total' => $data['total'],
                'payment' => 'pending'
            ]);
            $booking_id = $this->_db->lastInsertId();

            $stmt2 = $this->_db->prepare(
                'INSERT INTO local_tour_bookings (booking_id, tour_key, package_name, price_per, quantity, travel_date, customer_name, customer_email, customer_phone) 
                 VALUES (:bid, :tkey, :pname, :price, :qty, :tdate, :cname, :cemail, :cphone)'
            );
            $stmt2->execute([
                'bid' => $booking_id,
                'tkey' => $data['tour_key'],
                'pname' => $data['package_name'],
                'price' => $data['price_per'],
                'qty' => $data['quantity'],
                'tdate' => $data['date'],
                'cname' => $data['customer_name'],
                'cemail' => $data['customer_email'],
                'cphone' => $data['customer_phone']
            ]);

            $this->_db->commit();
            return $booking_ref;

        } catch (Exception $e) {
            if ($this->_db->inTransaction()) {
                $this->_db->rollBack();
            }
            // You might want to log the error message
            // error_log($e->getMessage());
            return false;
        }
    }

    private function findOrCreateUser($email, $name) {
        // Try to find by email
        $stmt = $this->_db->prepare('SELECT user_id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        if ($row && !empty($row['user_id'])) {
            return $row['user_id'];
        } else {
            // Insert guest user
            $names = explode(' ', $name, 2);
            $firstname = $names[0] ?? 'Guest';
            $lastname = $names[1] ?? '';
            $password_hash = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
            $ins = $this->_db->prepare('INSERT INTO users (firstname, lastname, email, password, created_at) VALUES (:fn, :ln, :email, :pwd, NOW())');
            $ins->execute(['fn' => $firstname, 'ln' => $lastname, 'email' => $email, 'pwd' => $password_hash]);
            return $this->_db->lastInsertId();
        }
    }
}
?>