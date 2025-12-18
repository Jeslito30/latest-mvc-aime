<?php

class Tour {
    private $db;

    public function __construct(){
        $this->db = new Database;
    }

    public function getTours(){
        $this->db->query('SELECT * FROM tours');
        return $this->db->resultSet();
    }

    public function getTourById($id){
        $this->db->query('SELECT * FROM tours WHERE tour_id = :id');
        $this->db->bind(':id', $id);
        $tour = $this->db->single();

        $this->db->query('SELECT * FROM tour_images WHERE tour_id = :id');
        $this->db->bind(':id', $id);
        $tour->images = $this->db->resultSet();

        $this->db->query('SELECT * FROM tour_services WHERE tour_id = :id');
        $this->db->bind(':id', $id);
        $tour->services = $this->db->resultSet();

        $this->db->query('SELECT * FROM tour_attractions WHERE tour_id = :id');
        $this->db->bind(':id', $id);
        $tour->attractions = $this->db->resultSet();

        $this->db->query('SELECT * FROM tour_activities WHERE tour_id = :id');
        $this->db->bind(':id', $id);
        $tour->activities = $this->db->resultSet();

        $this->db->query('SELECT * FROM tour_highlights WHERE tour_id = :id');
        $this->db->bind(':id', $id);
        $tour->highlights = $this->db->resultSet();

        $this->db->query('SELECT * FROM tour_packages WHERE tour_id = :id');
        $this->db->bind(':id', $id);
        $tour->packages = $this->db->resultSet();

        return $tour;
    }

    public function searchTours($query){
        $this->db->query("SELECT * FROM tours WHERE name LIKE :query OR description LIKE :query");
        $this->db->bind(':query', '%' . $query . '%');
        return $this->db->resultSet();
    }
}
