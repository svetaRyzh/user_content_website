<?php $title = "Админ-панель"; include __DIR__ . '/../layouts/header.php'; ?>
<h1>Админ-панель</h1>
<div class="admin-dashboard">
    <div class="stats-grid">
        <div class="stat-card">
            <h3>На модерации</h3>
            <p class="stat-number"><?= $stats['pending'] ?></p>
            <a href="/admin/moderation" class="btn btn-sm">Перейти</a>
        </div>
        <div class="stat-card">
            <h3>Одобрено</h3>
            <p class="stat-number"><?= $stats['approved'] ?></p>
        </div>
        <div class="stat-card">
            <h3>Пользователей</h3>
            <p class="stat-number"><?= $stats['users'] ?></p>
        </div>
        <div class="stat-card">
            <h3>Игр</h3>
            <p class="stat-number"><?= $stats['games'] ?></p>
        </div>
    </div>

    <div class="admin-menu">
        <h2>Управление</h2>
        <div class="menu-grid">
            <a href="/admin/moderation" class="menu-item">
                <h3>Модерация</h3>
                <p>Проверка и одобрение публикаций</p>
            </a>
            <a href="/admin/tags" class="menu-item">
                <h3>Теги</h3>
                <p>Управление тегами</p>
            </a>
            <a href="/admin/games" class="menu-item">
                <h3>Игры</h3>
                <p>Управление играми</p>
            </a>
            <a href="/admin/users" class="menu-item">
                <h3>Пользователи</h3>
                <p>Управление пользователями и ролями</p>
            </a>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
