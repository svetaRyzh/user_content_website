<?php $title = htmlspecialchars($mod['title']); include __DIR__ . '/../layouts/header.php'; ?>
<div class="mod-view">
    <div class="mod-header">
        <h1><?= htmlspecialchars($mod['title']) ?></h1>
        <div class="mod-actions">
            <?php if (!empty($_SESSION['user']) && ($mod['user_id'] == $_SESSION['user']['id'] || $_SESSION['user']['role'] === 'moderator')): ?>
                <a href="/mods/edit?id=<?= $mod['id'] ?>" class="btn btn-sm">Редактировать</a>
                <a href="/mods/delete?id=<?= $mod['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить публикацию?')">Удалить</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="mod-info">
        <div class="info-item">
            <strong>Игра:</strong> <?= htmlspecialchars($mod['game_name']) ?>
        </div>
        <div class="info-item">
            <strong>Версия:</strong> <?= htmlspecialchars($mod['version']) ?>
        </div>
        <div class="info-item">
            <strong>Автор:</strong> <?= htmlspecialchars($mod['author_name']) ?>
        </div>
        <div class="info-item">
            <strong>Рейтинг:</strong> <span class="rating">⭐ <?= $mod['rating'] ?></span>
        </div>
        <div class="info-item">
            <strong>Дата публикации:</strong> <?= date('d.m.Y H:i', strtotime($mod['created_at'])) ?>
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

    <?php if ($mod['status'] === 'approved'): ?>
        <div class="download-section">
            <a href="/mods/download?id=<?= $mod['id'] ?>" class="btn btn-primary btn-large">📥 Скачать мод</a>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">Публикация находится на модерации</div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['user']) && $mod['status'] === 'approved'): ?>
        <div class="rating-section">
            <h2>Оценить</h2>
            <form method="POST" action="/mods/rate" class="rating-form">
                <input type="hidden" name="mod_id" value="<?= $mod['id'] ?>">
                <div class="rating-stars">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <label>
                            <input type="radio" name="rating" value="<?= $i ?>" <?= ($user_rating == $i) ? 'checked' : '' ?>>
                            <span class="star">⭐</span>
                        </label>
                    <?php endfor; ?>
                </div>
                <button type="submit" class="btn btn-sm">Оценить</button>
            </form>
        </div>
    <?php endif; ?>

    <div class="comments-section">
        <h2>Комментарии (<?= count($comments) ?>)</h2>
        <div class="comments">
            <?php if (empty($comments)): ?>
                <p class="empty">Комментариев пока нет</p>
            <?php else: ?>
                <?php foreach ($comments as $c): ?>
                    <div class="comment">
                        <div class="comment-header">
                            <strong><?= htmlspecialchars($c['username']) ?></strong>
                            <span class="comment-date"><?= date('d.m.Y H:i', strtotime($c['created_at'])) ?></span>
                        </div>
                        <div class="comment-text"><?= nl2br(htmlspecialchars($c['text'])) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php if (!empty($_SESSION['user'])): ?>
            <form method="POST" action="/mods/comment?id=<?= $mod['id'] ?>" class="comment-form">
                <textarea name="text" placeholder="Написать комментарий..." required></textarea>
                <button type="submit" class="btn btn-primary">Добавить комментарий</button>
            </form>
        <?php else: ?>
            <p class="login-prompt"><a href="/login">Войдите</a>, чтобы оставить комментарий</p>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>