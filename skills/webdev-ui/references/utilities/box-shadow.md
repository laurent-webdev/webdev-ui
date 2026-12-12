# Shadows

`box-shadow-none` et `box-shadow-xs` à `-xl`, de plus en plus hautes, d'une seule couleur.

## Tailles

```html
<p class="border-radius-md box-shadow-xs p-4">box-shadow-xs</p>
<p class="border-radius-md box-shadow-sm p-4">box-shadow-sm</p>
<p class="border-radius-md box-shadow-md p-4">box-shadow-md</p>
<p class="border-radius-md box-shadow-lg p-4">box-shadow-lg</p>
<p class="border-radius-md box-shadow-xl p-4">box-shadow-xl</p>
```

## Une carte soulevée

La bordure sépare la carte du fond, l'ombre la soulève.

```html
<div class="card box-shadow-md">
    <div class="card-body">
        <p>Une carte avec une ombre.</p>
    </div>
</div>
```

## Retirer une ombre

Le dialogue, le drawer, le dropdown et le toast ont la leur.

```html
<div class="dropdown box-shadow-none" id="menu" popover>…</div>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --box-shadow-color | noir à 10 % (clair), 50 % (sombre) | couleur de toutes les ombres |
| --box-shadow-xs à -xl | de plus en plus hautes | une taille |

```css
/* Toutes les ombres, dans les deux thèmes */
:root { --box-shadow-color: light-dark(oklch(0 0 0 / 0.15), oklch(0 0 0 / 0.6)); }

/* Une taille */
:root { --box-shadow-md: 0 2px 8px var(--box-shadow-color); }

/* Un élément du site : redéfinir la taille, la couleur est lue dans :root */
.card-produit { --box-shadow-md: 0 2px 8px oklch(0.5 0.1 228 / 0.3); }
```

## Accessibilité

- Une ombre est décorative : presque invisible en sombre, retirée en contraste élevé. Ce qui montre un élément est une bordure.

## À éviter

```html
<!-- Non : un champ montré par son ombre seule (WCAG 1.4.11) -->
<input class="box-shadow-sm border-0" type="text" name="nom" aria-label="Nom">
<!-- Oui -->
<input class="form-input" type="text" name="nom" aria-label="Nom">
```

```css
/* Non : les --box-shadow-* sont calculées dans :root, avec la couleur de :root */
.card { --box-shadow-color: oklch(0.5 0.1 228 / 0.3); }

/* Oui : redéfinir la taille */
.card { --box-shadow-md: 0 2px 8px oklch(0.5 0.1 228 / 0.3); }
```

## Limites

- En sombre, une ombre se voit peu : séparer les blocs par une bordure ou un fond léger.
- Pas d'ombre au survol, colorée ou intérieure : dans le site.
