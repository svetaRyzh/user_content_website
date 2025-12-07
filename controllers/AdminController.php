<?php 
class AdminController {
    private function checkModerator() {
        if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'moderator') {
            $_SESSION['error'] = 'Доступ запрещен';
            header('Location: /');
            exit;
        }
    }

    public function index() {
        $this->dashboard();
    }

    public function dashboard() {
        $this->checkModerator();
        $stats = [
            'pending' => (int)Database::getInstance()
                ->query("SELECT COUNT(*) FROM mods WHERE status='pending'")
                ->fetchColumn(),
            'approved' => (int)Database::getInstance()
                ->query("SELECT COUNT(*) FROM mods WHERE status='approved'")
                ->fetchColumn(),
            'users' => (int)Database::getInstance()
                ->query("SELECT COUNT(*) FROM users")
                ->fetchColumn(),
            'games' => (int)Database::getInstance()
                ->query("SELECT COUNT(*) FROM games")
                ->fetchColumn()
        ];
        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public function moderation() {
        $this->checkModerator();
        $pending = Mod::getPending();
        require __DIR__ . '/../views/admin/moderation.php';
    }

    public function moderationView() {
        $this->checkModerator();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /admin/moderation');
            exit;
        }

        $mod = Mod::find($id);
        if (!$mod) {
            $_SESSION['error'] = 'Публикация не найдена';
            header('Location: /admin/moderation');
            exit;
        }

        $screenshots = Mod::getScreenshots($id);
        require __DIR__ . '/../views/admin/moderation_view.php';
    }

    public function approve() {
        $this->checkModerator();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /admin/moderation');
            exit;
        }

        Mod::setStatus($id, 'approved');
        $_SESSION['success'] = 'Публикация одобрена';
        header('Location: /admin/moderation');
        exit;
    }

    public function reject() {
        $this->checkModerator();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /admin/moderation');
            exit;
        }

        Mod::setStatus($id, 'rejected');
        $_SESSION['success'] = 'Публикация отклонена';
        header('Location: /admin/moderation');
        exit;
    }

    public function tags() {
        $this->checkModerator();
        $tags = Tag::all();
        require __DIR__ . '/../views/admin/tags.php';
    }

    public function tagsCreate() {
        $this->checkModerator();
        $name = $_POST['name'] ?? '';
        if (empty($name)) {
            $_SESSION['error'] = 'Введите название тега';
            header('Location: /admin/tags');
            exit;
        }

        Tag::create($name);
        $_SESSION['success'] = 'Тег создан';
        header('Location: /admin/tags');
        exit;
    }

    public function tagsDelete() {
        $this->checkModerator();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /admin/tags');
            exit;
        }

        Tag::delete($id);
        $_SESSION['success'] = 'Тег удален';
        header('Location: /admin/tags');
        exit;
    }

    public function games() {
        $this->checkModerator();
        $games = Game::all();
        require __DIR__ . '/../views/admin/games.php';
    }

    public function gamesCreate() {
        $this->checkModerator();
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        
        if (empty($title)) {
            $_SESSION['error'] = 'Введите название игры';
            header('Location: /admin/games');
            exit;
        }

        Game::create($title, $description);
        $_SESSION['success'] = 'Игра добавлена';
        header('Location: /admin/games');
        exit;
    }

    public function gamesDelete() {
        $this->checkModerator();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /admin/games');
            exit;
        }

        Game::delete($id);
        $_SESSION['success'] = 'Игра удалена';
        header('Location: /admin/games');
        exit;
    }

    public function users() {
        $this->checkModerator();
        $users = Database::getInstance()
            ->query("SELECT id, email, username, role, created_at FROM users ORDER BY created_at DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
        require __DIR__ . '/../views/admin/users.php';
    }

    public function usersUpdateRole() {
        $this->checkModerator();
        $user_id = $_POST['user_id'] ?? null;
        $role = $_POST['role'] ?? null;

        if (!$user_id || !$role) {
            $_SESSION['error'] = 'Неверные параметры';
            header('Location: /admin/users');
            exit;
        }

        if (!in_array($role, ['guest', 'author', 'moderator'])) {
            $_SESSION['error'] = 'Неверная роль';
            header('Location: /admin/users');
            exit;
        }

        // Нельзя изменить роль самому себе
        if ($user_id == $_SESSION['user']['id']) {
            $_SESSION['error'] = 'Нельзя изменить свою собственную роль';
            header('Location: /admin/users');
            exit;
        }

        User::updateRole($user_id, $role);
        $_SESSION['success'] = 'Роль пользователя обновлена';
        header('Location: /admin/users');
        exit;
    }
} 
?>