# Texte

Alignement, soulignement, casse, retour à la ligne et texte coupé : `text-align-*`, `text-decoration-*`, `text-transform-*`, `text-wrap-*`, `text-truncate` et `overflow-wrap-anywhere`.

## Alignement

```html
<p class="text-align-start">text-align-start</p>
<p class="text-align-center">text-align-center</p>
<p class="text-align-end">text-align-end</p>
<p class="text-align-center md:text-align-start">text-align-center md:text-align-start : centré sur téléphone</p>
```

## Un menu sans soulignement

Seul dans un menu, un lien se reconnaît sans soulignement.

```html
<nav class="d-flex gap-4" aria-label="Exemple">
    <a class="link text-decoration-none" href="#">Accueil</a>
    <a class="link text-decoration-none" href="#">Contact</a>
</nav>
```

## Casse

```html
<p class="text-transform-uppercase">écrit en minuscules dans le HTML</p>
<p class="text-transform-lowercase">Écrit Avec Des Majuscules Dans Le HTML</p>
<p class="text-transform-capitalize">la première lettre de chaque mot</p>
<p class="text-transform-uppercase">Un parent en majuscules, <span class="text-transform-none">un enfant sans</span></p>
```

## Titres et paragraphes équilibrés

`text-wrap-balance` égalise les lignes ; `text-wrap-pretty` évite un mot seul sur la dernière.

```html
<p class="fs-xl text-wrap-balance">Un titre assez long pour passer sur deux lignes</p>
<p class="text-wrap-pretty">Un paragraphe dont le dernier mot pourrait se retrouver tout seul sur la dernière ligne, selon la largeur de l'écran.</p>
```

## Sur une seule ligne

Le bouton garde son texte sur une ligne ; sur un petit écran, il passe sous le nom.

```html
<div class="d-flex flex-wrap-wrap align-items-center gap-2">
    <p class="flex-grow-1">Un nom de produit assez long, qui passe sur plusieurs lignes</p>
    <button class="btn-solid theme-primary text-wrap-nowrap" type="button">Ajouter au panier</button>
</div>
```

## Texte coupé

Une ligne, et trois points ; dans un flex, il rétrécit sans `min-w-0`.

```html
<div class="d-flex align-items-center gap-2">
    <p class="text-truncate"><a class="link" href="#">Un titre d'article très long, qui ne tient pas sur une ligne à côté du bouton</a></p>
    <button class="btn flex-shrink-0" type="button">Enregistrer</button>
</div>
```

## Mots longs

`overflow-wrap-anywhere` coupe une adresse, dans un flex ou une cellule de tableau.

```html
<div class="d-flex gap-2">
    <p class="fw-semibold flex-shrink-0">E-mail</p>
    <p class="overflow-wrap-anywhere">prenom.nom-de-famille@un-nom-de-domaine-assez-long.fr</p>
</div>
```

## Accessibilité

- Dans un texte, un lien garde son soulignement : sans lui, il ne se voit que par sa couleur (WCAG 1.4.1).
- `text-truncate` cache la fin à l'écran (les lecteurs d'écran la lisent) : le texte entier se lit ailleurs. `title` ne s'affiche ni au clavier ni au tactile.
- Un long texte en majuscules se lit mal, surtout avec une dyslexie : les majuscules pour quelques mots.

## À éviter

```html
<!-- Non : un lien sans soulignement au milieu d'un texte -->
<p>Lisez <a class="link text-decoration-none" href="…">nos conditions</a> avant de commander.</p>
<!-- Oui -->
<p>Lisez <a class="link" href="…">nos conditions</a> avant de commander.</p>
```

```html
<!-- Non : le soulignement ne s'hérite pas -->
<nav class="text-decoration-none">…</nav>
<!-- Oui : sur chaque lien -->
<a class="link text-decoration-none" href="…">…</a>
```

```html
<!-- Non : un texte souligné se prend pour un lien -->
<span class="text-decoration-underline">Important</span>
<!-- Oui -->
<strong>Important</strong>
```

```html
<!-- Non : un long texte sur une ligne dépasse de l'écran sur téléphone (WCAG 1.4.10) -->
<p class="text-wrap-nowrap">Un long texte…</p>
<!-- Oui : quelques mots -->
<button class="btn text-wrap-nowrap" type="button">Ajouter au panier</button>
```

```html
<!-- Non : text-truncate demande un bloc -->
<p>Un texte avec <span class="text-truncate">un morceau coupé</span></p>
<!-- Oui -->
<p class="text-truncate">Un texte coupé…</p>
```

## Limites

- Le reset met déjà `text-wrap: balance` sur les titres et `pretty` sur `p`, `li`, `figcaption`, `blockquote` et `dd`.
- `text-wrap-balance` n'équilibre que les textes courts (6 lignes au plus dans Chrome) ; `text-wrap-pretty` n'est pas encore dans tous les navigateurs.
- `text-truncate` coupe une seule ligne ; un lien `text-decoration-none` ne change plus au survol.
- `text-transform-capitalize` met une majuscule à chaque mot, à l'anglaise.
- Seul l'alignement a un préfixe d'écran. Pas de `justify`, de `left` / `right` ni de texte barré (`<s>`, `<del>`).
