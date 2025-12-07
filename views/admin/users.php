<?php $title = "Управление пользователями"; include __DIR__ . '/../layouts/header.php'; ?>
<h1>Управление пользователями</h1>
<div class="admin-users">
    <div class="users-list">
        <?php if (empty($users)): ?>
            <p class="empty">Пользователей нет</p>
        <?php else: ?>
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Имя пользователя</th>
                        <th>Роль</th>
                        <th>Дата регистрации</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['username']) ?></td>
                            <td>
                                <form method="POST" action="/admin/users/update-role" class="role-form">
                                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                    <select name="role" onchange="this.form.submit()" <?= ($user['id'] == $_SESSION['user']['id']) ? 'disabled' : '' ?>>
                                        <option value="guest" <?= $user['role'] === 'guest' ? 'selected' : '' ?>>Гость</option>
                                        <option value="author" <?= $user['role'] === 'author' ? 'selected' : '' ?>>Автор</option>
                                        <option value="moderator" <?= $user['role'] === 'moderator' ? 'selected' : '' ?>>Модератор</option>
                                    </select>
                                </form>
                            </td>
                            <td><?= date('d.m.Y H:i', strtotime($user['created_at'])) ?></td>
                            <td>
                                <?php if ($user['id'] == $_SESSION['user']['id']): ?>
                                    <span class="text-muted">Вы</span>
                                <?php else: ?>
                                    <span class="badge badge-<?= $user['role'] === 'moderator' ? 'success' : ($user['role'] === 'author' ? 'primary' : 'secondary') ?>">
                                        <?= $user['role'] === 'moderator' ? 'Модератор' : ($user['role'] === 'author' ? 'Автор' : 'Гость') ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>

