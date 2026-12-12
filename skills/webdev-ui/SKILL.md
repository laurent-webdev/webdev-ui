---
name: webdev-ui
description: Écrire du HTML (pages, templates Twig, Blade, JSX, Vue…) avec le framework CSS/JS webdev-ui — les bonnes classes (btn-solid theme-primary, card, dialog, grid md:col-6, utilitaires au nom complet comme justify-content-space-between), le HTML natif et accessible attendu (dialog, details, popover, ARIA), la personnalisation par variables CSS, l'installation dans un nouveau projet. À utiliser dès qu'un projet charge webdev-ui.css ou webdev-ui.min.css, qu'on parle de webdev-ui, ou qu'on demande une page, un formulaire, une mise en page, un composant (bouton, carte, dialogue, drawer, navbar, onglets, tableau, toast, tooltip…) ou un thème dans un tel projet, même sans nommer le framework. Aussi pour relire ou corriger un template qui l'utilise, ou passer un template Bootstrap ou Tailwind à webdev-ui.
---

# webdev-ui

Un framework CSS/JS léger : le HTML natif, des variables CSS pour tout personnaliser, les thèmes clair et sombre, aucune dépendance. Ses noms ressemblent à ceux de Bootstrap, mais ne sont pas les mêmes : écrire de mémoire « à la Bootstrap » donne des classes qui n'existent pas. Ce skill dit comment l'utiliser bien ; le détail de chaque composant et utilitaire est dans `references/`.

Dans le dépôt du framework lui-même, ses `CLAUDE.md` et `.claude/rules/` passent avant ce skill.

## Méthode

1. **Trouver le CSS du framework dans le projet** (`webdev-ui.min.css` ou `webdev-ui.css`, hors `node_modules`) : c'est sa version qui fait foi. Absent : voir « Installer ».
2. **Avant d'écrire un composant, lire sa page** : `references/components/<nom>.md` (le sommaire est dans `references/index.md`). Le HTML attendu (balise, attributs ARIA, structure) compte autant que les classes : copier la structure de l'exemple, puis adapter le texte. Lire aussi sa section « À éviter ».
3. **Une page entière : partir d'un modèle** de `references/templates/` (`login`, `dashboard`, `landing`, `settings`, `members` : liste avec filtres, `projects` : tableau de projet). Chacun est une page complète, valide et accessible.
4. **Mise en page et détails : les utilitaires** (aide-mémoire plus bas, détail dans `references/utilities/` et `references/layouts/`). Ce qui manque va dans le CSS du site, avec les variables du framework.
5. **Vérifier les classes** avec le script du skill :

   ```bash
   python3 <dossier du skill>/scripts/check-classes.py --css <CSS du framework du projet> [--css <CSS du site>] <templates…>
   ```

   Sans `--css`, il lit le `assets/webdev-ui.min.css` du skill. Une classe inconnue est presque toujours une habitude de Bootstrap ou de Tailwind (tableau « Réflexes à oublier ») ; sinon une classe du site à définir.

## Installer

Copier `assets/webdev-ui.min.css` et `assets/webdev-ui.min.js` du skill dans les fichiers statiques du projet (`public/`, `static/`, `assets/`…, selon le projet), sans les modifier, puis :

```html
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Titre de la page</title>
        <link rel="stylesheet" href="css/webdev-ui.min.css">
        <script type="module" src="js/webdev-ui.min.js"></script>
    </head>
    <body>
        …
    </body>
</html>
```

- Le CSS du site se charge **après** celui du framework : ses `:root { --… }` remplacent ainsi ceux du framework (hors layer, à spécificité égale, le dernier gagne). Composants et utilitaires sont dans des `@layer` : le CSS du site gagne toujours sur eux, sans `!important`.
- Le JS ne sert qu'aux onglets (`data-tab`), aux toasts (`data-toast`), aux tooltips (`data-tooltip`), à la fermeture animée des dialogues et des drawers (`data-dialog`) et au clic à côté d'un dialogue dans Safari. Tout le reste marche sans.
- **Thème** : clair ou sombre selon le système. `data-theme="light"` ou `"dark"` sur `<html>` le force. Le framework n'a pas de bouton de bascule : le site garde le choix (`localStorage`) et le pose dans le `<head>`, avant le CSS, pour éviter un flash :

  ```html
  <script>
      const theme = localStorage.getItem('theme');
      if (theme === 'light' || theme === 'dark') document.documentElement.dataset.theme = theme;
  </script>
  ```

