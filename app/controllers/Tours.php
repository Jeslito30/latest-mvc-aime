<?php

class Tours extends Controller {
    public function __construct() {
        $this->tourModel = $this->model('Tour');
    }

    public function index() {
        $searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
        
        if (!empty($searchQuery)) {
            $tours = $this->tourModel->searchTours($searchQuery);
        } else {
            $tours = $this->tourModel->getTours();
        }

        $data = [
            'title' => 'Tours',
            'tours' => $tours,
            'searchQuery' => $searchQuery
        ];

        $this->view('tours/index', $data);
    }

    public function details($id) {
        $tour = $this->tourModel->getTourById($id);

        $data = [
            'title' => $tour['name'],
            'tour' => $tour
        ];

        $this->view('tours/details', $data);

    public function category($category) {
        $tours = $this->tourModel->getTours();

        $data = [
            'title' => 'Tours',
            'tours' => $tours,
            'category' => $category
        ];

        $this->view('tours/category', $data);
    }
}