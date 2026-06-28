<?php

require_once ROOT . "config/config.php";

/**
 * Exécute une requête SELECT et retourne les résultats.
 *
 * @param string $sql   Requête SQL (marqueurs ? ou :nom)
 * @param array  $data  Valeurs à injecter
 * @param bool   $one   false = tous les résultats, true = un seul
 */
function executeSelect(string $sql, array $data = [], bool $one = false) {
    $conn      = getConnexion();
    $statement = $conn->prepare($sql);
    count($data) === 0 ? $statement->execute() : $statement->execute($data);
    return $one ? $statement->fetch() : $statement->fetchAll();
}

/**
 * Exécute une requête de modification (INSERT, UPDATE, DELETE).
 *
 * @param string $sql   Requête SQL
 * @param array  $data  Valeurs à injecter
 */
function executeUpdate(string $sql, array $data): void {
    $conn      = getConnexion();
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $statement = $conn->prepare($sql);
    $statement->execute($data);
}

/**
 * Debug rapide — dump & die.
 */
function dd($test): void {
    echo "<pre>";
    var_dump($test);
    echo "</pre>";
    die("dd()");
}

/**
 * Charge une vue dans un layout.
 *
 * @param string $view    Chemin relatif à view/ (sans .php)
 * @param array  $datas   Variables à extraire dans la vue
 * @param string $layout  Nom du layout (dans view/layout/)
 */
function loadView(string $view, array $datas = [], string $layout = "base"): void {
    ob_start();
    extract($datas);
    require_once ROOT . "view/" . $view . ".php";
    $content = ob_get_clean();

    // L'action courante est transmise au layout pour gérer le menu actif
    $currentAction = $GLOBALS['currentAction'] ?? '';

    require_once ROOT . "view/layout/$layout.layout.php";
}

/**
 * Génère une URL vers un contrôleur/action avec des paramètres.
 *
 * @param string $controller  Nom du contrôleur
 * @param string $action      Nom de l'action
 * @param array  $params      Paramètres supplémentaires
 */
function path(string $controller, string $action, array $params = []): string {
    $url = WEBROOT . urlencode($controller) . "/" . urlencode($action);

    // id devient segment d'URL
    if (isset($params['id']) && $params['id'] !== '' && $params['id'] !== null) {
        $url .= "/" . urlencode($params['id']);
        unset($params['id']);
    }

    // les autres params restent en query string
    if (!empty($params)) {
        $query = http_build_query(array_filter($params, fn($v) => $v !== '' && $v !== null));
        if ($query) {
            $url .= "?" . $query;
        }
    }

    return $url;
}

/**
 * Compte le nombre de lignes dans une table.
 */
function countTable(string $table): int {
    $sql = "SELECT COUNT(*) AS total FROM $table";
    return (int) executeSelect($sql, [], true)["total"];
}

/**
 * Valide les données d'un formulaire selon des règles définies.
 * Règles disponibles : required, min:N, max:N, alpha, email, confirmed, unique:table:colonne
 */
function validate(array $data, array $rules, array $files = []): array {
    $errors = [];
    $labels = [
        'titre'        => 'Le titre',
        'contenue'     => 'Le contenu',
        'libelle'      => 'Le libellé',
        'categorie_id' => 'La catégorie',
    ];

    foreach ($rules as $field => $fieldRules) {
        $value  = trim($data[$field] ?? '');
        $label  = $labels[$field] ?? ucfirst($field);
        $isFile = isset($files[$field]);

        foreach ($fieldRules as $rule) {
            [$ruleName, $ruleVal] = array_pad(explode(':', $rule, 2), 2, null);

            switch ($ruleName) {
                case 'required':
                    if ($isFile) {
                        if (empty($files[$field]['name']) || $files[$field]['error'] === UPLOAD_ERR_NO_FILE) {
                            $errors[$field] = "$label est obligatoire.";
                        }
                    } elseif ($value === '') {
                        $errors[$field] = "$label est obligatoire.";
                    }
                    break;

                case 'min':
                    if (isset($errors[$field])) break;
                    if (strlen($value) < (int)$ruleVal) {
                        $errors[$field] = "$label doit contenir au moins $ruleVal caractères.";
                    }
                    break;

                case 'max':
                    if (isset($errors[$field])) break;
                    if (strlen($value) > (int)$ruleVal) {
                        $errors[$field] = "$label ne doit pas dépasser $ruleVal caractères.";
                    }
                    break;

                case 'alpha':
                    if (isset($errors[$field])) break;
                    if ($value !== '' && !preg_match('/^[a-zA-ZÀ-ÿ\- ]+$/', $value)) {
                        $errors[$field] = "$label ne doit contenir que des lettres.";
                    }
                    break;

                case 'email':
                    if (isset($errors[$field])) break;
                    if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $errors[$field] = "$label n'est pas valide.";
                    }
                    break;

                case 'confirmed':
                    if (isset($errors[$field])) break;
                    $confirmValue = trim($data['confirm_' . $field] ?? $data[$field . '_confirm'] ?? '');
                    if ($value !== $confirmValue) {
                        $errors[$field] = "Les mots de passe ne correspondent pas.";
                    }
                    break;

                case 'unique':
                    if (isset($errors[$field])) break;
                    [$table, $col] = array_pad(explode(':', $ruleVal ?? '', 2), 2, $field);
                    if ($value !== '') {
                        $count = executeSelect(
                            "SELECT COUNT(*) AS total FROM $table WHERE $col = :v",
                            [':v' => $value], true
                        )['total'] ?? 0;
                        if ((int)$count > 0) {
                            $errors[$field] = "$label est déjà utilisé.";
                        }
                    }
                    break;
            }
        }
    }

    return $errors;
}

/**
 * Fonction utilitaire upload image.
 */
function uploadImage(array $file): string|false {
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $ext     = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];

    if ($file['error'] !== UPLOAD_ERR_OK)   return false;
    if (!in_array($file['type'], $allowed)) return false;
    if ($file['size'] > 5 * 1024 * 1024)   return false;

    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowed))         return false;

    $extension = $ext[$mime];
    $filename  = uniqid('img_', true) . '.' . $extension;
    $dest      = ROOT . 'public/uploads/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) return false;

    return 'uploads/' . $filename;
}
