<?php
// connexion
$pdo = new PDO("mysql:host=localhost;dbname=blogdb", "root", "");

// requête
$sql = "SELECT * FROM article";
$stmt = $pdo->prepare($sql);
$stmt->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des article</title>
    <style>
        body { font-family: Arial; }
        .article {
            border: 1px solid #ccc;
            padding: 10px;
            margin: 10px;
            border-radius: 8px;
        }
        h2 { color: #333; }
    </style>
</head>

<body>

<h1>Liste des articles</h1>

<?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
    
    <div class="article">
        <h2><?php echo $row['titre']; ?></h2>
        <p><?php echo $row['contenu']; ?></p>
        <small>Auteur: <?php echo $row['id_user'] ?? 'Non défini'; ?></small>
    </div>

<?php } ?>

</body>
</html>