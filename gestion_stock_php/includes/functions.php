<?php

function uploadImage($fileInputName, $targetDir)
{
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $file = $_FILES[$fileInputName];
    $fileName = basename($file['name']);
    $targetFilePath = $targetDir . $fileName;

    // Vérifier l'extension du fichier
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    if (!in_array($fileExtension, $allowedExtensions)) {
        return false;
    }

    // Déplacer le fichier uploadé vers le répertoire cible
    if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
        return $targetFilePath;
    }

    return false;
}

function deleteImage($filePath)
{
    if (file_exists($filePath)) {
        unlink($filePath);
    }
}
?>