- Navigateurs : à jour depuis fin 2025 (Chrome et Edge 135, Firefox 144, Safari 26.2). `command` / `commandfor`, `popover`, `closedby` et le positionnement par ancre sont utilisés tels quels.

## Les règles

### Nommage des utilitaires

- **Le nom complet de la propriété CSS, puis la valeur** : `justify-content-space-between`, `text-align-center`, `flex-direction-column`, `border-radius-md`, `box-shadow-sm`, `vertical-align-middle`, `z-index-1`.
- **Seules abréviations** : `d` (display), `m` / `p` et leurs côtés (`t`, `b`, `s`, `e`, `x`, `y`), `w` / `h`, `fs` / `fw` / `fst`, `bg`, `border` (épaisseur et couleur).
- **`start` / `end`, jamais `left` / `right`** (propriétés logiques : `ms-2` = `margin-inline-start`). Et `start` plutôt que `flex-start`.
- **Échelle d'espacement : n × 0.25rem, de 0 à 12** (`p-4` = 1rem, `gap-6` = 1.5rem, `mt-12` = 3rem). Comme Tailwind, pas comme Bootstrap : ici `mb-3` vaut 0.75rem.

### Un composant = une variante + un thème

- **La variante seule**, jamais avec la classe de base : `<button class="btn-solid theme-primary">`, pas `btn btn-solid`. Variantes : `-solid` (fond plein), `-subtle` (fond léger), `-outline` (cadre), et pour le bouton `-text` et `-link`.
- **La classe au nom du composant est le composant sans couleur** : `btn`, `card`, `alert`, `badge`… (cadre gris, fond transparent, texte de la page). C'est le bon choix pour une action secondaire (« Annuler »).
- **Une variante sans `.theme-*` n'a pas de couleur** : c'est l'erreur la plus fréquente. Toujours `btn-solid theme-primary`, `alert-subtle theme-warning`…
- **Neuf couleurs** : `primary`, `secondary`, `accent`, `success`, `danger`, `warning`, `info`, `neutral` (gris), `inverse` (presque noir en clair, presque blanc en sombre).
- **Le thème s'hérite** : `.theme-danger` sur un parent colore tous les composants dedans ; celui d'un élément passe devant. Un `popover` ou un `<dialog>` n'est pas dans son bouton : il prend son propre `.theme-*`.
- **Sur un fond plein** (`bg-<couleur>`, `card-solid`, `alert-solid`, `dialog-solid`, `navbar-solid`) : seulement des `-solid` d'un autre thème (souvent `btn-solid theme-inverse`), les liens en `link color-inherit`, la croix en `btn-close-solid` du même thème. Jamais `-outline`, `-text` ni `-link` : ils sont faits pour le fond de la page.
- Choix courants : action principale `btn-solid theme-primary` ; secondaire `btn` ou `btn-outline theme-primary` ; destructive `btn-solid theme-danger` ; message `alert-subtle theme-<type>`.

### Tailles

- **Suffixe `xs`, `sm`, `md`, `lg`, `xl`**, ajouté à la classe du composant : `btn-solid btn-sm theme-primary`, `dialog dialog-lg`, `list list-sm`.
- Boutons, champs, pagination, croix : 24, 31, 36 et 41px de haut en `-xs`, `-sm`, `-md`, `-lg`. Un bouton et un champ de la même taille s'alignent. **Sans classe de taille, le composant suit le texte autour** : écrire la taille quand elle doit être fixe.
- Badge et spinner n'ont pas de taille : ils suivent le texte (`fs-*` sur le parent).
- Formulaire : `form-input-sm` sur un champ seul ; `form-sm` / `-md` / `-lg` sur un parent (un groupe, un formulaire) pour tout ce qu'il contient.

