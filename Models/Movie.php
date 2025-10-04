<?php

require_once "./Models/Traits/Rating.php";

class Movie {
    public $title;
    public $description;
    public $cover_url;
    public $release_date;
    public $genres;
    
    use Rating;

    public function forAllAges() {
        foreach ($this->genres as $genre) {
            if (!$genre->all_ages) {
                return false;
            }
        }

        return true;
    }

    public function __construct(string $_title, string $_description, string $_cover_url, int $_release_date, array $_genres, int $_rating) {
        $this->title = $_title;
        $this->description = $_description;
        $this->cover_url = $_cover_url;
        $this->release_date = $_release_date;
        $this->genres = $_genres;
        $this->setRating($_rating);
    }
}