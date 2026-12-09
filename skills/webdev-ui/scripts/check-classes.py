#!/usr/bin/env python3
# Liste les classes des templates qui n'existent dans aucun des CSS donnés (souvent une classe de Bootstrap ou de Tailwind),
# et les composants écrits avec leur variante (« btn btn-solid ») : la variante s'utilise seule.
# Usage : python3 check-classes.py [--css fichier.css]... chemin...
# Sans --css : le webdev-ui.min.css du skill. Avec : seulement ceux donnés (le CSS du framework du projet, celui du site).

import argparse
import re
import sys
from pathlib import Path

TEMPLATE_EXTENSIONS = {'.html', '.htm', '.twig', '.php', '.vue', '.svelte', '.astro', '.jsx', '.tsx', '.njk', '.liquid', '.hbs', '.erb'}
SKIPPED_FOLDERS = {'node_modules', 'vendor', '.git', 'var'}
VARIANTS = ('solid', 'subtle', 'outline', 'text', 'link')

# Les classes définies dans un CSS : les « .nom » des sélecteurs, sans les commentaires ni les chaînes (url(), content)
def css_classes(path):
    css = path.read_text(encoding='utf-8', errors='replace')
    css = re.sub(r'/\*.*?\*/', '', css, flags=re.S)
    css = re.sub(r'"(?:\\.|[^"\\])*"|\'(?:\\.|[^\'\\])*\'', '""', css)
    classes = set()
    # Le texte avant chaque « { » : un sélecteur ou une règle @ ; le lookbehind ne consomme pas le « { » ou le « } » d'avant
    for prelude in re.findall(r'(?:^|(?<=[{};]))\s*([^{};]*)\{', css):
        if prelude.strip().startswith('@'):
            continue
        for name in re.findall(r'\.((?:\\[0-9a-fA-F]{1,6} ?|\\.|[-_a-zA-Z0-9])+)', prelude):
            classes.add(unescape(name))
    return classes

# « md\:d-flex » → « md:d-flex », « \32 xl\:d-flex » → « 2xl:d-flex »
def unescape(name):
    name = re.sub(r'\\([0-9a-fA-F]{1,6}) ?', lambda match: chr(int(match.group(1), 16)), name)
    return re.sub(r'\\(.)', r'\1', name)

# Les fichiers de templates d'un chemin (un fichier, ou un dossier parcouru en entier)
def template_files(path):
    if path.is_file():
        yield path
        return
    for file in sorted(path.rglob('*')):
        if file.is_file() and file.suffix in TEMPLATE_EXTENSIONS and not SKIPPED_FOLDERS & set(file.parts):
            yield file

# Chaque attribut class (ou className) d'un fichier : sa ligne et ses classes
def class_attributes(text):
    for match in re.finditer(r'\b(?:class|className)\s*=\s*("([^"]*)"|\'([^\']*)\')', text):
        value = match.group(2) if match.group(2) is not None else match.group(3)
        # Une expression ({{ }}, {% %}, <?= ?>, ${ }) n'est pas une classe : la classe qui la touche est sautée (theme-{{ color }})
        value = re.sub(r'\{\{.*?\}\}|\{%.*?%\}|\{#.*?#\}|<\?.*?\?>|\$\{.*?\}', '\0', value, flags=re.S)
        line = text.count('\n', 0, match.start()) + 1
        yield line, [name for name in value.split() if '\0' not in name]

def main():
    parser = argparse.ArgumentParser(description="Classes inconnues dans des templates qui utilisent webdev-ui.")
    parser.add_argument('--css', action='append', type=Path, help='un CSS dont les classes existent (à répéter)')
    parser.add_argument('paths', nargs='+', type=Path, help='fichiers ou dossiers de templates')
    args = parser.parse_args()

    css_files = args.css or [Path(__file__).resolve().parent.parent / 'assets' / 'webdev-ui.min.css']
    known = set()
    for css_file in css_files:
        known |= css_classes(css_file)

    problems = 0
    for path in args.paths:
        for file in template_files(path):
            text = file.read_text(encoding='utf-8', errors='replace')
            for line, names in class_attributes(text):
                for name in names:
                    if name not in known:
                        print(f'{file}:{line}: classe inconnue « {name} »')
                        problems += 1
                    if any(f'{name}-{variant}' in names for variant in VARIANTS) and name in known:
                        print(f'{file}:{line}: « {name} » avec sa variante : la variante s\'utilise seule')
                        problems += 1

    print(f'{problems} problème(s), classes lues dans : {", ".join(str(css_file) for css_file in css_files)}')
    return 1 if problems else 0

if __name__ == '__main__':
    sys.exit(main())
