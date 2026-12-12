# webdev-ui : les pages de la doc

Une page par fichier, dans le dossier de sa section.

## Personnalisation

- [Breakpoints](custom/breakpoints.md) : Six largeurs d'écran. Une classe sans préfixe vaut pour tous les écrans ; avec un préfixe (`md:`), à partir de cette largeur.
- [Variables](custom/variables.md) : Tout se règle par des variables CSS, sans rien recompiler, sauf les breakpoints. Les globales sont ici ; celles d'un composant sont sur sa page.

## Composants

- [Accordion](components/accordion.md) : Des panneaux qui s'ouvrent et se ferment : des `<details>` natifs, sans JavaScript. Une variante pour la forme, un `.theme-*` pour la couleur.
- [Alert](components/alert.md) : Un message dans la page, sans JavaScript. Une variante pour la forme, un `.theme-*` pour la couleur.
- [Badge](components/badge.md) : Une étiquette dans le texte, qui suit sa taille. Une variante pour la forme, un `.theme-*` pour la couleur.
- [Button](components/button.md) : Une variante pour la forme, un `.theme-*` pour la couleur. `btn` seul : le bouton sans couleur.
- [Card](components/card.md) : Un bloc de contenu avec un en-tête, un corps et un pied, tous facultatifs sauf le corps. Une variante pour la forme, un `.theme-*` pour la couleur.
- [Close button](components/btn-close.md) : Un bouton carré avec une croix, pour fermer. Les mêmes variantes et couleurs que le bouton.
- [Dialog](components/dialog.md) : Un `<dialog>` natif, ouvert et fermé sans JavaScript par `command` et `commandfor`. Avec `data-dialog`, le JS du framework l'efface aussi à la fermeture.
- [Drawer](components/drawer.md) : Un panneau qui glisse depuis un bord de l'écran : un `<dialog>` ouvert en modal, comme le dialogue. La classe dit le bord. Sur un `<aside>` ou un `<nav>`, le même panneau reste toujours là.
- [Dropdown](components/dropdown.md) : Un menu qui s'ouvre sous un bouton : un `popover` natif, sans JavaScript. Échap ou un clic à côté le ferment.
- [Fieldset](components/fieldset.md) : Un groupe de champs dans un cadre gris et arrondi, nommé par sa légende.
- [Form](components/form.md) : Les champs du navigateur, mis en forme : `form-input` sur `input`, `select` et `textarea` ; cases, boutons radio et range colorés par le thème ; un switch dessiné. Le navigateur vérifie les champs, sans JavaScript.
- [Link](components/link.md) : `link` sur un `<a>` : souligné, de la couleur du texte autour ; un `.theme-*` pour la couleur. Sans la classe, un `<a>` garde le style du navigateur.
- [List](components/list.md) : Une liste encadrée, un trait entre les éléments : du texte, ou des liens et des boutons cliquables sur toute la ligne.
- [Navbar](components/navbar.md) : La barre de navigation du site : son nom, puis ses liens. Sur petit écran, un bouton ouvre les liens dans un drawer ; à partir du breakpoint choisi, ils passent dans la barre.
- [Pagination](components/pagination.md) : Les liens vers les pages d'une liste longue : une liste de liens dans un `<nav>`, sans JavaScript. Le site écrit les numéros, le framework ne calcule rien.
- [Spinner](components/spinner.md) : Un cercle qui tourne pendant un chargement, de la couleur et de la taille du texte. Toujours avec un texte, dans un `role="status"`.
- [Tab](components/tab.md) : Une rangée d'onglets qui affichent un panneau à la fois. Le HTML porte l'état de départ, le JavaScript du framework le change au clic et au clavier.
- [Table](components/table.md) : Un tableau de données natif : `table` sur le `<table>`, les autres balises sans classe. Des options qui se combinent, trois tailles, un `.theme-*` pour la couleur.
- [Toast](components/toast.md) : Des messages courts qui s'empilent dans un coin de l'écran, puis se ferment seuls. Le site ajoute le toast dans un conteneur ; le minuteur est en CSS.
- [Tooltip](components/tooltip.md) : Un court texte qui s'affiche au survol ou au focus clavier d'un bouton ou d'un lien : un `popover` natif, ouvert et fermé par le JavaScript du framework. Échap le ferme.

## Mise en page

- [Container](layouts/container.md) : Un bloc centré, avec une marge sur les côtés, qui s'arrête à une largeur maximum : `container`, ou `container-xs` à `-2xl` pour une largeur plus petite.
- [Grid](layouts/grid.md) : 12 colonnes en CSS Grid : `grid` sur le parent, `col-1` à `col-12` sur les enfants ; sans classe, un enfant prend toute la largeur.
- [Row](layouts/row.md) : 12 colonnes en flexbox : `row` sur le parent, `col`, `col-auto` ou `col-1` à `col-12` sur les enfants ; sans classe, un enfant prend toute la largeur.

## Utilitaires

