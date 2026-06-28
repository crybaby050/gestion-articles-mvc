<?php
$controllers = [
    "article"   => "article",
    "categorie" => "categorie",
];

$controller = $_REQUEST['controller'] ?? 'article';

if (array_key_exists($controller, $controllers)) {
    $path = ROOT . "controller/" . $controllers[$controller] . "/" . $controllers[$controller] . "Controller.php";
} else {
    echo "Contrôleur introuvable";
    exit();
}

require_once($path);
