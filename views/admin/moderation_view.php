<?php $title = "Детали публикации"; include __DIR__ . '/../layouts/header.php'; ?>
<div class="moderation-view">
    <h1><?= htmlspecialchars($mod['title']) ?></h1>
    
    <div class="mod-info">
        <div class="info-item">
            <strong>Автор:</strong> <?= htmlspecialchars($mod['author_name']) ?>
        </div>
        <div class="info-item">
            <strong>Игра:</strong> <?= htmlspecialchars($mod['game_name']) ?>
        </div>
        <div class="info-item">
            <strong>Версия:</strong> <?= htmlspecialchars($mod['version']) ?>
        </div>
        <div class="info-item">
            <strong>Дата создания:</strong> <?= date('d.m.Y H:i', strtotime($mod['created_at'])) ?>
        </div>
        <?php if (!empty($mod['tags'])): ?>
            <div class="info-item">
                <strong>Теги:</strong>
                <?php foreach ($mod['tags'] as $tag): ?>
                    <span class="tag"><?= htmlspecialchars($tag['name']) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="mod-description">
        <h2>Описание</h2>
        <p><?= nl2br(htmlspecialchars($mod['description'])) ?></p>
    </div>

    <?php if (!empty($screenshots)): ?>
        <div class="screenshots">
            <h2>Скриншоты</h2>
            <div class="screenshots-grid">
                <?php foreach ($screenshots as $img): ?>
                    <img src="/uploads/screenshots/<?= htmlspecialchars($img) ?>" alt="Скриншот" class="screenshot">
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="moderation-actions">
        <a href="/admin/approve?id=<?= $mod['id'] ?>" class="btn btn-success" onclick="return confirm('Одобрить публикацию?')">Одобрить</a>
        <a href="/admin/reject?id=<?= $mod['id'] ?>" class="btn btn-danger" onclick="return confirm('Отклонить публикацию?')">Отклонить</a>
        <a href="/admin/moderation" class="btn btn-secondary">Назад к очереди</a>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>

