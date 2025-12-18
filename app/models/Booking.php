<?php
class Booking {
    private $db;

    public function __construct(){
        $this->db = new Database;
    }

    public function createBooking($data){
        $this->db->query('INSERT INTO bookings (user_id, booking_type, booking_reference, status, total_amount, payment_status) VALUES (:user_id, :booking_type, :booking_reference, :status, :total_amount, :payment_status)');
        // Bind values
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':booking_type', $data['booking_type']);
        $this->db->bind(':booking_reference', $data['booking_reference']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':total_amount', $data['total_amount']);
        $this->db->bind(':payment_status', $data['payment_status']);

        // Execute
        if($this->db->execute()){
            return $this->db->lastInsertId();
        } else {
            return false;
        }
    }

    public function createTourBooking($data){
        $this->db->query('INSERT INTO local_tour_bookings (booking_id, tour_key, package_name, price_per, quantity, travel_date, customer_name, customer_email, customer_phone) VALUES (:booking_id, :tour_key, :package_name, :price_per, :quantity, :travel_date, :customer_name, :customer_email, :customer_phone)');
        // Bind values
        $this->db->bind(':booking_id', $data['booking_id']);
        $this->db->bind(':tour_key', $data['tour_key']);
        $this->db->bind(':package_name', $data['package_name']);
        $this->db->bind(':price_per', $data['price_per']);
        $this->db->bind(':quantity', $data['quantity']);
        $this->db->bind(':travel_date', $data['travel_date']);
        $this->db->bind(':customer_name', $data['customer_name']);
        $this->db->bind(':customer_email', $data['customer_email']);
        $this->db->bind(':customer_phone', $data['customer_phone']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }

    public function getBookingsByUserId($user_id){
        $this->db->query('SELECT b.booking_id as id, ltb.travel_date as date, b.total_amount as price, ltb.tour_key, ltb.package_name, b.status,
                                  ltb.quantity, ltb.customer_name, ltb.customer_email, ltb.customer_phone, b.booking_reference, b.payment_status
                           FROM bookings b 
                           JOIN local_tour_bookings ltb ON b.booking_id = ltb.booking_id
                           WHERE b.user_id = :user_id 
                           ORDER BY ltb.travel_date ASC');
        $this->db->bind(':user_id', $user_id);
        return $this->db->resultSet();
    }

    public function getBookingByRef($ref){
        $this->db->query('SELECT b.*, u.firstname, u.lastname, u.email FROM bookings b LEFT JOIN users u ON b.user_id = u.user_id WHERE b.booking_reference = :ref LIMIT 1');
        $this->db->bind(':ref', $ref);
        return $this->db->single();
    }



    public function getBookingById($id){
        $this->db->query('SELECT * FROM bookings WHERE booking_id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function cancelBooking($id){
        $this->db->query('UPDATE bookings SET status = "cancelled" WHERE booking_id = :id');
        $this->db->bind(':id', $id);
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function deleteBooking($id){
        $this->db->query('DELETE FROM bookings WHERE booking_id = :id');
        $this->db->bind(':id', $id);
        if($this->db->execute()){
            $this->db->query('DELETE FROM local_tour_bookings WHERE booking_id = :id');
            $this->db->bind(':id', $id);
            if($this->db->execute()){
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
}
}