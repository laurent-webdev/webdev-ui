# Connexion

Une page de connexion en deux moitiés : le club sur un fond plein, le formulaire à côté ; sur petit écran, le formulaire seul.

Ouvrir le modèle

## Ce qu'il utilise

- [Grille](../layouts/grid.md) : les deux moitiés (`lg:col-6`), sans écart (`gap-0`).
- [Couleurs](../utilities/colors.md) : le fond plein et son texte : toujours la paire `bg-secondary color-secondary-contrast`.
- [Container](../layouts/container.md) : `container-xs` : le formulaire à 360px de large au plus.
- [Formulaire](../components/form.md) : `autocomplete` sur chaque champ : le gestionnaire de mots de passe les remplit.

## Le code

La page entière, à copier. Les deux fichiers du framework sont chargés comme dans Installer.

```html
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Connexion · Les Cimes</title>
        <meta name="description" content="Connexion à l'espace adhérent du club de randonnée Les Cimes.">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="stylesheet" href="css/webdev-ui.min.css">
        <script type="module" src="js/webdev-ui.min.js"></script>
    </head>
    <body>
        <!-- Deux moitiés à partir de lg : le club sur un fond plein, le formulaire ; avant, le formulaire seul -->
        <div class="grid gap-0 min-h-100svh">
            <aside class="d-none lg:d-flex flex-direction-column justify-content-space-between gap-10 p-12 bg-secondary color-secondary-contrast lg:col-6" aria-label="Le club">
                <p class="fs-xl fw-bold">Les Cimes</p>
                <blockquote class="fs-4xl fw-medium text-wrap-balance">
                    <p>Le dimanche matin, on marche ensemble depuis 1987.</p>
                </blockquote>
                <p>Prochaine sortie : Lac du Salagou, samedi <time datetime="2026-11-22T09:00">22 novembre à 9 h</time>, 14 km.</p>
            </aside>

            <main class="d-flex align-items-center py-12 lg:col-6">
                <div class="container-xs w-100">
                    <p class="fs-xl fw-bold lg:d-none">Les Cimes</p>
                    <h1 class="fs-2xl mt-8 lg:mt-0">Connexion à l'espace adhérent</h1>
                    <p class="color-neutral-emphasis mt-2">Pas encore adhérent ? <a class="link theme-secondary" href="#">Rejoindre le club</a></p>

                    <form class="d-flex flex-direction-column gap-4 mt-8" method="post">
                        <div class="form-field">
                            <label for="connexion-email">E-mail</label>
                            <input class="form-input" id="connexion-email" type="email" name="email" autocomplete="username" required>
                        </div>
                        <div class="form-field">
                            <!-- Le lien à côté du libellé : lu après lui, avant le champ -->
                            <div class="d-flex flex-wrap-wrap align-items-baseline justify-content-space-between column-gap-3">
                                <label for="connexion-mot-de-passe">Mot de passe</label>
                                <a class="link theme-secondary fs-sm" href="#">Mot de passe oublié ?</a>
                            </div>
                            <input class="form-input" id="connexion-mot-de-passe" type="password" name="mot-de-passe" autocomplete="current-password" required>
                        </div>
                        <label class="align-self-start"><input class="form-checkbox theme-secondary" type="checkbox" name="rester-connecte"> Rester connecté sur cet appareil</label>
                        <button class="btn-solid btn-lg theme-secondary" type="submit">Se connecter</button>
                    </form>

                    <p class="fs-sm color-neutral-emphasis mt-8">Un souci pour vous connecter ? Écrivez au secrétariat : <a class="link color-inherit" href="mailto:secretariat@exemple.fr">secretariat@exemple.fr</a></p>
                </div>
            </main>
        </div>
    </body>
</html>
```
