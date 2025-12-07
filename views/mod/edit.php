<?php $title = "Редактировать публикацию"; include __DIR__ . '/../layouts/header.php'; ?>
<h1>Редактировать публикацию</h1>
<form action="/mods/edit" method="POST" class="mod-form">
    <input type="hidden" name="id" value="<?= $mod['id'] ?>">
    
    <div class="form-group">
        <label for="title">Название *</label>
        <input type="text" id="title" name="title" required maxlength="255" value="<?= htmlspecialchars($mod['title']) ?>">
    </div>

    <div class="form-group">
        <label for="description">Описание *</label>
        <textarea id="description" name="description" required rows="6"><?= htmlspecialchars($mod['description']) ?></textarea>
    </div>

    <div class="form-group">
        <label for="game_id">Игра *</label>
        <select id="game_id" name="game_id" required>
            <?php foreach ($games as $game): ?>
                <option value="<?= $game['id'] ?>" <?= ($game['id'] == $mod['game_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($game['title']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="version">Версия *</label>
        <input type="text" id="version" name="version" required maxlength="50" value="<?= htmlspecialchars($mod['version']) ?>">
    </div>

    <div class="form-group">
        <label for="tags">Теги</label>
        <div class="tags-select">
            <?php 
            $mod_tag_ids = array_column($mod['tags'], 'id');
            foreach ($tags as $tag): 
            ?>
                <label class="tag-checkbox">
                    <input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" <?= in_array($tag['id'], $mod_tag_ids) ? 'checked' : '' ?>>
                    <span><?= htmlspecialchars($tag['name']) ?></span>
                </label>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="/mods/view?id=<?= $mod['id'] ?>" class="btn btn-secondary">Отмена</a>
    </div>
</form>
<?php include __DIR__ . '/../layouts/footer.php'; ?>

