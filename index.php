<?php require_once "./db.php"; ?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP8 OOP Movies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body> 
    <div class="container">
        <div class="text-center">
            <h1>PHP8 OOP Movies</h1>
        </div>
        <hr>

        <section>
            <div class="row">
                <?php
                   foreach($movies as $movie) {
                ?>
                    <div class="col-4 g-2">
                        <div class="card">
                            <img class="card-img-top" src="<?php echo $movie->cover_url; ?>" alt="<?php echo $movie->title; ?>" />
                            <div class="card-body">
                                <h4 class="card-title"><?php echo $movie->title; ?></h4>
                                <p class="card-text"><?php echo $movie->description; ?></p>
                                <p class="card-text fw-bold"><?php echo $movie->release_date; ?></p>
                                <p class="card-text">For all ages: <span class="fw-bold"><?php echo $movie->forAllAges() ? "Yes" : "No" ?></span></p>
                            </div>
                        </div>
                    </div>
                <?php
                   }
                ?>
            </div>
        </section>
    </div>

    <hr>

    <?php

    var_dump($movies);

    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>