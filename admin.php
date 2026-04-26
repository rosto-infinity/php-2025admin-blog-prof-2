<?php

declare(strict_types=1);


session_start();
require_once 'database/database.php';
require_once 'helpers.php';

// Vérifiez les autorisations d'accès à la page
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();

}

// Récupération des données des entrées de l'utilisateur
if (isset($_POST['add-article'])) {
    $title = clean_input((string) ($_POST['title'] ?? ''));
    $slug = createSlug($title);
    $introduction = clean_input((string) ($_POST['introduction'] ?? ''));
    $content = $_POST['content'];
    $imagePath = null;

    // Traitement de l'image
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $path = 'storage/articles/';

        $error = match(true) {
            !in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']) => "Format d'image non supporté.",
            $file['size'] > 2097152 => "Fichier trop lourd (limite : 2 Mo).",
            default => null
        };

        if (!$error) {
            if (!is_dir($path)) mkdir($path, 0755, true);
            $filename = uniqid('article_') . '.' . $ext;
            
            if (move_uploaded_file($file['tmp_name'], $path . $filename)) {
                $imagePath = $path . $filename;
            } else {
                $error = "Erreur de téléchargement.";
            }
        }
    }

    // Validation des données
    if (empty($title) || empty($slug) || empty($introduction) || empty($content)) {
        $error = 'Veuillez remplir tous les champs obligatoires du formulaire !';
    } else {
        // Vérification de l'unicité du slug
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM articles WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);

        if ($stmt->fetchColumn() > 0) {
            $error = "Le slug '$slug' existe déjà. Veuillez en choisir un autre.";
        } else {
            // Insertion du nouvel article dans la base de données
            $query = $pdo->prepare('INSERT INTO articles 
              (title, slug, introduction, content, image, created_at) 
              VALUES (:title, :slug, :introduction, :content, :image, NOW())');

            $query->execute([
                'title' => $title,
                'slug' => $slug,
                'introduction' => $introduction,
                'content' => $content,
                'image' => $imagePath,
            ]);

            if ($query->rowCount() > 0) {
                $_SESSION['success']['update'] = 'Article créé avec succès!';
                header('Location: list-article.php');
                exit();
            } else {
                $error = "Erreur lors de la création de l'article";
            }
        }
    }
}

// Récupération de tous les articles avec gestion des images
$query = 'SELECT *
        FROM articles ORDER BY created_at DESC';

$resultats = $pdo->prepare($query);
$resultats->execute();
$allArticles = $resultats->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Page  Add articles';

// Début du tampon de la page de sortie
ob_start();

// Inclure le layout de la page d'accueil
require_once 'resources/views/admin/articles/add-article_html.php';

// Récupération du contenu du tampon de la page d'accueil
$pageContent = ob_get_clean();

// Inclure le layout de la page de sortie
require_once 'resources/views/layouts/admin-layout/layout_html.php';
