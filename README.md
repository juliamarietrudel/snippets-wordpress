# SaunaFab — Snippets WordPress

Ce guide indique quels snippets utiliser, dans quelle page ou quel modèle les placer et où modifier leur contenu. Les URL de test et les noms de snippets proviennent des fichiers locaux. Les modèles assignés dans WordPress et les snippets actuellement actifs se vérifient dans l’administration.

## Où placer chaque snippet

| Page ou modèle | Où l’ouvrir | Snippets et widgets |
| --- | --- | --- |
| En-tête SaunaFab | Modèle global du header ou haut des pages Elementor qui utilisent le header personnalisé | **PHP — Header** et **CSS — Header**. Placer `[saunafab_header]` une fois. |
| Pied de page SaunaFab | Modèle global du footer ou bas des pages Elementor | **PHP — Sections** et **CSS — Sections**. Placer `[saunafab_footer]` une fois. |
| Accueil `/test-accueil/` | Pages → Test Accueil → Modifier avec Elementor | **PHP — Sections** et **CSS — Sections**. Voir l’ordre des blocs ci-dessous. |
| Contact `/test-contact/` | Pages → Test Contact → Modifier avec Elementor | **PHP — Contact** et **CSS — Contact**. Placer `[saunafab_coordonnees]` avec le widget de formulaire Royal Addons. |
| Sept pages **Détails des produits** | Pages → ouvrir la page de test du produit dans Elementor | **PHP — Informations produits** et **CSS — Informations produits**. Utiliser les sept shortcodes partagés avec l’attribut `produit`. |
| Fiche d’achat avec options `/product/…/` | Royal Addons → Theme Builder → Product Single → **Single Product V2** | **PHP — Produit WooCommerce — En-tête** et **CSS — Fiche produit V2**. Galerie, description et widget **Ajouter au panier** dans Elementor. |
| Fiche d’achat simple `/product/…/` | Royal Addons → Theme Builder → Product Single → **Produit classique** | **CSS — Produit classique**. Galerie, description, prix et widget **Ajouter au panier** dans Elementor. |
| Boutique, si elle utilise le catalogue SaunaFab | Pages → Boutique → Modifier avec Elementor | **PHP — Catalogue — En-tête** et **PHP — Catalogue — Cartes**. Voir la section Boutique ci-dessous. |
| Panier `/test-cart/` | Pages → Test Cart → Modifier avec Elementor | **CSS — Panier V2**. Widget Cart Royal Addons dans un conteneur `sf-panier-v2`. |
| Commande | WooCommerce → Réglages → Avancé pour identifier la page assignée | Conserver les blocs de commande WooCommerce déjà en place. Aucun nouveau snippet de paiement n’est fourni dans ce dossier. |

Les noms du tableau commencent par **SaunaFab —** dans les exports WPCode. Charger **SaunaFab — CSS — Variables** pour partager la palette, les polices et la largeur intérieure des sections.

## Installer ou mettre à jour dans WPCode

1. Si le snippet existe déjà, ouvre sa version **active** dans **WPCode → Code Snippets**, sélectionne tout l’ancien code et remplace-le par le fichier correspondant.
2. Pour un **PHP Snippet**, utilise **Auto Insert → Run Everywhere**. Les fichiers `*-wpcode.txt` sont prêts à coller. Pour un fichier source `.php`, omets sa première balise `<?php`.
3. Pour un **CSS Snippet**, utilise **Auto Insert → Site Wide Header**. Colle le contenu d’un fichier `.css`.
4. Pour une première installation via JSON, ouvre **WPCode → Tools → Import → WPCode Snippet Import**, sélectionne l’export et vérifie quels snippets doivent être activés après l’import.
5. Enregistre puis actualise la page concernée. Dans Elementor, ajoute un widget **Shortcode** par section et laisse le conteneur parent en pleine largeur si le fond doit atteindre les bords de la fenêtre.

Évite d’activer deux snippets PHP qui déclarent le même shortcode. Une ancienne copie peut reprendre la main et réafficher d’anciens liens, des images périmées ou un autre footer. Vérifie aussi le menu **Snippets** avec l’icône de ciseaux si l’extension Code Snippets est encore utilisée.

## Accueil, header et footer

