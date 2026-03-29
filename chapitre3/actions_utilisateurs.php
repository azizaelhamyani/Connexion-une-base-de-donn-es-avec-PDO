<?php
require 'connexion.php';

try{
    $stmt = $pdo->prepare("INSERT INTO Utilisateur (nom,email) VALUES(:nom,:email)");
    $stmt->execute([
        'nom' => 'charlie',
        'email' => 'charlie@test.com'
    ]);
    echo "utilisateur ajouter avec succe";
}catch(PDOException $e){
    echo "Errure : " . $e->getMessage();
}
$stmt = $pdo->prepare("UPDATE Utilisateur SET email = :email WHERE id = :id");
$stmt->execute([
    'email' => 'charlie.new@test.com',
    'id' => 2
]);
echo "Utilisateur mis à jour.";


$stmt = $pdo->prepare("DELETE FROM Utilisateur WHERE id = :id");
$stmt->execute(['id' => 2]);
echo "Utilisateur supprimé.";



echo $stmt->rowCount() . " ligne(s) affectée(s).";