### Breakpoints : pour la mise en page seulement

- **Préfixe `xs:` (360px), `sm:` (576px), `md:` (768px), `lg:` (1024px), `xl:` (1280px), `2xl:` (1536px)** : « à partir de cette largeur ». Une classe sans préfixe vaut pour tous les écrans ; le plus grand préfixe qui correspond gagne.
- **Mobile d'abord** : `d-flex flex-direction-column md:flex-direction-row`. `sm:` ne veut pas dire « petit écran » : cacher sur téléphone s'écrit `d-none md:d-block`.
- Préfixes possibles : display, flex, `col-*`, marges, paddings, gaps, `w-*` / `h-*` / `min-*`, `aspect-ratio-*`, `position-*`, `text-align-*`, `navbar-expand`. **Jamais** : couleurs, bordures, ombres, opacité, typographie, tailles des composants (`md:btn-lg` n'existe pas).

### États : attributs natifs ou ARIA, jamais de classe

`disabled`, `open`, `checked`, `hidden`, `aria-current="page"`, `aria-selected="true"`, `aria-invalid="true"`. Pas de `active`, `is-active`, `show`, `selected` en classe. Pour afficher ou cacher en JS : l'attribut `hidden` (`element.hidden = false`), pas `d-none`.

### Couleurs des utilitaires

La couleur est dans le nom (pas de `.theme-*` pour les utilitaires) :

| Classe | Rôle |
|---|---|
| `bg-<c>` | fond plein, **toujours avec** `color-<c>-contrast` (noir ou blanc lisible dessus) |
| `bg-<c>-subtle` | fond léger ; le texte de la page reste lisible |
| `color-<c>-emphasis` | texte coloré lisible (sur la page et sur le fond léger) ; `color-neutral-emphasis` = texte secondaire |
| `color-<c>` | couleur brute : icônes et décoration seulement, trop claire pour du texte |
| `color-inherit` | la couleur du parent (un lien sur un fond plein) |
| `border border-<c>-emphasis` | un cadre coloré qui se voit ; `border-<c>` reste décoratif |

### Personnaliser : des variables CSS, dans le CSS du site

```css
:root {
    /* Une couleur et toutes ses dérivées : une valeur claire, une sombre */
    --color-primary: light-dark(oklch(0.55 0.15 150), oklch(0.7 0.15 150));
    /* Les arrondis de tous les composants */
    --border-radius-md: 0.5rem;
    /* Tous les boutons sans taille */
    --btn-padding-inline: 1.25rem;
}

/* Une taille, ou un élément du site */
.btn-lg { --btn-padding-inline: 1.5rem; }
.btn-hero { --btn-padding-inline: 2rem; }
```

- Globales (`--color-*`, `--space-*`, `--font-size-*`, `--border-radius-*`, `--box-shadow-*`, `--border-width`, `--focus-outline-*`) : `references/custom/variables.md`. Celles d'un composant (`--<composant>-padding-block`, `-inline`, `-border-radius`, `-border-width`…) : le tableau « Variables » de sa page.
- **Sur un bloc, changer la variable du composant, pas la globale** : `.encadre { --btn-border-radius: 0px; }`. Les variables des composants sont calculées dans `:root` et ne relisent pas une globale changée plus bas.
- **Une longueur à zéro s'écrit `0px`** : un `0` sans unité casse les `calc()` qui la lisent.
- **Couleurs en oklch dans `light-dark(clair, sombre)`** : sans `light-dark()`, la même couleur dans les deux thèmes.
- Les breakpoints sont des variables SCSS (`var()` ne marche pas dans une media query) : les changer demande les sources SCSS du framework (`references/custom/breakpoints.md`).
- **Ce que le framework n'a pas va dans le CSS du site**, avec ses variables (`var(--space-4)`, `var(--color-primary-emphasis)`, `var(--border-radius-md)`, `var(--border-color)`), jamais de couleur en dur ; une media query du site reprend les largeurs en rem (`@media (width >= 48rem)`). Ne jamais modifier `webdev-ui.css`.

## Composants

`theme` : accepte un `.theme-*`. Lire la page avant d'écrire le composant.

| Composant | HTML | Classes | Page |
|---|---|---|---|
| Bouton | `<button type="button">` pour une action, `<a href>` pour une page | `btn`, `btn-solid` / `-outline` / `-subtle` / `-text` / `-link`, `btn-xs` … `-lg` ; theme | `button.md` |
| Croix | `<button type="button" aria-label="Fermer">` vide | `btn-close`, `btn-close-solid` / `-subtle` / `-outline`, `btn-close-xs` … `-lg` ; theme | `btn-close.md` |
| Lien | `<a href>` (sans classe : style du navigateur) | `link` ; theme | `link.md` |
| Badge | `<span>`, quelques mots, pas cliquable | `badge`, `badge-solid` / `-subtle` / `-outline` ; theme | `badge.md` |
| Alerte | `<div>` + `<p>`, le texte dit le type (« Erreur : ») | `alert`, `alert-solid` / `-subtle` / `-outline` ; theme | `alert.md` |
| Carte | `<article>` ou `<div>`, `<img>` en enfant direct | `card`, `card-solid` / `-subtle` / `-outline`, `card-header`, `card-body` (obligatoire), `card-footer` ; theme | `card.md` |
| Accordéon | `<div>` + `<details name>` + `<summary>`, sans JS | `accordion`, `-solid` / `-subtle` / `-outline`, `accordion-body`, `accordion-xs` … `-lg` ; theme | `accordion.md` |
| Dialogue | `<dialog data-dialog aria-labelledby>` ouvert par `commandfor` + `command="show-modal"` | `dialog`, `-solid` / `-subtle` / `-outline`, `dialog-header` / `-body` / `-footer` (des `<div>`), `dialog-xs` … `-xl` ; theme | `dialog.md` |
| Drawer | `<dialog data-dialog>` comme le dialogue ; toujours visible : `<aside>` ou `<nav>` | `drawer-start` / `-end` / `-top` / `-bottom`, `drawer-header` / `-body` (pas de `drawer` seul ni de thème) | `drawer.md` |
| Dropdown | `<button popovertarget="id">` + `<div popover id>`, sans JS | `dropdown`, `dropdown-item` (sur `<a>` ou `<button>`) ; theme | `dropdown.md` |
| Liste | `<ul>` + `<li>` | `list`, `list-item` (sur le `<a>` ou `<button>` du `<li>`), `list-borderless`, `list-xs` … `-lg`, `list-unstyled` ; theme | `list.md` |
| Navbar | `<nav aria-label>`, les liens écrits deux fois : dans la barre et dans un drawer | `navbar` / `-subtle` / `-solid`, `md:navbar-expand`, `navbar-brand`, `navbar-list`, `navbar-item`, `navbar-toggle` ; theme | `navbar.md` |
| Onglets | `role="tablist" data-tab` + `role="tab"` + `role="tabpanel"`, état de départ dans le HTML | `tab`, `tab-item` ; theme | `tab.md` |
| Pagination | `<nav aria-label>` + `<ul>` + `<li>` | `pagination` / `-subtle` / `-solid`, `pagination-item`, `pagination-group`, `-sm` / `-md` / `-lg` ; theme | `pagination.md` |
| Tableau | `<div class="table-responsive" role="region" aria-labelledby tabindex="0">` + `<table>` + `<caption>` + `<th scope>` | `table`, `table-striped` / `-hover` / `-bordered` / `-borderless`, `table-sm` / `-md` / `-lg` ; theme sur `.table` | `table.md` |
| Toast | conteneur vide `popover="manual" data-toast role="status"`, toasts ajoutés par le JS du site | `toast-container` (+ `-top`, `-start`), `toast` / `-solid` / `-subtle` / `-outline` ; theme | `toast.md` |
| Tooltip | `<span class="tooltip" id role="tooltip" popover="manual" data-tooltip>` juste après le bouton, relié par `aria-describedby` (`aria-labelledby` sur un bouton à icône seule) ; texte seul, rien d'indispensable (pas de survol au doigt) | `tooltip`, `tooltip-solid`, `tooltip-subtle` ; theme (`theme-inverse` : le sombre classique) | `tooltip.md` |
| Spinner | `<span>` dans un `role="status" aria-live="polite"`, toujours avec un texte | `spinner` ; couleur `color-*-emphasis`, taille `fs-*` | `spinner.md` |
| Formulaire | champs natifs, libellé visible | `form-field`, `form-input` (+ `-sm` / `-md` / `-lg`), `form-checkbox`, `form-radio`, `form-range`, `form-switch` / `-solid` (+ tailles), `form-input-group` (+ `-text`), `form-sm` / `-md` / `-lg` ; theme | `form.md` |
| Fieldset | `<fieldset>` + `<legend>` en premier | `fieldset` | `fieldset.md` |

Les pages sont dans `references/components/`. Mise en page : `references/layouts/container.md`, `grid.md` et `row.md`.

## Mise en page

- **`container`** : centré, 96rem au plus, 1rem de marge ; `container-xs` … `-2xl` pour une largeur plus petite. Jamais un container dans un container. Une bande pleine largeur : le fond sur la `<section>`, le container dedans.
- **`grid`** : 12 colonnes, `col-1` … `col-12` sur les **enfants directs** ; un enfant sans classe prend toute la largeur ; espace 1rem, changé par `gap-*`. Toujours empiler sur téléphone : `md:col-6 lg:col-3`, pas `col-3` seul. Pas de décalage ni d'ordre.
- **`row`** (flexbox, comme Bootstrap, à part de `grid`) : `col-1` … `col-12` sur les enfants directs, plus `col` (partage la place) et `col-auto` (largeur du contenu) ; écarts 1rem changés par `g-*`, `gx-*`, `gy-*` (0 à 12, `md:g-4`), **jamais `gap-*`** (les largeurs ne suivraient pas). `justify-content-*` place les colonnes. Une rangée dans une rangée hérite des `g-*` de son parent.
- **Flex** : `d-flex` d'abord, sinon les classes du flex ne font rien ; `gap-*` sur le parent plutôt que des marges sur chaque enfant ; `min-w-0` sur l'enfant qui contient un mot long ; `flex-wrap-wrap` pour qu'une rangée passe à la ligne à 320px.
- Hauteur d'écran : `min-h-100svh` ; `h-100svh` seulement sur grand écran (`lg:h-100svh`), sinon le contenu manque de place sur un téléphone couché.

## Aide-mémoire des utilitaires

| Famille | Classes |
|---|---|
| Display | `d-none`, `d-inline`, `d-inline-block`, `d-block`, `d-flex`, `d-inline-flex`, `d-grid` |
| Flex | `flex-direction-row` / `-column`, `flex-wrap-wrap` / `-nowrap`, `justify-content-start` / `-center` / `-end` / `-space-between` / `-space-around` / `-space-evenly`, `align-items-start` / `-center` / `-end` / `-baseline` / `-stretch`, `align-self-*` (+ `auto`), `flex-grow-0` / `-1`, `flex-shrink-0` / `-1` |
| Espacements | `m-*`, `mt` `mb` `ms` `me` `mx` `my`, `p-*`, `pt` `pb` `ps` `pe` `px` `py` : 0 à 12, et `auto` pour les marges |
| Gap | `gap-*`, `row-gap-*`, `column-gap-*` : 0 à 12 |
| Largeur, hauteur | `w-25` / `-33` / `-50` / `-66` / `-75` / `-100` / `-auto` / `-fit-content`, `min-w-0`, `h-100`, `h-100svh`, `min-h-0`, `min-h-100svh` |
| Position | `position-static` / `-relative` / `-absolute` / `-fixed` / `-sticky`, `top-` `bottom-` `start-` `end-` `0` / `50` / `100`, `inset-0`, `translate-middle` (+ `-x`, `-y`), `z-index-0` … `-3` / `-auto` |
| Texte | `text-align-start` / `-center` / `-end`, `text-decoration-none` / `-underline`, `text-transform-uppercase` / `-lowercase` / `-capitalize` / `-none`, `text-wrap-wrap` / `-nowrap` / `-balance` / `-pretty`, `text-truncate`, `overflow-wrap-anywhere` |
| Typographie | `fs-xs` … `fs-lg` (12 à 18px), `fs-xl` … `fs-6xl` (titres, grandissent avec l'écran), `line-height-xs` … `-6xl`, `fw-light` / `-normal` / `-medium` / `-semibold` / `-bold`, `fst-italic` / `-normal`, `font-family-monospace` |
| Couleurs | `bg-<c>`, `bg-<c>-subtle`, `color-<c>`, `color-<c>-contrast`, `color-<c>-emphasis`, `color-inherit` |
| Bordures | `border`, `border-x` / `-y` / `-top` / `-bottom` / `-start` / `-end`, `border-0` … `-5` (px), `border-<c>`, `border-<c>-emphasis`, `border-radius-0` / `-xs` / `-sm` / `-md` / `-lg` / `-xl` / `-pill` / `-circle` |
| Ombres | `box-shadow-none`, `box-shadow-xs` … `-xl` |
| Divers | `opacity-0` / `-25` / `-50` / `-75` / `-100`, `overflow-*` / `overflow-x-*` / `overflow-y-*` (`auto`, `hidden`, `clip`, `visible`), `aspect-ratio-1x1` / `-4x3` / `-16x9` / `-21x9` / `-auto`, `object-fit-contain` / `-cover` / `-fill` / `-none` / `-scale-down`, `vertical-align-baseline` / `-top` / `-middle` / `-bottom` / `-text-top` / `-text-bottom`, `cursor-pointer` (et `auto`, `text`, `help`, `wait`, `progress`, `copy`, `alias`, `grab`, `grabbing`, `none`) |
| Effets | `glass` (fond translucide flouté, sur un composant sans couleur ou `-outline`, jamais `-solid`), `visually-hidden` (lu, pas affiché), `visibility-hidden` / `-visible`, `animation-fade-in` / `-scale-in` / `-shake` / `-spin` / `-slide-in-top` / `-bottom` / `-start` / `-end` |

- **Ordre des classes : tous les côtés, puis un axe, puis un côté**, le plus précis gagne : `m-4 mt-0`, `border border-2 border-primary-emphasis`.
- Titres : la balise suit la structure de la page, la taille vient de `fs-*` (`<h2 class="fs-lg">`). h1 = `3xl` … h6 = `sm` par défaut. `fs-*` règle aussi l'interligne.
- Cacher : `hidden` (attribut, à tous), `d-none md:d-block` (selon l'écran), `visually-hidden` (lu par les lecteurs d'écran), `visibility-hidden` (garde sa place).

## Accessibilité : ce que le HTML doit porter

Les pages faites avec le framework peuvent être à 100 dans Lighthouse et sans erreur au validateur W3C, si le HTML porte ces points :

- **Le bon élément** : `<button type="button">` pour une action, `<a href>` pour une page ; jamais une `<div>` cliquable. Un bouton sans texte (icône, croix, `navbar-toggle`) a un `aria-label`.
- **Pas d'ARIA qui double le natif** : pas d'`aria-expanded` sur `<summary>`, un bouton `popovertarget` ou un bouton qui ouvre un `<dialog>` ; pas de `role="menu"` sur un dropdown ; pas de `role="list"` sur une `.list`.
- **Dialogues** : toujours ouverts par `command="show-modal"`, jamais avec l'attribut `open` ; `aria-labelledby` vers le titre ; un bouton visible pour fermer ; `role="alertdialog"` et `autofocus` sur le choix sans risque pour une confirmation.
- **Formulaires** : un libellé visible relié par `for` / `id` (le placeholder n'est pas un libellé) ; `autocomplete` sur les champs personnels ; « (obligatoire) » écrit avec `required` ; une erreur = `aria-invalid="true"` + `aria-describedby` vers `<p class="fs-sm color-danger-emphasis">Erreur : …</p>` ; un groupe de cases ou de boutons radio dans `<fieldset class="fieldset form-field">` + `<legend>` ; le bouton d'envoi jamais désactivé en attendant ; switch : `role="switch"` sur la case.
- **Messages** : un message présent au chargement n'a pas de `role`. Affiché par le JS : dans une zone `role="status" aria-live="polite"` déjà dans la page, ou `role="alert"` seul (sans `aria-live`) pour une erreur urgente. Un spinner a toujours un texte, visible ou `visually-hidden`.
- **La couleur ne suffit jamais** : le texte dit le type (« Erreur : », « Succès : »), un badge a un texte, un nombre seul a son explication en `visually-hidden` (« 4<span class="visually-hidden"> non lus</span> »).
- **Navigation** : chaque `<nav>` a un `aria-label` différent ; `aria-current="page"` sur la page affichée.
- **Tableaux** : `<caption>`, `<th scope="col">` / `scope="row"`, nombres en `text-align-end`, le `<div class="table-responsive" role="region" aria-labelledby tabindex="0">` autour ; jamais un tableau pour mettre en page.
- **Une zone qui défile** (`overflow-*-auto`) : `tabindex="0"`, `role="region"` et un nom.
- **Le texte d'un lien dit où il mène** ; un lien dans un texte garde son soulignement.
- Images : `alt` (vide si décorative), `width` et `height`. Page : `lang` sur `<html>`.

## Réflexes à oublier

| Habitude | webdev-ui |
|---|---|
| `btn btn-primary`, `btn btn-outline-primary` | `btn-solid theme-primary`, `btn-outline theme-primary` |
| `btn btn-secondary` (bouton gris) | `btn` (sans couleur) |
| `row`, `col-md-6`, `col`, `g-3` | `row`, `md:col-6`, `col`, `g-3` |
| `d-md-none`, `hidden md:block` | `md:d-none`, `d-none md:d-block` |
| `text-center`, `text-end`, `text-nowrap`, `text-uppercase` | `text-align-center`, `text-align-end`, `text-wrap-nowrap`, `text-transform-uppercase` |
| `text-muted`, `text-secondary`, `text-gray-500` | `color-neutral-emphasis` |
| `text-primary`, `text-danger` | `color-primary-emphasis`, `color-danger-emphasis` |
| `text-white` sur un fond, `bg-dark text-white` | `bg-<c> color-<c>-contrast`, `bg-inverse color-inverse-contrast` |
| `bg-light`, `bg-body-tertiary`, `bg-gray-100` | `bg-neutral-subtle` |
| `justify-content-between`, `justify-between`, `items-center` | `justify-content-space-between`, `align-items-center` |
| `flex-column`, `flex-wrap`, `flex-fill` | `flex-direction-column`, `flex-wrap-wrap`, `flex-grow-1` |
| `ml-*`, `mr-*`, `pl-*`, `pr-*` | `ms-*`, `me-*`, `ps-*`, `pe-*` |
| `space-y-4` | `d-grid gap-4` sur le parent |
| `rounded`, `rounded-pill`, `rounded-circle`, `shadow` | `border-radius-md`, `border-radius-pill`, `border-radius-circle`, `box-shadow-md` |
| `fs-1` … `fs-6`, `lead`, `small`, `text-sm`, `font-semibold` | `fs-3xl` … `fs-sm` (les tailles des h1 à h6), `fs-lg`, `fs-sm`, `fs-sm`, `fw-semibold` |
| `align-middle`, `font-monospace`, `ratio ratio-16x9`, `z-3` | `vertical-align-middle`, `font-family-monospace`, `aspect-ratio-16x9`, `position-relative z-index-3` |
| `vh-100`, `min-vh-100`, `w-full`, `h-screen` | `h-100svh`, `min-h-100svh`, `w-100`, `h-100svh` |
| `sr-only` | `visually-hidden` |
| `active`, `is-active`, `show`, classe `disabled` | `aria-current="page"`, `aria-selected="true"`, `open`, attribut `disabled` |
| `form-control`, `form-select` | `form-input` (sur `input`, `select`, `textarea`) |
| `form-group`, `mb-3` autour d'un champ, `form-label` | `form-field` sur le parent, `<label>` sans classe |
| `form-check` + `form-check-input` | `<label><input type="checkbox"> Texte</label>`, dans un `fieldset` |
| `input-group`, `input-group-text` | `form-input-group`, `form-input-group-text` |
| `is-invalid` + `invalid-feedback` | `aria-invalid="true"` + `aria-describedby` vers le message |
| `modal` + `modal-dialog` + `modal-content` + `data-bs-toggle` | `<dialog class="dialog" data-dialog>` + `commandfor` / `command="show-modal"` |
| `offcanvas` | `<dialog class="drawer-start">` (ou `-end`, `-top`, `-bottom`) |
| `dropdown-menu` + `dropdown-toggle` | `<button popovertarget>` + `<div class="dropdown" popover>` |
| `data-bs-toggle="tooltip" data-bs-title="…"` | le `<span class="tooltip" role="tooltip" popover="manual" data-tooltip>` écrit après le bouton + `aria-describedby` |
| `nav nav-tabs` + `nav-link` | `tab` + `tab-item` avec les rôles ARIA et `data-tab` |
| `navbar-nav`, `nav-link`, `navbar-toggler`, `navbar-expand-md` | `navbar-list`, `navbar-item`, `navbar-toggle`, `md:navbar-expand` |
| `list-group` + `list-group-item(-action)` | `list` + `<li>`, `list-item` sur le lien |
| `page-item` + `page-link` | `<li>` sans classe + `pagination-item` |
| `alert alert-warning`, `badge bg-success` | `alert-subtle theme-warning`, `badge-solid theme-success` |
| `card-title`, `card-text`, `card-img-top` | `<h3 class="fs-md">`, `<p>`, `<img>` enfant direct de la carte |
| `accordion-item` + `accordion-button` + `collapse` | `<details>` + `<summary>` + `accordion-body` |
| `spinner-border` | `<span class="spinner">` dans un `role="status"` |
| `link-primary` | `link theme-primary` |
| `data-bs-theme="dark"` | `data-theme="dark"` sur `<html>` seulement |

## Ce qui n'existe pas

Ne pas l'inventer, ni l'ajouter par une classe au nom du framework :

- Pas d'`offset-*` ni d'`order-*` (l'ordre affiché doit suivre le HTML), pas de `container-fluid` (un bloc prend déjà toute la largeur), pas de `float-*`.
- Pas de marges négatives, de `text-align-justify`, de `line-height-1`, de `cursor-not-allowed`, de `overflow-scroll`, de `d-table`, de largeurs en `vw`, de z-index nommés (`<dialog>` et `popover` passent au-dessus de tout).
- Pas de tooltip, carrousel, barre de progression stylée (`<progress>` natif, coloré par `accent-color`), groupe de boutons, bouton à icône seule, lien désactivé, sous-menu, ni jeu d'icônes (SVG en `currentColor`, `aria-hidden="true"` si décoratif).
- Un besoin rare : une classe du site, écrite avec les variables du framework.

## Avant de rendre

- [ ] Le script ne trouve aucune classe inconnue (ou seulement des classes définies par le site).
- [ ] Chaque variante a son `.theme-*` (sur elle ou sur un parent) ; aucune classe de base avec sa variante.
- [ ] Sur un fond plein : seulement des `-solid` d'un autre thème, liens en `color-inherit`.
- [ ] Préfixes d'écran seulement sur la mise en page ; mobile d'abord ; rien ne déborde à 320px (`flex-wrap-wrap`, `min-w-0`, `table-responsive`).
- [ ] États en attributs (`disabled`, `aria-current`, `hidden`…), pas en classes.
- [ ] Le HTML suit l'exemple de la page du composant (rôles, `aria-labelledby`, `data-dialog`, `data-tab`, `data-tooltip`…), sans ARIA en double.
- [ ] Le CSS ajouté par le site lit les variables du framework et n'utilise pas `!important`.
