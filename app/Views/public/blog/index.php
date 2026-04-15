<?php /** @var array $posts */ ?>
<section class="py-5 bg-soft">
  <div class="container">
    <h1 class="h2 mb-4">Blog</h1>
    <div class="row g-4">
      <?php foreach ($posts as $post): ?>
      <div class="col-md-6 col-lg-4">
        <article class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
          <?php if (!empty($post['featured_image'])): ?>
          <img src="<?= e(upload_url($post['featured_image'])) ?>" class="card-img-top" alt="" loading="lazy" style="height:200px;object-fit:cover">
          <?php endif; ?>
          <div class="card-body">
            <p class="small text-secondary mb-1"><?= e($post['category_name'] ?? '') ?></p>
            <h2 class="h5"><a class="text-decoration-none text-dark" href="<?= e(url('/blog/' . rawurlencode($post['slug']))) ?>"><?= e($post['title']) ?></a></h2>
            <p class="small text-secondary"><?= e(mb_strimwidth(strip_tags((string)($post['excerpt'] ?? '')), 0, 160, '…', 'UTF-8')) ?></p>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
