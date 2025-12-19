<?php
// app/controllers/home.php

class Home extends Controller {
    public function index() {
        $itemModel = $this->model('Item');
        $items = $itemModel->getAllItems();
        
        $this->view('tours/index', ['items' => $items]);
    }
}
?>