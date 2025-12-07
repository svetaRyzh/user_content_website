<?php $title = "Авторизация"; include __DIR__ . '/../layouts/header.php'; ?>
<div class="auth-form">
    <h1>Вход в систему</h1>
    <form action="/login" method="POST" class="form">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" id="remember_me" name="remember_me" value="1">
                <span>Запомнить меня</span>
            </label>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Войти</button>
            <a href="/register" class="btn btn-link">Нет аккаунта? Зарегистрироваться</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>