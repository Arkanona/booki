<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booki</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/vingettes.css">
    <script src="https://kit.fontawesome.com/2bb90c57b5.js" crossorigin="anonymous"></script>

</head>
<body>
    <?php include 'header_single.php'; ?>
    <main>
        <?php include 'details.php'; ?>
        <?php 
            $id = $_GET['id'];
            $hebergement = null;

            foreach($hebergements as $item){
                if($item['id'] === $id){
                    $hebergement = $item;
                    break;
                }
            }
        ?>
            
        <section id="detailvignettes">
        <img src="<?= $hebergement['src'] ?>" alt="<?= $hebergement['alt'] ?>">
        <article>
            <h1><?= $hebergement['nom']?></h1>
            <p class="prixhebergement"><?= $hebergement['prix']?></p>
            <p class="description"><?= $hebergement['rating']?></p>
        </article>
      
       </section>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>