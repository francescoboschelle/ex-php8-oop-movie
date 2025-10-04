<?php

trait Rating {
    private $rating;

    public function getRating() {
        return $this->rating;
    }

    public function setRating($_rating) {
        if ($_rating > 0 && $_rating <= 5) {
            $this->rating = $_rating;
            return true;
        } else {
            return false;
        }
    }
}