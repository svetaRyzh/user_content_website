<?php
class HomeController {
    public function index() {
        header('Location: /mods');
        exit;
    }
}

