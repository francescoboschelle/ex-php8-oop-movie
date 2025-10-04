<?php

class Genre {
    public $name;
    public $all_ages;

    public function __construct(string $_name, bool $_all_ages) {
        $this->name = $_name;
        $this->all_ages = $_all_ages;
    }
}