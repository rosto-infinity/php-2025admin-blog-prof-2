
<div class="admin">
    <!-- Affichage des erreurs et succès -->
    <?php

if (! empty($error)) { ?>
        <div class="alert alert-danger">
            <p><?= $error ?></p>
        </div>
    <?php } ?>

    <form class="form" id="form" method="post" enctype="multipart/form-data" action="admin.php">
        <div class="form-control">
            <label for="title">Title:</label>
            <input type="text" name="title" id="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
        </div>
        <input type="hidden" name="slug" id="slug" value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>">

        <div class="form-control">
            <label for="introduction">Introduction:</label>
            <textarea name="introduction" id="introduction"><?= htmlspecialchars($_POST['introduction'] ?? '') ?></textarea>
        </div>

        <div class="form-control">
            <label for="content">Content:</label>
            <textarea name="content" id="content" class="ckeditor"><?= htmlspecialchars($_POST['content'] ?? '') ?></textarea>
        </div>

        <div class="form-control">
            <label for="image">Image de l'article:</label>
            <input type="file" name="image" id="image" accept="image/*">
        </div>
        <div class="form-control">
            <button type="submit" name="add-article" value="add-article">Ajouter</button>
        </div>
    </form>
   
</div>
<script>
    // Auto-generate the slug based on the title
    document.getElementById('title').addEventListener('input', function() {
        const title = this.value;
        const slug = title.toLowerCase()
            .normalize("NFD").replace(/[\u0300-\u036f]/g, "") // Remove accents
            .replace(/[^a-z0-9\s-]/g, '') // Remove special characters
            .replace(/\s+/g, '-') // Replace spaces with dashes
            .replace(/-+/g, '-') // Remove multiple dashes
            .replace(/^-|-$/g, ''); // Trim dashes from start and end
        
        document.getElementById('slug').value = slug;
    });
</script>

