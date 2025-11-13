<?php
// Refuser les requêtes GET
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    die("Méthode non autorisée. Veuillez soumettre le formulaire.");
}
    
// Récupération et filtrage
$nom = trim($_POST["nom"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");
$sexe = $_POST["sexe"] ?? "";
$ville = $_POST["ville"] ?? "";
$loisirs = $_POST["loisirs"] ?? [];
if (!is_array($loisirs)) { $loisirs = []; }
$animaux = trim($_POST["animaux"] ?? "");

$nomSafe = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
$emailSafe = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$sexeSafe = htmlspecialchars($sexe, ENT_QUOTES, 'UTF-8');
$villeSafe = htmlspecialchars($ville, ENT_QUOTES, 'UTF-8');
$animauxSafe = htmlspecialchars($animaux, ENT_QUOTES, 'UTF-8');

// Validations
$erreurs = [];

if (strlen($nom) < 2 || strlen($nom) > 50) {
    $erreurs[] = "Le nom doit contenir entre 2 et 50 caractères.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "L'email n'est pas valide.";
}

if (strlen($password) < 6) {
    $erreurs[] = "Le mot de passe doit contenir au moins 6 caractères.";
}

$sexesAutorises = ["H", "F"];
if (!in_array($sexe, $sexesAutorises, true)) {
    $erreurs[] = "Le sexe sélectionné est invalide.";
}

$villesAutorisees = ["Lyon", "Paris", "Marseille"];
if (!in_array($ville, $villesAutorisees, true)) {
    $erreurs[] = "La ville sélectionnée est invalide.";
}

$loisirsAutorises = ["Sport", "Musique", "Lecture"];
foreach ($loisirs as $l) {
    if (!in_array($l, $loisirsAutorises, true)) {
        $erreurs[] = "Loisir invalide détecté.";
        break;
    }
}

// Si erreurs -> réafficher le formulaire avec erreurs et valeurs précédentes
if (!empty($erreurs)) {
    echo "<!doctype html><html lang='fr'><head><meta charset='utf-8'><title>Formulaire - Erreurs</title></head><body>";
    echo "<h2>Erreurs détectées :</h2><ul>";
    foreach ($erreurs as $e) {
        echo "<li>" . htmlspecialchars($e, ENT_QUOTES, 'UTF-8') . "</li>";
    }
    echo "</ul>";

    // Formulaire réaffiché (adapté à un index simple)
    // Ne pas repopuler le mot de passe pour des raisons de sécurité
    echo "<form method='post' action='traitement.php'>";
    echo "<label>Nom: <input type='text' name='nom' value='{$nomSafe}' required></label><br>";
    echo "<label>Email: <input type='email' name='email' value='{$emailSafe}' required></label><br>";
    echo "<label>Mot de passe: <input type='password' name='password' value=''></label><br>";

    // Sexe
    $checkedH = $sexe === "H" ? "checked" : "";
    $checkedF = $sexe === "F" ? "checked" : "";
    echo "Sexe: <label><input type='radio' name='sexe' value='H' {$checkedH}>H</label> ";
    echo "<label><input type='radio' name='sexe' value='F' {$checkedF}>F</label><br>";

    // Ville
    echo "Ville: <select name='ville'>";
    foreach ($villesAutorisees as $v) {
        $sel = $ville === $v ? "selected" : "";
        $vSafe = htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
        echo "<option value='{$vSafe}' {$sel}>{$vSafe}</option>";
    }
    echo "</select><br>";

    // Loisirs (checkboxes)
    foreach ($loisirsAutorises as $l) {
        $isChecked = in_array($l, $loisirs, true) ? "checked" : "";
        $lSafe = htmlspecialchars($l, ENT_QUOTES, 'UTF-8');
        echo "<label><input type='checkbox' name='loisirs[]' value='{$lSafe}' {$isChecked}> {$lSafe}</label> ";
    }
    echo "<br>";

    echo "<label>Animaux: <input type='text' name='animaux' value='{$animauxSafe}'></label><br>";

    echo "<button type='submit'>Envoyer</button>";
    echo "</form>";

    echo "<p><a href='index.html'>Retour à l'accueil</a></p>";
    echo "</body></html>";
    exit;
}

// PAS D'ERREUR : affichage du récapitulatif et recherche
echo "<!doctype html><html lang='fr'><head><meta charset='utf-8'><title>Récapitulatif</title></head><body>";
echo "<h2> Récapitulatif :</h2>";
echo "<p><strong>Nom :</strong> {$nomSafe}</p>";
echo "<p><strong>Email :</strong> " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</p>";
echo "<p><strong>Sexe :</strong> {$sexeSafe}</p>";
echo "<p><strong>Ville :</strong> {$villeSafe}</p>";
echo "<p><strong>Loisirs :</strong> " . htmlspecialchars(implode(", ", $loisirs), ENT_QUOTES, 'UTF-8') . "</p>";
echo "<p><strong>Animaux :</strong> {$animauxSafe}</p>";

// Recherche dans liste fictive
$profils = [
    ["nom" => "Dupont", "ville" => "Paris", "sexe" => "H"],
    ["nom" => "Martin", "ville" => "Lyon", "sexe" => "F"],
    ["nom" => "Durand", "ville" => "Marseille", "sexe" => "H"],
];

$resultats = array_filter($profils, function($p) use ($ville, $sexe) {
    return $p["ville"] === $ville && $p["sexe"] === $sexe;
});

echo "<h2>🔍 Résultats de la recherche :</h2>";
if (count($resultats) > 0) {
    foreach ($resultats as $r) {
        $n = htmlspecialchars($r['nom'], ENT_QUOTES, 'UTF-8');
        $v = htmlspecialchars($r['ville'], ENT_QUOTES, 'UTF-8');
        $s = htmlspecialchars($r['sexe'], ENT_QUOTES, 'UTF-8');
        echo "<p>{$n} - {$v} ({$s})</p>";
    }
} else {
    echo "<p>Aucun profil trouvé pour votre recherche.</p>";
}

echo "<p><a href='index.html'>↩ Retour au formulaire</a></p>";
echo "</body></html>";
exit;
?>
