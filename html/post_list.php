<?php /* index.php, blog.php ve post.php içinden dahil edilir. $posts: gösterilecek yazılar. */ ?>
    <ul class="row-list post-list">
      <?php foreach ($posts as $p): ?>
      <li>
        <p class="post-list-meta"><time datetime="<?= e(substr($p['created_at'], 0, 10)) ?>"><?= format_date($p['created_at']) ?></time>, <?= e($p['category']) ?></p>
        <h3><a href="/blog/<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></h3>
        <?php if (!empty($p['excerpt'])): ?><p><?= e($p['excerpt']) ?></p><?php endif; ?>
      </li>
      <?php endforeach; ?>
    </ul>
