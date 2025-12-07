<?php 
class ModController {
    public function index() {
        $this->list();
    }

    public function list() {
        $games = Game::all();
        $tags = Tag::all();
        $mods = Mod::getAllFiltered($_GET);
        require __DIR__ . '/../views/mod/list.php';
    }

    public function view($id = null) {
        $id = $id ?? $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /mods');
            exit;
        }

        $mod = Mod::find($id);
        if (!$mod) {
            $_SESSION['error'] = 'Публикация не найдена';
            header('Location: /mods');
            exit;
        }

        // Проверяем доступ (только одобренные или автор/модератор)
        if ($mod['status'] !== 'approved') {
            $user = $_SESSION['user'] ?? null;
            if (!$user || ($user['id'] != $mod['user_id'] && $user['role'] !== 'moderator')) {
                $_SESSION['error'] = 'Публикация находится на модерации';
                header('Location: /mods');
                exit;
            }
        }

        $screenshots = Mod::getScreenshots($id);
        $comments = Mod::getComments($id);
        $user_rating = null;
        if (!empty($_SESSION['user'])) {
            $user_rating = Mod::getUserRating($id, $_SESSION['user']['id']);
        }
        require __DIR__ . '/../views/mod/view.php';
    }

    public function createForm() {
        if (empty($_SESSION['user'])) {
            $_SESSION['error'] = 'Необходима авторизация';
            header('Location: /login');
            exit;
        }
        $games = Game::all();
        $tags = Tag::all();
        require __DIR__ . '/../views/mod/create.php';
    }

    public function create() {
        if (empty($_SESSION['user'])) {
            $_SESSION['error'] = 'Необходима авторизация';
            header('Location: /login');
            exit;
        }

        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $game_id = $_POST['game_id'] ?? '';
        $version = $_POST['version'] ?? '';
        $tags = $_POST['tags'] ?? [];

        if (empty($title) || empty($description) || empty($game_id) || empty($version)) {
            $_SESSION['error'] = 'Заполните все обязательные поля';
            header('Location: /mods/create');
            exit;
        }

        // Проверка файла
        if (empty($_FILES['file']['name'])) {
            $_SESSION['error'] = 'Необходимо загрузить файл архива';
            header('Location: /mods/create');
            exit;
        }

        $file = $_FILES['file'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($file_ext, ALLOWED_EXTENSIONS)) {
            $_SESSION['error'] = 'Разрешены только архивы: ' . implode(', ', ALLOWED_EXTENSIONS);
            header('Location: /mods/create');
            exit;
        }

        if ($file['size'] > MAX_FILE_SIZE) {
            $_SESSION['error'] = 'Размер файла превышает ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB';
            header('Location: /mods/create');
            exit;
        }

        // Создаем директории если их нет
        if (!is_dir(UPLOAD_DIR . '/mods')) {
            mkdir(UPLOAD_DIR . '/mods', 0755, true);
        }
        if (!is_dir(UPLOAD_DIR . '/screenshots')) {
            mkdir(UPLOAD_DIR . '/screenshots', 0755, true);
        }

        $fileName = time() . '_' . basename($file['name']);
        $destination = UPLOAD_DIR . '/mods/' . $fileName;
        
        if (is_uploaded_file($file['tmp_name'])) {
            if (!move_uploaded_file($file['tmp_name'], $destination)) {
                $_SESSION['error'] = 'Ошибка загрузки файла';
                header('Location: /mods/create');
                exit;
            }
        } else {
            if (!copy($file['tmp_name'], $destination)) {
                $_SESSION['error'] = 'Ошибка загрузки файла';
                header('Location: /mods/create');
                exit;
            }
        }

        // Создаем публикацию
        $mod_id = Mod::create($title, $description, $game_id, $version, $fileName, $_SESSION['user']['id'], $tags);

        // Загружаем скриншоты (до 5)
        if (!empty($_FILES['screenshots']['name'][0])) {
            $screenshot_count = 0;
            foreach ($_FILES['screenshots']['tmp_name'] as $i => $tmpPath) {
                if ($screenshot_count >= 5) break;
                if (!empty($_FILES['screenshots']['name'][$i])) {
                    $img_ext = strtolower(pathinfo($_FILES['screenshots']['name'][$i], PATHINFO_EXTENSION));
                    if (in_array($img_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $name = time() . '_' . $i . '_' . basename($_FILES['screenshots']['name'][$i]);
                        if (move_uploaded_file($tmpPath, UPLOAD_DIR . '/screenshots/' . $name)) {
                            Mod::addScreenshot($mod_id, $name);
                            $screenshot_count++;
                        }
                    }
                }
            }
        }

        $_SESSION['success'] = 'Публикация создана и отправлена на модерацию';
        header('Location: /mods/view?id=' . $mod_id);
        exit;
    }

    public function editForm($id = null) {
        $id = $id ?? $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /mods');
            exit;
        }

        if (empty($_SESSION['user'])) {
            $_SESSION['error'] = 'Необходима авторизация';
            header('Location: /login');
            exit;
        }

        $mod = Mod::find($id);
        if (!$mod || ($mod['user_id'] != $_SESSION['user']['id'] && $_SESSION['user']['role'] !== 'moderator')) {
            $_SESSION['error'] = 'Нет доступа к редактированию';
            header('Location: /mods');
            exit;
        }

        $games = Game::all();
        $tags = Tag::all();
        require __DIR__ . '/../views/mod/edit.php';
    }

    public function edit($id = null) {
        $id = $id ?? $_POST['id'] ?? null;
        if (!$id) {
            header('Location: /mods');
            exit;
        }

        if (empty($_SESSION['user'])) {
            $_SESSION['error'] = 'Необходима авторизация';
            header('Location: /login');
            exit;
        }

        $mod = Mod::find($id);
        if (!$mod || ($mod['user_id'] != $_SESSION['user']['id'] && $_SESSION['user']['role'] !== 'moderator')) {
            $_SESSION['error'] = 'Нет доступа к редактированию';
            header('Location: /mods');
            exit;
        }

        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $game_id = $_POST['game_id'] ?? '';
        $version = $_POST['version'] ?? '';
        $tags = $_POST['tags'] ?? [];

        if (empty($title) || empty($description) || empty($game_id) || empty($version)) {
            $_SESSION['error'] = 'Заполните все обязательные поля';
            header('Location: /mods/edit?id=' . $id);
            exit;
        }

        Mod::update($id, $title, $description, $game_id, $version, $tags);
        $_SESSION['success'] = 'Публикация обновлена';
        header('Location: /mods/view?id=' . $id);
        exit;
    }

    public function delete($id = null) {
        $id = $id ?? $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /mods');
            exit;
        }

        if (empty($_SESSION['user'])) {
            $_SESSION['error'] = 'Необходима авторизация';
            header('Location: /login');
            exit;
        }

        $mod = Mod::find($id);
        if (!$mod || ($mod['user_id'] != $_SESSION['user']['id'] && $_SESSION['user']['role'] !== 'moderator')) {
            $_SESSION['error'] = 'Нет доступа к удалению';
            header('Location: /mods');
            exit;
        }

        Mod::delete($id, $_SESSION['user']['id']);
        $_SESSION['success'] = 'Публикация удалена';
        header('Location: /mods');
        exit;
    }

    public function comment() {
        if (empty($_SESSION['user'])) {
            $_SESSION['error'] = 'Необходима авторизация';
            header('Location: /login');
            exit;
        }

        $mod_id = $_GET['id'] ?? $_POST['mod_id'] ?? null;
        $text = $_POST['text'] ?? '';

        if (!$mod_id || empty($text)) {
            $_SESSION['error'] = 'Заполните текст комментария';
            header('Location: /mods/view?id=' . $mod_id);
            exit;
        }

        Mod::addComment($mod_id, $_SESSION['user']['id'], $text);
        header('Location: /mods/view?id=' . $mod_id);
        exit;
    }

    public function rate() {
        if (empty($_SESSION['user'])) {
            $_SESSION['error'] = 'Необходима авторизация';
            header('Location: /login');
            exit;
        }

        $mod_id = $_POST['mod_id'] ?? null;
        $rating = $_POST['rating'] ?? null;

        if (!$mod_id || !$rating || $rating < 1 || $rating > 5) {
            $_SESSION['error'] = 'Некорректная оценка';
            header('Location: /mods/view?id=' . $mod_id);
            exit;
        }

        Mod::setRating($mod_id, $_SESSION['user']['id'], $rating);
        $_SESSION['success'] = 'Оценка сохранена';
        header('Location: /mods/view?id=' . $mod_id);
        exit;
    }

    public function download() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /mods');
            exit;
        }

        $mod = Mod::find($id);
        if (!$mod || $mod['status'] !== 'approved') {
            $_SESSION['error'] = 'Файл недоступен';
            header('Location: /mods');
            exit;
        }

        $file_path = UPLOAD_DIR . '/mods/' . $mod['file'];
        if (!file_exists($file_path)) {
            $_SESSION['error'] = 'Файл не найден';
            header('Location: /mods');
            exit;
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($mod['file']) . '"');
        header('Content-Length: ' . filesize($file_path));
        readfile($file_path);
        exit;
    }
} 
?>