<?php

class AboutController {
    
    public function index() {
        ob_start();
        require __DIR__ . '/../Views/pages/about.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../Views/layout.php';
    }

    public function renderPartial() {
        require __DIR__ . '/../Views/pages/about.php';
    }
}