| Ordre | Shortcode | Affichage |
| --- | --- | --- |
| 1 | `[saunafab_header]` | Menu SaunaFab, si le header est placé au niveau de la page |
| 2 | `[saunafab_hero]` | Bannière d’accueil |
| 3 | `[saunafab_univers_v2]` | Six cartes dans **Nos produits** |
| 4 | `[saunafab_sur_mesure]` | **Créez un sauna**, avec trois boutons d’achat WooCommerce |
| 5 | `[saunafab_engagements]` | Engagements SaunaFab |
| 6 | `[saunafab_avis]` | Avis |
| 7 | `[saunafab_appel_contact]` | Coordonnées et appel vers la page Contact |
| 8 | `[saunafab_footer]` | Pied de page, si le footer est placé au niveau de la page |

`[saunafab_modeles]` est une section facultative. Si tu veux une seule occurrence de chaque sauna sur l’accueil, garde les cartes dans **Nos produits** et retire le widget `[saunafab_modeles]` de cette page.

Le logo du header mène à `/test-accueil/` et **Contact** mène à `/test-contact/`. **Boutique** ouvre les fiches d’achat WooCommerce. **Détails des produits** ouvre les pages de présentation. Les cartes **Nos produits** ouvrent également les pages de présentation.

- [PHP Sections prêt à coller](wpcode/saunafab-sections-sans-doublons.txt)
- [CSS Sections](css/components/saunafab-sections.css)
- [PHP Header prêt à coller](wpcode/saunafab-header-wpcode.txt)
- [CSS Header](css/components/saunafab-header.css)
- [CSS Variables](css/variables/saunafab-variables.css)

## Détails des produits

Les sept pages utilisent les mêmes sections. Le PHP choisit les textes, les photos et les liens selon `produit`. Si l’attribut est omis, le code essaie de reconnaître le slug de la page ouverte.

| Page de présentation | Attribut `produit` | Fiche d’achat depuis le modèle |
| --- | --- | --- |
| `/test-sauna-baril/` | `sauna_baril` | `/product/nos-saunas-baril-copie/` |
| `/test-sauna-cube/` | `sauna_cube` | `/product/nos-saunas-cube-copie/` |
| `/test-sauna-cube-coin-rond/` | `sauna_cube_coin_rond` | `/product/nos-saunas-cube-coin-rond-copie/` |
| `/test-douche/` | `douche` | `/product/douche-copie/` |
| `/test-bain-froid/` | `bain_froid` | `/product/bain-froid-copie-2/` |
| `/test-foyer/` | `foyer` | Présentation d’une gamme et lien de contact |
| `/test-accessoire/` | `accessoire` | Sélection avec liens vers les accessoires WooCommerce |

Exemple pour une page complète **Sauna baril**. Remplace la valeur de `produit` dans chaque widget pour composer une autre page.

```text
[saunafab_produit_hero produit="sauna_baril"]
[saunafab_produit produit="sauna_baril"]
[saunafab_produit_engagements produit="sauna_baril"]
[saunafab_produit_installation produit="sauna_baril"]
[saunafab_produit_galerie produit="sauna_baril"]
[saunafab_produit_faq produit="sauna_baril"]
[saunafab_produit_cta produit="sauna_baril"]
```

### Modifier les textes et les photos

Dans le PHP partagé, cherche l’URL de la page dans le tableau `$pages`.

| Clé | Rôle |
| --- | --- |
| `title`, `intro` | Titre et introduction de la bannière |
| `hero_cover` | Photo de la bannière, si une photo précise est choisie |
| `detail_heading`, `detail_text`, `detail_photo` | Titre, texte et photo du bloc **Le modèle** |
| `product` | Slug de la fiche WooCommerce liée |
| `photos` | Photos explicites ou photos de secours |
| `items` | Cartes de la sélection Foyers ou Accessoires |

Les chemins d’image sont relatifs à `/wp-content/uploads/`, par exemple `2026/12/sf-foyer-03.png`. Une fiche d’achat liée fournit normalement son image principale et sa galerie. Bain froid utilise la liste de photos définie dans le PHP. Foyers et Accessoires utilisent également leurs listes explicites. Pour le cube à coins ronds, une galerie vide dans WooCommerce peut laisser le carrousel sans images. Les textes provisoires des saunas sont à remplacer dans le tableau de contenu.

- [PHP Informations produits prêt à coller](wpcode/saunafab-informations-produits-wpcode.txt)
- [CSS Informations produits](css/components/saunafab-informations-produits.css)
- [Export WPCode des deux snippets](wpcode/saunafab-informations-produits.json)

## Fiches d’achat WooCommerce

La description, le prix, l’image principale et la galerie se modifient dans **Produits → Tous les produits → Modifier**. Les options et leurs tarifs se modifient dans le formulaire **Product Addons** associé au produit. Dans Royal Addons, vérifie les conditions du modèle **Product Single** pour déterminer quelles fiches utilisent quel modèle.

