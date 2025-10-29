<section class="nouveautes">
        <h2 class="titre-nouveautes">Nouveautés</h2>
        <div class="products">

            <?php
            require_once 'db_connect.php'; 
            require_once 'produit_model.php'; 

            //  Initialiser le modèle et récupérer les données
            $produit_model = new ProduitModel($conn);
            $liste_produits = $produit_model->readAll();

            // 3. Boucler sur les produits
            if (!empty($liste_produits)) {
                foreach ($liste_produits as $produit) {
                    // Début de la carte du produit (HTML)
                    echo '<div class="product-card">';
                    
                    // Utilisation des données de la B.D. pour les balises
                    // NOTE : Utilisez htmlspecialchars() pour la sécurité (prévention XSS)
                    echo '<img src="' . htmlspecialchars($produit['image_url']) . '" alt="' . htmlspecialchars($produit['nom_produit']) . '">';
                    echo '<h3>' . htmlspecialchars($produit['nom_produit']) . '</h3>';
                    
                    // Formatage du prix
                    echo '<p class="price">' . number_format($produit['prix'], 0, ',', ' ') . ' CFA</p>';
                    
                    // Gestion du badge de stock (Exemple de logique PHP simple)
                    $badge_class = ($produit['stock'] > 0) ? 'yellow' : 'red';
                    $badge_text = ($produit['stock'] > 0) ? 'En Stock (' . $produit['stock'] . ')' : 'Rupture';
                    
                    echo '<a href="contact.html"><span class="badge ' . $badge_class . '">' . $badge_text . '</span></a>';
                    
                    echo '</div>'; // Fin de la carte du produit
                }
            } else {
                // Message si la base de données est vide
                echo '<p style="text-align: center; width: 100%;">Aucun produit n\'est disponible en boutique pour le moment.</p>';
            }

            // 4. Fermer la connexion à la B.D. (bonne pratique)
            $pdo->close();
            ?>

        </div>
    </section>