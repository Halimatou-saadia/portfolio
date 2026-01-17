<?php
/**
 * Gestionnaire d'upload de fichiers
 * Gère l'upload sécurisé de photos
 */

function uploadPhoto($file) {
    // Vérifier que le fichier a été uploadé
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Aucun fichier uploadé ou erreur lors de l\'upload'];
    }

    // Vérifications
    $max_size = 5 * 1024 * 1024; // 5 MB
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $upload_dir = __DIR__ . '/../uploads/';

    // Créer le répertoire s'il n'existe pas
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Vérifier la taille
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'Le fichier est trop gros (max 5 MB)'];
    }

    // Vérifier le type MIME
    if (!in_array($file['type'], $allowed_types)) {
        return ['success' => false, 'message' => 'Type de fichier non autorisé. Utilisez: JPG, PNG, GIF, WebP'];
    }

    // Vérifier l'extension du fichier
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($file_ext, $allowed_ext)) {
        return ['success' => false, 'message' => 'Extension non autorisée'];
    }

    // Générer un nom unique pour le fichier
    $timestamp = time();
    $random = bin2hex(random_bytes(5));
    $new_filename = "photo_{$timestamp}_{$random}.{$file_ext}";
    $file_path = $upload_dir . $new_filename;

    // Vérifications de sécurité supplémentaires
    // Vérifier que c'est vraiment une image
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime_type, $allowed_types)) {
        return ['success' => false, 'message' => 'Le fichier n\'est pas une image valide'];
    }

    // Déplacer le fichier uploadé
    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        // Retourner le chemin relatif pour la base de données
        $relative_path = 'uploads/' . $new_filename;
        return ['success' => true, 'path' => $relative_path, 'message' => 'Photo uploadée avec succès'];
    } else {
        return ['success' => false, 'message' => 'Erreur lors de la sauvegarde du fichier'];
    }
}

/**
 * Supprimer une photo uploadée
 */
function deletePhoto($photo_path) {
    if (empty($photo_path) || strpos($photo_path, 'uploads/') === false) {
        return false;
    }
    
    $file_path = __DIR__ . '/../' . $photo_path;
    
    if (file_exists($file_path) && is_file($file_path)) {
        return unlink($file_path);
    }
    
    return false;
}
?>
