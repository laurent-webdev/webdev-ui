<?php

namespace App\Command;

use App\Service\DocPages;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

// Le skill webdev-ui (skills/webdev-ui à la racine du dépôt) : SKILL.md et scripts/ s'écrivent à la main,
// references/ (les pages de la doc en Markdown, une par fichier) et assets/ (les deux fichiers de dist/) sont écrits ici
#[AsCommand(name: 'app:skill', description: 'Regénère references/ et assets/ du skill webdev-ui depuis la doc et dist/')]
final class SkillCommand
{
    public function __construct(
        private readonly DocPages $pages,
        #[Autowire('%kernel.project_dir%/..')]
        private readonly string $root,
    ) {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $skill = $this->root . '/skills/webdev-ui';
        $references = $skill . '/references';

        // Tout references/ est regénéré : une page retirée de la doc disparaît aussi du skill
        $this->remove($references);

        $sections = $this->pages->sections();

        // Adresse d'une page (/components/button) → son fichier (components/button.md)
        $files = [];
        foreach ($sections as $section) {
            foreach ($section['pages'] as $page) {
                $files[parse_url($page['url'], PHP_URL_PATH)] = ltrim(parse_url($page['url'], PHP_URL_PATH), '/') . '.md';
            }
        }

        $index = "# webdev-ui : les pages de la doc\n\nUne page par fichier, dans le dossier de sa section.\n";
        $count = 0;
        foreach ($sections as $section) {
            $index .= "\n## " . $section['label'] . "\n\n";
            foreach ($section['pages'] as $page) {
                $file = $files[parse_url($page['url'], PHP_URL_PATH)];
                $markdown = $this->links('# ' . $page['title'] . "\n\n" . $page['markdown'] . "\n", $page['url'], $files);

                if (!is_dir(dirname($references . '/' . $file))) {
                    mkdir(dirname($references . '/' . $file), 0o775, true);
                }
                file_put_contents($references . '/' . $file, $markdown);
                $index .= '- [' . $page['title'] . '](' . $file . ')' . ($page['intro'] ? ' : ' . $page['intro'] : '') . "\n";
                $count++;
            }
        }
        file_put_contents($references . '/index.md', $index);

        // Le CSS et le JS de la même version que la doc : le skill les installe dans un nouveau projet
        if (!is_dir($skill . '/assets')) {
            mkdir($skill . '/assets', 0o775, true);
        }
        copy($this->root . '/dist/css/webdev-ui.min.css', $skill . '/assets/webdev-ui.min.css');
        copy($this->root . '/dist/js/webdev-ui.min.js', $skill . '/assets/webdev-ui.min.js');

        $io->success($count . ' pages dans skills/webdev-ui/references/, webdev-ui.min.css et .min.js dans skills/webdev-ui/assets/.');

        return 0;
    }

    // Les liens vers une page de la doc deviennent des liens vers son fichier ; les autres liens de la doc (accueil, modèle ouvert seul) gardent leur texte seul
    private function links(string $markdown, string $url, array $files): string
    {
        $origin = substr($url, 0, strlen($url) - strlen(parse_url($url, PHP_URL_PATH)));

        return preg_replace_callback('/\[([^\]]*)\]\(([^)\s]+)\)/', function (array $match) use ($origin, $files): string {
            [, $text, $href] = $match;
            if (!str_starts_with($href, $origin . '/')) {
                return $match[0];
            }
            $path = parse_url($href, PHP_URL_PATH);
            $anchor = parse_url($href, PHP_URL_FRAGMENT);
            if (!isset($files[$path])) {
                return $text;
            }

            return '[' . $text . '](../' . $files[$path] . ($anchor ? '#' . $anchor : '') . ')';
        }, $markdown);
    }

    // Supprime un dossier et tout ce qu'il contient
    private function remove(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }
        $items = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($items as $item) {
            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }
        rmdir($directory);
    }
}