- [Animation](utilities/animation.md) : Huit animations d'apparition, d'erreur et de chargement, une classe chacune, sans JavaScript ; coupées quand l'utilisateur demande moins d'animations.
- [Aspect ratio](utilities/aspect-ratio.md) : Les proportions d'une boîte, la hauteur suit la largeur : `aspect-ratio-1x1`, `-4x3`, `-16x9`, `-21x9` et `-auto`.
- [Border](utilities/border.md) : Les côtés (`border`, `border-x`, `border-top`…), l'épaisseur (`border-1` à `-5`), la couleur (`border-*`, `border-*-emphasis`) et les arrondis (`border-radius-*`).
- [Colors](utilities/colors.md) : Le fond par `bg-*` et `bg-*-subtle`, le texte à part : `color-*-contrast` sur un fond plein, `color-*-emphasis` pour un texte coloré, `color-*` pour une icône.
- [Cursor](utilities/cursor.md) : Le pointeur de la souris au survol : `cursor-pointer`, `cursor-help`, `cursor-grab`…
- [Display](utilities/display.md) : `d-none`, `d-inline`, `d-inline-block`, `d-block`, `d-flex`, `d-inline-flex` et `d-grid`, avec un préfixe pour afficher ou cacher selon l'écran.
- [Flex](utilities/flex.md) : Les propriétés du flex au nom complet : `flex-direction-*`, `justify-content-*`, `align-items-*`, `align-self-*`, `flex-wrap-*`, `flex-grow-*` et `flex-shrink-*`.
- [Gap](utilities/gap.md) : L'espace entre les enfants d'une grille ou d'un flex : `gap-*`, `row-gap-*` et `column-gap-*`, de 0 à 12 (`--space-*`).
- [Glass](utilities/glass.md) : `glass` : un fond translucide, clair ou foncé selon le thème, et ce qui est derrière flouté. Sur un composant sans couleur ou `-outline`, ou un bloc du site.
- [Object fit](utilities/object-fit.md) : Comment une image ou une vidéo remplit sa boîte : `object-fit-contain`, `-cover`, `-fill`, `-none` et `-scale-down`.
- [Opacity](utilities/opacity.md) : L'opacité d'un élément et de ses enfants : `opacity-0`, `-25`, `-50`, `-75` et `-100`.
- [Overflow](utilities/overflow.md) : Ce qui dépasse d'une boîte : `overflow-*`, `overflow-x-*` et `overflow-y-*`, en `auto`, `hidden`, `clip` ou `visible`.
- [Position](utilities/position.md) : `position-*`, les décalages (`top-*`, `bottom-*`, `start-*`, `end-*`, `inset-0`), le centrage `translate-middle` et `z-index-*`.
- [Shadows](utilities/box-shadow.md) : `box-shadow-none` et `box-shadow-xs` à `-xl`, de plus en plus hautes, d'une seule couleur.
- [Sizing](utilities/sizing.md) : Largeurs en pourcentage du parent (`w-25` à `w-100`, `w-auto`, `w-fit-content`), `min-w-0`, `h-100`, `h-100svh`, `min-h-0` et `min-h-100svh`.
- [Spacing](utilities/spacing.md) : Marges `m-*` et paddings `p-*` de 0 à 12, 0.25rem par cran (`--space-*`), en propriétés logiques.
- [Text](utilities/text.md) : Alignement, soulignement, casse, retour à la ligne et texte coupé : `text-align-*`, `text-decoration-*`, `text-transform-*`, `text-wrap-*`, `text-truncate` et `overflow-wrap-anywhere`.
- [Typography](utilities/font.md) : Tailles `fs-*`, interligne `line-height-*`, graisses `fw-*`, italique `fst-*` et `font-family-monospace`.
- [Vertical align](utilities/vertical-align.md) : L'alignement vertical d'un élément dans une ligne de texte ou dans une cellule de tableau : `vertical-align-*`.
- [Visibility](utilities/visibility.md) : `visibility-hidden` cache un élément en gardant sa place ; `visibility-visible` réaffiche un enfant d'un parent caché.
- [Visually hidden](utilities/visually-hidden.md) : Un texte caché à l'écran mais lu par les lecteurs d'écran : `visually-hidden`.

## Modèles

- [Tableau de bord](templates/dashboard.md) : Le back-office d'une boutique : un menu de côté toujours là sur grand écran, dans un drawer sur petit écran, les chiffres du mois, les dernières commandes et les objectifs.
- [Liste avec filtres](templates/members.md) : Une liste à gérer : une barre de navigation en haut, une recherche, des filtres dans un drawer, un tableau avec un menu d'actions par ligne, la pagination et un dialogue pour ajouter.
- [Tableau de projet](templates/projects.md) : Le suivi d'un projet : un menu de côté, trois vues en onglets (les tâches par étape, la liste, les fichiers) et un dialogue pour créer une tâche.
- [Réglages du compte](templates/settings.md) : Le compte d'un client : des onglets verticaux, un formulaire par onglet, des switchs, une zone pour supprimer le compte et un toast après l'enregistrement.
- [Connexion](templates/login.md) : Une page de connexion en deux moitiés : le club sur un fond plein, le formulaire à côté ; sur petit écran, le formulaire seul.
- [Page d'accueil](templates/landing.md) : La page d'accueil d'un site : une barre de navigation, ce qu'on vend et deux actions, des arguments, les étapes sur une bande de couleur, les tarifs, des avis, les questions et une inscription à la lettre.
