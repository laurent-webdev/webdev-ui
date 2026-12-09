<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    #[Route('', name: 'app_main')]
    public function index(): Response
    {
        return $this->render('main/index.html.twig');
    }

    // Tous les exemples à tester, sur une seule page
    #[Route('/test', name: 'app_test')]
    public function test(): Response
    {
        return $this->render('test.html.twig');
    }

    // Le skill Claude Code (skills/webdev-ui du dépôt), zippé à chaque demande : toujours celui de la doc en ligne, aucun .zip dans le dépôt
    #[Route('/webdev-ui-skill.zip', name: 'app_skill_zip')]
    public function skillZip(): BinaryFileResponse
    {
        $skill = $this->getParameter('kernel.project_dir') . '/../skills/webdev-ui';
        $file = tempnam(sys_get_temp_dir(), 'webdev-ui-skill');

        $zip = new \ZipArchive();
        $zip->open($file, \ZipArchive::OVERWRITE);
        $paths = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($skill, \FilesystemIterator::SKIP_DOTS));
        foreach ($paths as $path) {
            // Dans un dossier webdev-ui/ : dézippé dans ~/.claude/skills, il donne ~/.claude/skills/webdev-ui
            $zip->addFile($path->getPathname(), 'webdev-ui/' . substr($path->getPathname(), strlen($skill) + 1));
        }
        $zip->close();

        $response = $this->file($file, 'webdev-ui-skill.zip')->deleteFileAfterSend();
        $response->headers->set('Content-Type', 'application/zip');

        return $response;
    }
}
