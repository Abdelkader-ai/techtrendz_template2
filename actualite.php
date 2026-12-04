<?php
require_once __DIR__ . "/lib/config.php";
require_once __DIR__ . "/lib/pdo.php";
require_once __DIR__ . "/lib/article.php";

$article = false;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $article = getArticleById($pdo, $id);
}

require_once __DIR__ . "/templates/header.php";
?>

<?php if ($article !== false) { ?>
    <?php
    if ($article['image'] === null) {
        $imagePath = _ASSETS_IMAGES_FOLDER_ . "default-article.jpg";
    } else {
        $imagePath = _ARTICLES_IMAGES_FOLDER_ . $article['image'];
    }
    ?>
    <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
        <div class="col-10 col-sm-8 col-lg-6">
            <img src="<?= $imagePath ?>" class="d-block mx-lg-auto img-fluid" alt="<?= htmlentities($article['title']) ?>" width="700" height="500" loading="lazy">
        </div>
        <div class="col-lg-6">
            <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3"><?= htmlentities($article['title']) ?></h1>
            <p class="lead"><?= nl2br(htmlentities($article['content'])) ?></p>
        </div>
    </div>
<?php } else { ?>
    <p>Article introuvable.</p>
<?php } ?>

<?php require_once __DIR__ . "/templates/footer.php"; ?>
