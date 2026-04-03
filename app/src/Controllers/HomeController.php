<?php

namespace App\Controllers;

class HomeController
{
    public function home($vars = [])
    {
        // normally we don't want to echo from a controller method directly
        // but rather load a view template

         if (isset($_SESSION['user_id'])) {
        header("Location: /dashboard");
        exit;
    }

         require __DIR__ . '/../Views/home/index.php';
        
    }
}
