<?php

function sanitize(string $value) : string {
    return htmlspecialchars(strip_tags(trim($value)), ENT_NOQUOTES);
}
function getFileExtension(string $filename): string {
        // Récupère l'extension du fichier
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        // Validation des extensions autorisées pour les images
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        
        if (!in_array($extension, $allowedExtensions)) {
            throw new InvalidArgumentException("Extension de fichier non autorisée: {$extension}");
        }
        
        return $extension;
    }