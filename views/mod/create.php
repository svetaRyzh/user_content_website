<?php $title = "Создать публикацию"; include __DIR__ . '/../layouts/header.php'; ?>
<h1>Создать публикацию</h1>
<form action="/mods/create" method="POST" enctype="multipart/form-data" class="mod-form">
    <div class="form-group">
        <label for="title">Название *</label>
        <input type="text" id="title" name="title" required maxlength="255">
    </div>

    <div class="form-group">
        <label for="description">Описание *</label>
        <textarea id="description" name="description" required rows="6"></textarea>
    </div>

    <div class="form-group">
        <label for="game_id">Игра *</label>
        <select id="game_id" name="game_id" required>
            <option value="">Выберите игру</option>
            <?php foreach ($games as $game): ?>
                <option value="<?= $game['id'] ?>"><?= htmlspecialchars($game['title']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="version">Версия *</label>
        <input type="text" id="version" name="version" required maxlength="50" placeholder="например: 1.0.0">
    </div>

    <div class="form-group">
        <label for="tags">Теги</label>
        <div class="tags-select">
            <?php foreach ($tags as $tag): ?>
                <label class="tag-checkbox">
                    <input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>">
                    <span><?= htmlspecialchars($tag['name']) ?></span>
                </label>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="form-group">
        <label for="file">Архив мода * (ZIP, RAR, 7Z, макс. <?= MAX_FILE_SIZE / 1024 / 1024 ?>MB)</label>
        <input type="file" id="file" name="file" required accept=".zip,.rar,.7z">
        <small>Разрешены только архивы: ZIP, RAR, 7Z</small>
    </div>

    <div class="form-group">
        <label for="screenshots">Скриншоты (до 5, JPG, PNG, GIF)</label>
        <input type="file" id="screenshots" name="screenshots[]" multiple accept="image/*">
        <small>Можно загрузить до 5 изображений</small>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Отправить на модерацию</button>
        <a href="/mods" class="btn btn-secondary">Отмена</a>
    </div>
</form>
<?php include __DIR__ . '/../layouts/footer.php'; ?>