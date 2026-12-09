# Curseur

Le pointeur de la souris au survol : `cursor-pointer`, `cursor-help`, `cursor-grab`…

## Valeurs

Survoler chaque case.

```html
<p class="bg-primary-subtle p-2 cursor-auto">cursor-auto</p>
<p class="bg-primary-subtle p-2 cursor-pointer">cursor-pointer</p>
<p class="bg-primary-subtle p-2 cursor-help">cursor-help</p>
<p class="bg-primary-subtle p-2 cursor-progress">cursor-progress</p>
<p class="bg-primary-subtle p-2 cursor-wait">cursor-wait</p>
<p class="bg-primary-subtle p-2 cursor-grab">cursor-grab</p>
<p class="bg-primary-subtle p-2 cursor-grabbing">cursor-grabbing</p>
<p class="bg-primary-subtle p-2 cursor-text">cursor-text</p>
<p class="bg-primary-subtle p-2 cursor-copy">cursor-copy</p>
<p class="bg-primary-subtle p-2 cursor-alias">cursor-alias</p>
<p class="bg-primary-subtle p-2 cursor-none">cursor-none</p>
```

## Une case à cocher et son texte

Le libellé coche la case : la main le dit.

```html
<label class="cursor-pointer"><input class="form-checkbox" type="checkbox" name="demo-cursor"> Recevoir les nouveautés</label>
```

## À éviter

```html
<!-- Non : un faux bouton, sans focus au clavier ni rôle (WCAG 2.1.1 et 4.1.2) -->
<div class="cursor-pointer" onclick="…">Valider</div>
<!-- Oui : un bouton a déjà la main -->
<button class="btn" type="button">Valider</button>
```

## Limites

- Sans effet au tactile : il n'y a pas de pointeur.
- Pas de `cursor-not-allowed` : un élément désactivé a `pointer-events: none`, la souris passe au travers et garde la flèche.
- `cursor-none` masque le pointeur : seulement si autre chose le remplace (jeu, vidéo).
- `cursor-grab`, `-grabbing`, `-wait` et `-progress` suivent une action : le JS du site pose et retire la classe.
