# Fieldset

Un groupe de champs dans un cadre gris et arrondi, nommé par sa légende.

## Par défaut

`fieldset` fait le cadre, `form-field` empile les choix.

```html
<fieldset class="fieldset form-field">
    <legend>Livraison</legend>
    <label><input type="radio" name="livraison" value="domicile" checked> À domicile</label>
    <label><input type="radio" name="livraison" value="relais"> En point relais</label>
</fieldset>
```

## Des cases à cocher

```html
<fieldset class="fieldset form-field">
    <legend>Recevoir</legend>
    <label><input type="checkbox" name="nouveautes" checked> Les nouveautés</label>
    <label><input type="checkbox" name="offres"> Les offres</label>
</fieldset>
```

## Des champs de texte

Un champ par `form-field`, l'écart entre eux par la grille.

```html
<fieldset class="fieldset d-grid gap-4">
    <legend>Adresse de livraison</legend>
    <div class="form-field">
        <label for="fieldset-rue">Rue</label>
        <input class="form-input" id="fieldset-rue" type="text" name="rue" autocomplete="address-line1">
    </div>
    <div class="form-field">
        <label for="fieldset-ville">Ville</label>
        <input class="form-input" id="fieldset-ville" type="text" name="ville" autocomplete="address-level2">
    </div>
</fieldset>
```

## Sans cadre

Sans `fieldset`, le cadre natif reste : `border-0 p-0` l'enlève, le groupe est toujours annoncé.

```html
<fieldset class="form-field border-0 p-0">
    <legend>Niveau</legend>
    <label><input type="radio" name="niveau" value="debutant" checked> Débutant</label>
    <label><input type="radio" name="niveau" value="confirme"> Confirmé</label>
</fieldset>
```

## Variables

| Variable | Défaut | Rôle |
| --- | --- | --- |
| --fieldset-padding-block | 0.75rem | haut et bas, entre le cadre et les champs |
| --fieldset-padding-inline | 1rem | côtés |
| --fieldset-border-radius | --border-radius-md | coins |
| --fieldset-border-width | --border-width | cadre |

```css
/* Tous les fieldsets : plus d'espace autour des champs */
:root {
    --fieldset-padding-block: 1rem;
    --fieldset-padding-inline: 1.25rem;
}

/* Un fieldset du site */
.fieldset-paiement { --fieldset-border-radius: 0px; }
```

## Accessibilité

- Un `<fieldset>` pour chaque groupe de boutons radio ou de cases : le lecteur d'écran annonce sa `<legend>` en entrant dans le groupe (WCAG 1.3.1).
- La `<legend>` en premier enfant, toujours : sans elle, le groupe n'a pas de nom.
- Le cadre est décoratif : c'est la légende qui nomme le groupe.

## À éviter

```html
<!-- Non : un texte n'est pas une légende, le groupe n'est pas annoncé -->
<div class="fieldset form-field">
    <p>Livraison</p>
    <label><input type="radio" name="livraison"> À domicile</label>
</div>
<!-- Oui -->
<fieldset class="fieldset form-field">
    <legend>Livraison</legend>
    <label><input type="radio" name="livraison"> À domicile</label>
</fieldset>
```

```html
<!-- Non : sans legend, le groupe n'a pas de nom ; role="group" est inutile, c'est déjà le rôle du fieldset -->
<fieldset class="fieldset" role="group">
    <label><input type="checkbox" name="offres"> Les offres</label>
</fieldset>
```

## Limites

- La légende reste native, posée sur le trait du cadre.
- Pas de couleurs ni de tailles : le cadre est gris ; les champs changent de taille par `form-sm` / `form-lg` sur le groupe.
