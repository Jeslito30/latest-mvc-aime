<?php
// app/controllers/Bookings.php

class Bookings extends Controller {

    public function __construct(){
        $this->bookingModel = $this->model('Booking');
        $this->itemModel = $this->model('Item');
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Method not allowed';
            exit;
        }

        $tour_key = $_POST['tour_key'] ?? '';
        $package_index = isset($_POST['package_index']) ? intval($_POST['package_index']) : -1;
        $quantity = max(1, intval($_POST['quantity'] ?? 1));

        // Get tour details to calculate price
        $tour = $this->itemModel->getItemBySlug($tour_key);
        if (!$tour) {
            die('Invalid tour.');
        }

        $base_price = floatval($tour->price);
        $price_per = $base_price;
        $package_name = null;

        if ($package_index >= 0 && isset($tour->packages[$package_index])) {
            $selected_package = $tour->packages[$package_index];
            $price_per = floatval($selected_package->price);
            $package_name = $selected_package->name;
        }

        $subtotal = $price_per * $quantity;
        $discount_percent = 0.0;
        if ($quantity >= 20) $discount_percent = 0.20;
        elseif ($quantity >= 10) $discount_percent = 0.15;
        elseif ($quantity >= 5) $discount_percent = 0.10;
        $discount_amount = $subtotal * $discount_percent;
        $total = $subtotal - $discount_amount;

        $data = [
            'tour_key' => $tour_key,
            'package_name' => $package_name,
            'price_per' => $price_per,
            'quantity' => $quantity,
            'total' => $total,
            'date' => $_POST['date'] ?? '',
            'customer_name' => trim($_POST['customer_name'] ?? ''),
            'customer_email' => trim($_POST['customer_email'] ?? ''),
            'customer_phone' => trim($_POST['customer_phone'] ?? ''),
        ];

        if ($booking_ref = $this->bookingModel->createBooking($data)) {
            header('Location: /bookings/success/' . urlencode($booking_ref));
            exit;
        } else {
            die('Booking failed.');
        }
    }

    public function success($booking_ref = '') {
        $this->view('bookings/success', ['booking_ref' => $booking_ref]);
    }
}
?>