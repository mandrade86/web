<?php /** @var array $post */ /** @var array $tags */ ?>
<article class="py-5">
  <div class="container col-lg-8">
    <p class="small text-secondary mb-1"><?= e($post['category_name'] ?? 'Blog') ?></p>
    <h1 class="h2 mb-3"><?= e($post['title']) ?></h1>
    <?php if (!empty($post['featured_image'])): ?>
    <img src="<?= e(upload_url($post['featured_image'])) ?>" class="img-fluid rounded-4 mb-4 w-100" alt="" loading="lazy">
    <?php endif; ?>
    <div class="article-body">
      <?= $post['body'] ?? '' ?>
    </div>
    <?php if (!empty($tags)): ?>
    <div class="mt-4 pt-3 border-top">
      <?php foreach ($tags as $t): ?>
      <span class="badge bg-light text-secondary border me-1"><?= e($t['name']) ?></span>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <p class="mt-4"><a href="<?= e(url('/blog')) ?>">← Volver al blog</a></p>
  </div>
</article>
