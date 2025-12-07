<?php $title = "Управление играми"; include __DIR__ . '/../layouts/header.php'; ?>
<h1>Управление играми</h1>
<div class="admin-games">
    <div class="admin-form-section">
        <h2>Добавить игру</h2>
        <form method="POST" action="/admin/games/create" class="form" accept-charset="UTF-8">
            <div class="form-group">
                <input type="text" name="title" placeholder="Название игры" required maxlength="255">
            </div>
            <div class="form-group">
                <textarea name="description" placeholder="Описание (необязательно)" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Добавить</button>
        </form>
    </div>

    <div class="games-list">
        <h2>Существующие игры</h2>
        <?php if (empty($games)): ?>
            <p class="empty">Игр пока нет</p>
        <?php else: ?>
            <div class="games-grid">
                <?php foreach ($games as $game): ?>
                    <div class="game-item">
                        <h3><?= htmlspecialchars($game['title']) ?></h3>
                        <?php if (!empty($game['description'])): ?>
                            <p><?= htmlspecialchars($game['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                        <a href="/admin/games/delete?id=<?= $game['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить игру?')">Удалить</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>

