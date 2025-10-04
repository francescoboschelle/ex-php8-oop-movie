<?php

require_once "./Models/Genre.php";
require_once "./Models/Movie.php";

$thriller = new Genre("Thriller", false);
$comedy = new Genre("Comedy", true);
$horror = new Genre("Horror", false);
$kids = new Genre("Kids", true);
$action = new Genre("Action", true);

$movies = [
    $inception =
        new Movie(
            "Inception",
            "A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.",
            "https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_FMjpg_UX1000_.jpg",
            2010,
            [$thriller, $action],
            5
        ),
    $toyStory =
        new Movie(
            "Toy Story",
            "A cowboy doll is profoundly threatened when a new spaceman figure supplants him as top toy in a boy's room.",
            "https://m.media-amazon.com/images/M/MV5BMDU2ZWJlMjktMTRhMy00ZTA5LWEzNDgtYmNmZTEwZTViZWJkXkEyXkFqcGdeQXVyNDQ2OTk4MzI@._V1_.jpg",
            1995,
            [$kids, $comedy],
            3
        ),
    $theShining =
        new Movie(
            "The Shining",
            "A family heads to an isolated hotel for the winter where a sinister presence influences the father into violence.",
            "https://m.media-amazon.com/images/M/MV5BZWFlYmY2MGEtZjVkYS00YzU4LTg0YjQtYzY1ZGE3NTA5NGQxXkEyXkFqcGdeQXVyMTQxNzMzNDI@._V1_.jpg",
            1980,
            [$horror, $thriller],
            4
        ),
];
