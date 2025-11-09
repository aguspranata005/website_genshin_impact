<!--
  Nama  : Agus Pranata Marpaung
  NIM   : 13323033
  Kelas : 31TK2
-->

<?php
  $data = file_get_contents('talent_furina.json');
  $talentfurina = json_decode($data, true);

  $talentfurina = $talentfurina["talentfurina"];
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
    </head>

    <style>
        body {
        background-color: #e3f2fd ;
        font-family: "Rowdies", sans-serif;
        font-weight: 100;
        font-style: normal;
        }
    </style>

  <body>
    <nav class="navbar navbar-expand-lg" style="background-color: #FFFFFF;">
      <div class="container">
        <a class="navbar-brand">
          <img src="https://upload.wikimedia.org/wikipedia/en/5/5d/Genshin_Impact_logo.svg" width="120"> 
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
            <div class="col mb-0">
                <h1>Furina</h1>
                <h7>Furina Picture Character</h7>
            </div>
        </div>
        <img src="https://static.wikia.nocookie.net/gensin-impact/images/d/d3/Character_Furina_Game_%28Pneuma%29.png" class="img-thumbnail mt-4" alt="Furina" width="210">

        <div class="container">
            <div class="row mt-4 align-items-center">
                <div class="col">
                    <h3>Talent Albedo</h3>
                    <h7>Here are the talents used by Albedo:</h7>
                 </div>
            </div>

                <div class="row mt-4">
                    <?php foreach ($talentfurina as $col): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-header" style="background-color: #4169E1;">
                                    <img src="Gambar/<?= $col["talent-image"]; ?>"  class="card-img-top img-thumbnail" style="max-width:50px;">
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?= $col["talent"]; ?></h5>
                                    <p class="card-text">
                                        <?= $col["isi1"] . "<br>"; ?>
                                        <?= $col["isi2"] !== "" ? $col["isi2"] . "<br>" : ""; ?>
                                        <?= $col["isi3"] !== "" ? $col["isi3"] . "<br>" : ""; ?>
                                        <?= $col["isi4"] !== "" ? $col["isi4"] . "<br>" : ""; ?>
                                        <?= $col["isi5"] !== "" ? $col["isi5"] . "<br>" : ""; ?>
                                        <?= $col["isi6"] !== "" ? $col["isi6"] . "<br>" : ""; ?>

                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <?php
            $data = file_get_contents('talent_furina.json');
            $constellations = json_decode($data, true);

            $constellations = $constellations["constellations"];
        ?>
            <div class="container">
                <div class="row mt-4 align-items-center">
                    <div class="col">
                        <h3>Constellation Furina</h3>
                        <h7>Here are the Constellation used by Furina:</h7>
                    </div>
                </div>
                <div class="row mt-4">
                    <?php foreach ($constellations as $col): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-header" style="background-color: #4169E1;">
                                    <img src="Gambar/<?= $col["talent-images"]; ?>"  class="card-img-top img-thumbnail" style="max-width:50px;">
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?= $col["talents"]; ?></h5>
                                    <p class="card-text">
                                        <?= $col["isi-1"] . "<br>"; ?>
                                        <?= $col["isi-2"] !== "" ? $col["isi-2"] . "<br>" : ""; ?>
                                        <?= $col["isi-3"] !== "" ? $col["isi-3"] . "<br>" : ""; ?>
                                        <?= $col["isi-4"] !== "" ? $col["isi-4"] . "<br>" : ""; ?>
                                        <?= $col["isi-5"] !== "" ? $col["isi-5"] . "<br>" : ""; ?>
                                        <?= $col["isi-6"] !== "" ? $col["isi-6"] . "<br>" : ""; ?>
                                        <?= $col["isi-7"] !== "" ? $col["isi-7"] . "<br>" : ""; ?>
                                        <?= $col["isi-8"] !== "" ? $col["isi-8"] . "<br>" : ""; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </body>
</html>


