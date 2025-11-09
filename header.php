<!--
  Nama  : Agus Pranata Marpaung
  NIM   : 13323033
  Kelas : 31TK2
-->

<?php
  $data = file_get_contents('kuis.json');
  $genshin = json_decode($data, true);

  $genshin = $genshin["genshin"];
?>


<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
      <title>Genshin Impact</title>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Rowdies:wght@300&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    </head>

    <style>
      body {
        background-color: #e3f2fd ;
        font-family: "Rowdies", sans-serif;
        font-weight: 100;
        font-style: normal;
      }
      .material-symbols-rounded {
        font-variation-settings:
        'FILL' 1,
        'wght' 300,
        'GRAD' -25,
        'opsz' 24
      }
    </style>
    <body style="background-color: #e3f2fd; font-family: 'Rowdies', sans-serif; font-weight: 100; font-style: normal;">

<nav class="navbar navbar-expand-lg" style="background-color: #FFFFFF;">
    <div class="container">
        <a class="navbar-brand">
            <img src="https://upload.wikimedia.org/wikipedia/en/5/5d/Genshin_Impact_logo.svg" width="120" alt="Genshin Impact Logo"> 
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
            
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="./header.php">Home</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row mt-4">
        <div class="col mb-4">
            <h2>👋 Welcome to...</h2>
            <h1>Genshin Impact Character</h1>
        </div>
    </div>

    <div class="row mt-0 align-items-center">
        <div class="col">
            <div class="alert alert-primary" role="alert" style="display: flex; align-items: center;">
                <span class="material-symbols-rounded mr-2">info</span>
                <h6 class="mb-0" style="margin-left: 5px;">If you want to see the character, you can click See Character button.</h6>
            </div>
        </div>
    </div>

    <div class="row mt-9 justify-content-between">
        <?php foreach ($genshin as $col) : ?>
            <div class="col-md-4">
                <div class="card mb-4"> 
                    <img src="<?= $col["image"]; ?>" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title"><?= $col["name"]; ?></h5>
                        <p class="card-text"><?= $col["description"]; ?></p>
                        <div class="d-grid gap-2">
                            <a href="<?= strtolower($col["name"]);?>.php" class="btn btn-primary" type="button">See Character</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>