<?php $title = "Модерация"; include __DIR__ . '/../layouts/header.php'; ?>
<h1>Очередь модерации</h1>
<div class="moderation-queue">
    <?php if (empty($pending)): ?>
        <p class="empty">Нет публикаций на модерации</p>
    <?php else: ?>
        <?php foreach ($pending as $item): ?>
            <div class="moderation-item">
                <div class="moderation-header">
                    <h3><?= htmlspecialchars($item['title']) ?></h3>
                    <span class="date"><?= date('d.m.Y H:i', strtotime($item['created_at'])) ?></span>
                </div>
                <div class="moderation-info">
                    <p><strong>Автор:</strong> <?= htmlspecialchars($item['author_name']) ?></p>
                    <p><strong>Игра:</strong> <?= htmlspecialchars($item['game_name']) ?></p>
                    <p><strong>Версия:</strong> <?= htmlspecialchars($item['version']) ?></p>
                </div>
                <p class="description"><?= mb_substr(htmlspecialchars($item['description']), 0, 200) ?>...</p>
                <div class="moderation-actions">
                    <a href="/admin/moderation/view?id=<?= $item['id'] ?>" class="btn btn-sm">Подробнее</a>
                    <a href="/admin/approve?id=<?= $item['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Одобрить публикацию?')">Одобрить</a>
                    <a href="/admin/reject?id=<?= $item['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Отклонить публикацию?')">Отклонить</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>