<?php
class Bookings extends Controller {
    public function __construct(){
        $this->bookingModel = $this->model('Booking');
        $this->tourModel = $this->model('Tour');
        $this->userModel = $this->model('User');
    }


    public function index(){
        if(!isset($_SESSION['user_id'])){
            redirect('users/login');
        }

        $bookings = $this->bookingModel->getBookingsByUserId($_SESSION['user_id']);

        $data = [
            'bookings' => $bookings
        ];

        $this->view('bookings/index', $data);
    }

    public function process(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $tour = $this->tourModel->getTourById($_POST['tour_id']);

            $package_index = isset($_POST['package_index']) ? intval($_POST['package_index']) : -1;
            
            $price_per = floatval($tour['price']);
            $package_name = null;
            if ($package_index >= 0 && isset($tour['packages'][$package_index])) {
                $selected_package = $tour['packages'][$package_index];
                $price_per = floatval($selected_package['price']);
                $package_name = $selected_package['name'];
            }

            $quantity = max(1, intval($_POST['quantity'] ?? 1));
            $subtotal = $price_per * $quantity;
            $discount_percent = 0.0;
            if ($quantity >= 20) $discount_percent = 0.20;
            elseif ($quantity >= 10) $discount_percent = 0.15;
            elseif ($quantity >= 5) $discount_percent = 0.10;
            $discount_amount = $subtotal * $discount_percent;
            $total = $subtotal - $discount_amount;

            $user_id = null;
            if (!empty($_SESSION['user_id'])) {
                $user_id = intval($_SESSION['user_id']);
            } else {
                $user = $this->userModel->findUserByEmail($_POST['customer_email']);
                if ($user) {
                    $user_id = $user->user_id;
                } else {
                    $names = explode(' ', $_POST['customer_name'], 2);
                    $firstname = $names[0] ?? 'Guest';
                    $lastname = $names[1] ?? '';
                    $password_hash = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
                    
                    $data = [
                        'firstname' => $firstname,
                        'lastname' => $lastname,
                        'email' => $_POST['customer_email'],
                        'password' => $password_hash
                    ];

                    $this->userModel->register($data);
                    $user_id = $this->userModel->findUserByEmail($_POST['customer_email'])->user_id;
                }
            }


            $booking_ref = 'BK' . time() . rand(100,999);

            $bookingData = [
                'user_id' => $user_id,
                'booking_type' => 'tour',
                'booking_reference' => $booking_ref,
                'status' => 'pending',
                'total_amount' => $total,
                'payment_status' => 'pending'
            ];

            $booking_id = $this->bookingModel->createBooking($bookingData);

            if($booking_id){
                $tourBookingData = [
                    'booking_id' => $booking_id,
                    'tour_key' => $_POST['tour_id'],
                    'package_name' => $package_name,
                    'price_per' => $price_per,
                    'quantity' => $quantity,
                    'travel_date' => $_POST['date'],
                    'customer_name' => $_POST['customer_name'],
                    'customer_email' => $_POST['customer_email'],
                    'customer_phone' => $_POST['customer_phone']
                ];

                if($this->bookingModel->createTourBooking($tourBookingData)){
                    redirect('bookings/success/' . $booking_ref);
                } else {
                    die('Something went wrong');
                }
            } else {
                die('Something went wrong');
            }

        } else {
            redirect('tours');
        }
    }

    public function success($booking_ref){
        $booking = $this->bookingModel->getBookingByRef($booking_ref);
        $tour_booking = $this->bookingModel->getTourBookingByBookingId($booking->booking_id);
        
        $data = [
            'booking' => $booking,
            'tour_booking' => $tour_booking
        ];

        $this->view('bookings/success', $data);
    public function cancel($id){
        if(!isset($_SESSION['user_id'])){
            redirect('users/login');
        }

        $booking = $this->bookingModel->getBookingById($id);

        if($booking->user_id != $_SESSION['user_id']){
            redirect('bookings');
        }

        if($this->bookingModel->cancelBooking($id)){
            flash('booking_message', 'Booking Cancelled');
            redirect('bookings');
        } else {
            die('Something went wrong');
        }
    }

    public function delete($id){
        if(!isset($_SESSION['user_id'])){
            redirect('users/login');
        }

        $booking = $this->bookingModel->getBookingById($id);

        if($booking->user_id != $_SESSION['user_id']){
            redirect('bookings');
        }

        if($booking->status != 'cancelled'){
            redirect('bookings');
        }

        if($this->bookingModel->deleteBooking($id)){
            flash('booking_message', 'Booking Deleted');
            redirect('bookings');
        } else {
            die('Something went wrong');
        }
    }
}