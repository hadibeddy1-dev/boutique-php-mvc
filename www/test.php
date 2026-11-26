<?php
require_once __DIR__ . '/modeles/Produits.php';

$host = 'db';
$dbname = 'nainternet';
$user = 'user';
$password = 'password';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h1>PHP fonctionne ✅</h1>";
    echo "<p>Connexion MySQL réussie ✅</p>";

} catch (PDOException $e) {
    echo "<h1>PHP fonctionne ✅</h1>";
    echo "<p>Erreur MySQL : " . $e->getMessage() . "</p>";
}

$produit = new Produit("Kevin le nain hacker", "Un nain qui code", 34.90, 8, 2);

echo "Nom : " . $produit->getNom() . "<br>";
echo "Prix : " . $produit->getPrix() . " euros <br>";
echo "Stock : " . $produit->getStock() . "<br> <br>";

echo "Ancien stock : " . $produit->getStock() . "<br>";
$produit->setStock(7);
echo "Nouveau stock : " . $produit->getStock();