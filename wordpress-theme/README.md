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
| Slider de l'accueil | 3 diapositives : étiquette, titre, texte, prix « à partir de », bouton, lien, image |
| Accueil | Produit de « l'offre du jour » (ID), liste des marques, bloc « Nos services » |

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

## Ce que contient le thème

- **Accueil** :
  - slider et cartes catégories ;
  - listes Nouveautés / En promo / Petits prix ;
  - offre du jour avec compte à rebours ;
  - produits par onglets et bannières.
- **Boutique** : filtre prix et « en stock », catégories en accordéon, marques, tri WooCommerce.
- **Lien « Promos »** : `/shop/?promo=1` (seulement les produits en promotion).
- **Favoris (♡)** : enregistrés dans le navigateur du client, page « Favoris » créée automatiquement.
- **Header** : compteur du panier mis à jour sans recharger la page.
- **Prix** : la devise MAD s'affiche « DH ».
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
