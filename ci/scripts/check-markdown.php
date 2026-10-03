<?php

echo "Vérification de la structure des fichiers Markdown...\n";

$failed = false;
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('.'));

foreach ($it as $file) {
    if ($file->isFile() && $file->getExtension() === 'md') {
        $path = $file->getPathname();
        if (str_contains($path, '/.git/') || str_contains($path, '/vendor/') || str_contains($path, '/node_modules/')) {
            continue;
        }
        if ($file->getSize() === 0) {
            echo "ERREUR : Fichier Markdown vide : $path\n";
            $failed = true;
        }
    }
}

if ($failed) {
    echo "ERREUR : Des fichiers Markdown vides ont été détectés.\n";
    exit(1);
}

echo "Tous les fichiers Markdown sont valides.\n";
