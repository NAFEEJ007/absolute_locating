<?php

class HomeController {
    
    /**
     * Renders the full page (Initial load)
     */
    public function index() {
        ob_start();
        require __DIR__ . '/../Views/pages/home.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../Views/layout.php';
    }

    /**
     * Renders only the partial view for AJAX/Fetch (Client-side routing)
     */
    public function renderPartial() {
        require __DIR__ . '/../Views/pages/home.php';
    }
}
