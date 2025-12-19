<?php
// app/controllers/tours.php

class Tours extends Controller {
    public function detail($slug = '') {
        $itemModel = $this->model('Item');
        $item = $itemModel->getItemBySlug($slug);

        if (!$item) {
            // Handle not found
            die('Tour not found');
        }

        $this->view('tours/detail', ['item' => $item]);
    }
}
?>