| Modèle | Configuration Elementor |
| --- | --- |
| **Single Product V2** | Mettre `[saunafab_produit_entete]` au-dessus du bloc d’achat si la bannière personnalisée est utilisée. Donner l’**ID CSS** `sf-produit-achat` au conteneur d’achat et les classes `sf-produit-media` et `sf-produit-configuration` aux colonnes. Placer le widget Ajouter au panier dans la configuration. |
| **Produit classique** | Le CSS cible le conteneur Elementor `7554cdc` du modèle actuel. Si tu dupliques le modèle, donne au conteneur principal l’**ID CSS** `sf-produit-classique`. Le CSS place les photos à gauche et la description puis l’achat à droite sur ordinateur. |

Les deux styles masquent l’interface de quantité `.wpr-quantity-wrapper` dans leur bloc d’achat. La quantité déjà présente dans le formulaire continue d’être transmise à WooCommerce.

- [PHP Produit WooCommerce — En-tête](php/sections/catalogue/saunafab-produit-entete.php)
- [CSS Fiche produit V2](css/components/saunafab-produit-v2.css) · [Export WPCode](wpcode/saunafab-produit-v2-style.json)
- [CSS Produit classique](css/components/saunafab-produit-classique.css) · [Export WPCode](wpcode/saunafab-produit-classique-style.json)

## Contact, Boutique et Panier

- **Contact** — Place `[saunafab_coordonnees]` dans un conteneur `sf-contact-page` à côté du widget de formulaire Royal Addons. Applique `sf-contact-card` au conteneur du formulaire. Le widget gère l’envoi des messages. [PHP Contact](php/sections/saunafab-contact.php) · [CSS Contact](css/components/saunafab-contact.css)
- **Boutique** — Si la page utilise les blocs éditoriaux, place `[saunafab_catalogue_entete sujet="boutique"]` et `[saunafab_catalogue_cartes sujet="boutique"]`. Ces blocs peuvent coexister avec la liste de produits WooCommerce. [Export Catalogue](wpcode/saunafab-catalogue-complement.json)
- **Panier** — Ajoute la classe ou l’ID `sf-panier-v2` au conteneur extérieur du widget Cart. La mise en page empile les articles et le récapitulatif. Vérifie dans WooCommerce quelle page est officiellement assignée au panier avant de remplacer la page publique. [CSS Panier V2](css/components/saunafab-panier.css) · [Export WPCode](wpcode/saunafab-panier-v2-style.json)

## Snippets utilitaires et anciennes versions

- **PHP — Liens des pages de test** réécrit certains anciens liens sur les pages de test et les copies de produits prévues par le code. Pour modifier une destination directe du menu, édite plutôt le snippet **Header**. [Source PHP des liens de test](php/components/saunafab-liens-test.php)
- **Hide Royal Addons Header on Selected Pages** masque l’ancien header sur les pages configurées. La copie locale fournie utilise des IDs de pages et `is_page()`. Une version adaptée aux produits dans WPCode doit aussi vérifier les IDs WooCommerce sur les fiches produit. Compare les deux copies avant de remplacer une liste personnalisée. [Source PHP du masquage](php/components/saunafab-hide-royal-header.php)
- Les anciennes séries **PHP — Bain froid**, **PHP — Douches** et **PHP — Saunas** peuvent être désactivées quand leurs anciens shortcodes ont été retirés des pages concernées. Vérifie aussi la page générale **Saunas**, les anciens comparatifs et les pages publiques avant suppression. **CSS — Saunas**, **CSS — Saunas — Galerie** et les snippets **Catalogue** peuvent encore servir à ces pages.
- Les dossiers `php/legacy/`, `css/legacy/` et plusieurs exports datés servent de références. Privilégie les fichiers prêts à coller ou les exports liés dans ce README pour mettre à jour un snippet actif.

## Aperçu local et vérifications

Depuis la racine du projet, lance le serveur PHP, puis ouvre l’aperçu d’accueil.

```sh
php -S 127.0.0.1:8765 -t .
```

L’[aperçu de l’accueil](http://127.0.0.1:8765/apercu-local/sections.php) permet de vérifier le rendu des sections locales. Le [guide de l’atelier](../apercu-local/README.md) présente aussi les aperçus historiques. Les formulaires Elementor, les réglages de Product Addons, le calcul du panier et le paiement se vérifient dans WordPress.

Après une mise à jour, ouvre la page concernée et vérifie les liens du menu, le rendu mobile et le bouton d’achat. Pour les fiches configurables, fais un ajout au panier et compare le prix et les options affichés sur la fiche avec ceux du panier.
