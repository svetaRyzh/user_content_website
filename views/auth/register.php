<?php $title = "Регистрация"; include __DIR__ . '/../layouts/header.php'; ?>
<div class="auth-form">
    <h1>Регистрация</h1>
    <form action="/register" method="POST" class="form">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required autofocus>
        </div>
        <div class="form-group">
            <label for="username">Имя пользователя</label>
            <input type="text" id="username" name="username" required maxlength="100">
        </div>
        <div class="form-group">
            <label for="password">Пароль (минимум 6 символов)</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Создать аккаунт</button>
            <a href="/login" class="btn btn-link">Уже есть аккаунт? Войти</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>