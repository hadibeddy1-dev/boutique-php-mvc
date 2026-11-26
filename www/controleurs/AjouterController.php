<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../modeles/Produits.php';

class AjouterController
{
    public function ajouter(PDO $pdo): void
    {
        // TODO étudiant :
        // 1. Vérifier que le formulaire a été envoyé en POST
        // 2. Récupérer les valeurs du formulaire avec $_POST
        // 3. Créer un objet Produits
        // 4. Appeler sa méthode ajouter(...)
        // 5. Rediriger vers la vue de liste

        /*
         * Indice pour la redirection :
         *
         * header('Location: ../vues/liste.php');
         * exit;
         */
    }
}

// TODO étudiant :
// créer un objet AjouterController puis appeler la méthode ajouter(...)
