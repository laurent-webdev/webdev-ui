# Lien

`link` sur un `<a>` : souligné, de la couleur du texte autour ; un `.theme-*` pour la couleur. Sans la classe, un `<a>` garde le style du navigateur.

## Par défaut

```html
<p>Lire <a class="link" href="#">les conditions de vente</a> avant de commander.</p>
```

## La couleur du texte autour

```html
<p class="color-danger-emphasis">Un texte coloré : <a class="link" href="#">le lien</a> prend sa couleur.</p>
<p class="bg-primary color-primary-contrast p-4">Sur un fond plein : <a class="link" href="#">le lien</a> aussi.</p>
```

## Couleurs

```html
<a class="link theme-primary" href="#">Primary</a>
<a class="link theme-secondary" href="#">Secondary</a>
<a class="link theme-accent" href="#">Accent</a>
<a class="link theme-success" href="#">Success</a>
<a class="link theme-danger" href="#">Danger</a>
<a class="link theme-warning" href="#">Warning</a>
<a class="link theme-info" href="#">Info</a>
<a class="link theme-neutral" href="#">Neutral</a>
<a class="link theme-inverse" href="#">Inverse</a>
```

## Couleur sur un parent

Tous les liens prennent la couleur du parent ; celui qui a son `.theme-*` garde le sien.

```html
<p class="theme-danger">
    <a class="link" href="#">Supprimer le compte</a> ou <a class="link theme-primary" href="#">revenir au profil</a>.
</p>
```

## Survol et clic

Le soulignement s'épaissit (1, 2 puis 3px), la couleur ne change pas. `btn-link` fait pareil.

```html
<a class="link theme-primary" href="#">Un lien</a>
<button class="btn-link theme-primary" type="button">Un bouton btn-link</button>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --text-decoration-thickness | max(1px, 0.0625rem, 0.04em) | soulignement au repos (×2 au survol, ×3 au clic) |
| --text-underline-offset | 0.15em | distance entre le texte et le soulignement |

```css
/* Tous les liens sans thème en primary (sur un fond plein, ajouter color-inherit) */
:root { --link-theme-emphasis: var(--color-primary-emphasis); }

/* Un soulignement plus épais : 2, 4 et 6px */
:root { --text-decoration-thickness: 2px; }

/* Un lien du site */
.lien-aere { --text-underline-offset: 0.3em; }
```

## Accessibilité

- Le soulignement montre le lien sans passer par la couleur (WCAG 1.4.1) : le garder dans un texte.
- Le texte du lien dit où il mène, pas « cliquez ici » (WCAG 2.4.4).
- `<a href>` pour changer de page, `<button>` pour une action.

## À éviter

```html
<!-- Non : sans link, .theme-* ne fait rien -->
<a class="theme-primary" href="/aide">Aide</a>
<!-- Oui -->
<a class="link theme-primary" href="/aide">Aide</a>
```

```html
<!-- Non : dans un texte, sans soulignement, le lien ne se voit plus -->
<p>Lire <a class="link text-decoration-none" href="/aide">l'aide</a> avant de continuer.</p>
<!-- Oui : sans soulignement seulement seul sur sa ligne (un menu) -->
<p>Lire <a class="link" href="/aide">l'aide</a> avant de continuer.</p>
```

```html
<!-- Non : sous un .theme-*, le lien prend la couleur emphasis, peu lisible sur le fond plein -->
<div class="card-solid theme-primary">
    <a class="link" href="#">Voir</a>
</div>
<!-- Oui : color-inherit (pareil dans alert-solid et dialog-solid) -->
<div class="card-solid theme-primary">
    <a class="link color-inherit" href="#">Voir</a>
</div>
```

```html
<!-- Non : une action dans un lien -->
<a class="link" href="#" onclick="supprimer()">Supprimer</a>
<!-- Oui -->
<button class="btn-link" type="button">Supprimer</button>
```

## Limites

- Un `<a>` sans `link` suit le navigateur, même sur un fond plein, où il peut être illisible.
- Au survol et au clic, le soulignement passe sur le bas des g, p et y.
- Pas de lien désactivé.
