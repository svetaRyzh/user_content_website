<?php $title = "Каталог модов"; include __DIR__ . '/../layouts/header.php'; ?>
<h1>Каталог модов</h1>
<div class="filters">
    <form method="GET" action="/mods" class="filter-form">
        <div class="form-group">
            <input type="text" name="search" placeholder="Поиск по названию..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        </div>
        <div class="form-group">
            <select name="game_id">
                <option value="">Все игры</option>
                <?php foreach ($games as $game): ?>
                    <option value="<?= $game['id'] ?>" <?= (isset($_GET['game_id']) && $_GET['game_id'] == $game['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($game['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <select name="tag_id">
                <option value="">Все теги</option>
                <?php foreach ($tags as $tag): ?>
                    <option value="<?= $tag['id'] ?>" <?= (isset($_GET['tag_id']) && $_GET['tag_id'] == $tag['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($tag['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <select name="sort">
                <option value="date" <?= (isset($_GET['sort']) && $_GET['sort'] == 'date') ? 'selected' : '' ?>>По дате</option>
                <option value="rating" <?= (isset($_GET['sort']) && $_GET['sort'] == 'rating') ? 'selected' : '' ?>>По рейтингу</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Поиск</button>
        <a href="/mods" class="btn btn-secondary">Сбросить</a>
    </form>
</div>
<div class="mods-list">
    <?php if (empty($mods)): ?>
        <p class="empty">Публикации не найдены</p>
    <?php else: ?>
        <?php foreach ($mods as $mod): ?>
            <div class="mod-card">
                <h3><a href="/mods/view?id=<?= $mod['id'] ?>"><?= htmlspecialchars($mod['title']) ?></a></h3>
                <p class="mod-description"><?= htmlspecialchars($mod['short_description']) ?></p>
                <div class="mod-meta">
                    <span class="game-name">Игра: <?= htmlspecialchars($mod['game_name']) ?></span>
                    <span class="rating">⭐ <?= $mod['rating'] ?></span>
                    <span class="date"><?= date('d.m.Y', strtotime($mod['created_at'])) ?></span>
                </div>
                <a href="/mods/view?id=<?= $mod['id'] ?>" class="btn btn-sm">Подробнее</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>