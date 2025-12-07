<?php $title = "Управление тегами"; include __DIR__ . '/../layouts/header.php'; ?>
<h1>Управление тегами</h1>
<div class="admin-tags">
    <div class="admin-form-section">
        <h2>Добавить тег</h2>
        <form method="POST" action="/admin/tags/create" class="form">
            <div class="form-group">
                <input type="text" name="name" placeholder="Название тега" required maxlength="100">
            </div>
            <button type="submit" class="btn btn-primary">Добавить</button>
        </form>
    </div>

    <div class="tags-list">
        <h2>Существующие теги</h2>
        <?php if (empty($tags)): ?>
            <p class="empty">Тегов пока нет</p>
        <?php else: ?>
            <div class="tags-grid">
                <?php foreach ($tags as $tag): ?>
                    <div class="tag-item">
                        <span class="tag-name"><?= htmlspecialchars($tag['name']) ?></span>
                        <a href="/admin/tags/delete?id=<?= $tag['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить тег?')">Удалить</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>

