# Thème WordPress « Tech Store »

Thème WooCommerce pour boutique informatique : laptops, PC gamer, composants, accessoires, écrans.

Les produits, catégories et marques s'ajoutent depuis WordPress → **Produits**. Le thème les affiche tout seul : menu, accueil, boutique, filtres.

## Installation

1. Téléchargez `techstore.zip` (dans ce dossier).
2. WordPress → **Apparence → Thèmes → Ajouter → Téléverser un thème** → choisir `techstore.zip` → **Installer** → **Activer**.
3. WooCommerce doit être installé et activé.

> Remarque : si vous avez des pages faites avec Elementor, elles restent. Le thème remplace seulement le design (header, footer, boutique, pages produit).

## Réglages (Apparence → Personnaliser → Tech Store)

| Section | Quoi régler |
|---|---|
| Contact & WhatsApp | Numéro WhatsApp (ex : `212612345678`), téléphone, email, adresse, texte de la barre du haut |
| Contact & WhatsApp | + case « Bouton Commander via WhatsApp » (décochez si vous avez déjà un autre bouton WhatsApp) |
| Slider de l'accueil | 3 diapositives : étiquette, titre, texte, bouton, lien, **image de fond** (texte blanc par-dessus) |
| Accueil | **Bandeau promo** (titre, texte, date de fin du compte à rebours), **sections par catégorie** (slugs, ex : `composants, laptops`), offre du jour (ID), **logos des marques** (une ligne `Nom|URL du logo`), bloc « Nos services », case « Afficher aussi le contenu de la page d'accueil (Elementor) » — désactivée par défaut |

Le logo se met dans **Apparence → Personnaliser → Identité du site**.

## Produits et catégories

- **Catégories** : Produits → Catégories. Créez les catégories principales (Laptops, Desktops…) puis les sous-catégories (Laptop Gaming…) avec « Catégorie parente ».
  - Le menu du haut, les cartes de l'accueil et la barre latérale se construisent automatiquement.
  - Si vous mettez une image à une catégorie, elle remplace l'icône.
- **Marques** : Produits → Marques. Elles s'affichent dans le pied de page et dans les filtres de la boutique.
- **Promo** : mettez un « Prix promo ». Le badge `-X%` s'affiche tout seul.
  - Si vous planifiez une date de fin, le compte à rebours de « l'offre du jour » l'utilise.
- **Rupture** : État du stock → « En rupture ». Le badge « Rupture » s'affiche et le bouton d'achat se désactive.
- **Caractéristiques** (processeur, RAM…) : onglet « Attributs » du produit. Elles s'affichent dans « Informations complémentaires ».

Pour garder votre propre menu, créez-le dans **Apparence → Menus** et assignez-le à « Menu principal ». Sinon, le menu est fait à partir des catégories.

## Paiement à la livraison

WooCommerce → Réglages → **Paiements** → activer **« Paiement à la livraison »**.

Le bouton « Commander via WhatsApp » apparaît en plus sur :
- la page produit ;
- le panier.

## Conseils pour sltechspace.ma

- **Langue** : Réglages → Général → Langue du site → **Français**. (Si le site reste en anglais, le thème traduit déjà les textes WooCommerce principaux.)
- **Ancien bouton « DEMANDER SUR WHATSAPP »** (snippet) : désactivez-le dans Snippets, sinon il y a deux boutons WhatsApp sur la page produit.
- **Léger** : une seule police (titres), pas de scripts emoji, pas de CSS de blocs sur l'accueil, première image du slider chargée en priorité. Gardez un plugin de cache (LiteSpeed Cache…) et désactivez Elementor si plus aucune page ne l'utilise.

## Ce que contient le thème (version 2)

- **Header** : barre du haut (téléphone, favoris, compte), recherche avec catégories, boîte « Panier : total ».
- **Bouton « Nos catégories »** : méga-menu (catégories → sous-catégories + 2 produits en sélection). Le menu « Menu principal » s'affiche à côté.
- **Accueil** :
  - slider plein écran avec vos photos ;
  - tuiles des catégories (vignette de la catégorie, sinon photo d'un produit) ;
  - bandeau promo avec compte à rebours ;
  - vitrines défilantes : Nouveautés, Meilleures ventes, Bons plans ;
  - sections sombres par catégorie avec onglets des sous-catégories ;
  - marques (logos) et bandeau services.
- **Boutique** : vue **liste** (caractéristiques + prix à droite) ou **grille**, sous-catégories en haut, filtres repliables (prix, disponibilité, catégories, marques), tri WooCommerce.
- **Page produit** : 3 colonnes — photos | caractéristiques principales (attributs) | achat (stock, prix, économie, paiement/livraison, quantité, WhatsApp, favoris, partager).
- **Astuce** : ajoutez une image à chaque catégorie (Produits → Catégories) et des attributs aux produits (Processeur, RAM, Stockage…) : ils s'affichent dans les cartes et sur la page produit.
- **Lien « Promos »** : `/shop/?promo=1` (seulement les produits en promotion).
- **Favoris (♡)** : enregistrés dans le navigateur du client, page « Favoris » créée automatiquement.
- **Header** : compteur du panier mis à jour sans recharger la page.
- **Prix** : la devise MAD s'affiche « DH ».
- **Ordre des produits** : boutique, catégories, marques et recherche affichent les produits en stock d'abord, ceux en rupture à la fin.
- **Responsive** : téléphone, tablette, ordinateur.

## Fichiers

```
techstore/
├── style.css              design + styles WooCommerce
├── functions.php          réglages du thème
├── header.php / footer.php
├── front-page.php         page d'accueil
├── woocommerce.php        boutique, catégories, page produit
├── sidebar-shop.php       filtres de la boutique
├── page.php / index.php / 404.php
├── woocommerce/content-product.php   carte produit
├── template-parts/        catégories, services
├── inc/                   customizer, menu, intégration WooCommerce
└── assets/js/theme.js     slider, onglets, favoris, quantité, compte à rebours
```

Testé avec WordPress 7.1 et WooCommerce 11.4 (PHP 8.3).
