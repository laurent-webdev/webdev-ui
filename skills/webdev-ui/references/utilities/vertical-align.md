# Vertical-align

L'alignement vertical d'un élément dans une ligne de texte ou dans une cellule de tableau : `vertical-align-*`.

## Dans une ligne de texte

Un carré de 24px à côté du texte.

```html
<p>Texte xg <svg class="color-primary vertical-align-baseline" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><rect width="24" height="24" fill="currentColor"/></svg> baseline</p>
<p>Texte xg <svg class="color-primary vertical-align-top" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><rect width="24" height="24" fill="currentColor"/></svg> top</p>
<p>Texte xg <svg class="color-primary vertical-align-middle" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><rect width="24" height="24" fill="currentColor"/></svg> middle</p>
<p>Texte xg <svg class="color-primary vertical-align-bottom" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><rect width="24" height="24" fill="currentColor"/></svg> bottom</p>
<p>Texte xg <svg class="color-primary vertical-align-text-top" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><rect width="24" height="24" fill="currentColor"/></svg> text-top</p>
<p>Texte xg <svg class="color-primary vertical-align-text-bottom" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><rect width="24" height="24" fill="currentColor"/></svg> text-bottom</p>
```

## Dans un tableau

Une cellule est centrée par défaut, dans `table` aussi ; sur un `<tbody>` ou un `<tr>`, la classe vaut pour toutes ses cellules (sans effet sur le `<table>`).

```html
<table>
    <tbody>
        <tr>
            <th class="border p-2" scope="row">Trois<br>lignes<br>de texte</th>
            <td class="border p-2 vertical-align-top">vertical-align-top</td>
            <td class="border p-2">sans classe</td>
            <td class="border p-2 vertical-align-bottom">vertical-align-bottom</td>
        </tr>
    </tbody>
</table>
```

## À éviter

```html
<!-- Non : sans effet sur un enfant flex ou grid -->
<div class="d-flex"><img class="vertical-align-middle" src="…" alt="…"></div>
<!-- Oui -->
<div class="d-flex align-items-center"><img src="…" alt="…"></div>
```

```html
<!-- Non : vertical-align ne centre pas un bloc dans son parent -->
<div class="vertical-align-middle">…</div>
<!-- Oui -->
<div class="d-flex align-items-center">…</div>
```

## Limites

- `middle` aligne sur le milieu des minuscules : une icône peut paraître un peu haute ou basse selon la police.
- Pas de `sub` ni de `super` : les balises `<sub>` et `<sup>`.
