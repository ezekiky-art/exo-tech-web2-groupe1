<?php
session_start();

// ====== DÉCONNEXION ======
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// ====== VÉRIFICATION SI DÉJÀ CONNECTÉ ======
$isLoggedIn = isset($_SESSION['admin']) && $_SESSION['admin'] === true;

// ====== TRAITEMENT CONNEXION ======
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === "admin@gmail.com" && $password === "sous123") {
        $_SESSION['admin'] = true;
        $_SESSION['email'] = $email;
        $isLoggedIn = true;
    } else {
        $error = "Email ou mot de passe incorrect !";
    }
}

// ====== CONNEXION BASE DE DONNÉES (si connecté) ======
if ($isLoggedIn) {
    try {
        $db = new PDO("mysql:host=localhost;dbname=upb_bd_td_web;charset=utf8", "root", "");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (Exception $e) {
        die("Erreur de connexion à la base : " . $e->getMessage());
    }

    // --- AJOUT ---
    if (isset($_POST['ajouter'])) {
        if (!is_dir("uploads")) mkdir("uploads");
        
        $photo = "uploads/" . time() . "_" . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], $photo);

        $sql = "INSERT INTO ouvriers(nom, specialite, experience, prix, photo) VALUES(?,?,?,?,?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([$_POST['nom'], $_POST['specialite'], $_POST['experience'], $_POST['prix'], $photo]);
        
        header("Location: login.php");
        exit();
    }

    // --- MODIFICATION ---
    if (isset($_POST['modifier'])) {
        $id = $_POST['id'];

        if (!empty($_FILES["photo"]["name"])) {
            $photo = "uploads/" . time() . "_" . basename($_FILES["photo"]["name"]);
            move_uploaded_file($_FILES["photo"]["tmp_name"], $photo);

            $sql = "UPDATE ouvriers SET nom=?, specialite=?, experience=?, prix=?, photo=? WHERE id=?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$_POST['nom'], $_POST['specialite'], $_POST['experience'], $_POST['prix'], $photo, $id]);
        } else {
            $sql = "UPDATE ouvriers SET nom=?, specialite=?, experience=?, prix=? WHERE id=?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$_POST['nom'], $_POST['specialite'], $_POST['experience'], $_POST['prix'], $id]);
        }
        
        header("Location: login.php");
        exit();
    }

    // --- SUPPRESSION ---
    if (isset($_GET['supprimer'])) {
        $id = $_GET['supprimer'];
        $stmt = $db->prepare("DELETE FROM ouvriers WHERE id=?");
        $stmt->execute([$id]);
        
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isLoggedIn ? 'CRUD Ouvriers' : 'Connexion Admin'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

<?php if (!$isLoggedIn): ?>
    <!-- ========== PAGE DE CONNEXION ========== -->
    <div class="d-flex align-items-center" style="height:100vh;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="card shadow-lg">
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <h4 class="fw-bold" style="color:#0077cc;">Connexion</h4>
                                <p class="text-muted">Connectez-vous à votre compte admin</p>
                            </div>

                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php echo $error; ?>
                                </div>
                            <?php endif; ?>

                            <form method="post">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Adresse e-mail</label>
                                    <input type="email" name="email" id="email" class="form-control"
                                        placeholder="Votre mail" required>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Code d'accès</label>
                                    <input type="password" name="password" id="password" class="form-control"
                                        placeholder="Votre code" required>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" name="login" class="btn btn-primary fw-bold"
                                        style="background-color:#0077cc; border:none;">
                                        Se connecter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="text-center text-muted mt-3">
                        © 2025 - Conçu par AMITIE Corporation
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- ========== PAGE CRUD ADMINISTRATEUR ========== -->
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-primary">ADMINISTRATEUR</h1>
            <a href="?logout=1" class="btn btn-danger">Déconnexion</a>
        </div>

        <!-- Formulaire d'ajout -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">Ajouter un ouvrier</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Service</label>
                        <input type="text" name="specialite" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Expérience</label>
                        <input type="text" name="experience" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prix</label>
                        <input type="text" name="prix" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        <input type="file" name="photo" class="form-control">
                    </div>
                    <button type="submit" name="ajouter" class="btn btn-success">Ajouter</button>
                </form>
            </div>
        </div>

        <!-- Liste des ouvriers -->
        <h2 class="text-secondary mb-3">Liste des ouvriers</h2>
        <div class="row">
            <?php
            $stmt = $db->query("SELECT * FROM ouvriers");
            while ($row = $stmt->fetch()) {
                echo "
            <div class='col-md-4'>
                <div class='card mb-4 shadow-sm'>
                    <img src='" . htmlspecialchars($row['photo']) . "' class='card-img-top' style='height:200px;object-fit:cover;' alt='" . htmlspecialchars($row['specialite']) . "'>
                    <div class='card-body'>
                        <h5 class='card-title'>" . htmlspecialchars($row['nom']) . "</h5>
                        <p class='card-text'>" . htmlspecialchars($row['specialite']) . " – " . htmlspecialchars($row['experience']) . "</p>
                        <p class='text-success fw-bold'>" . htmlspecialchars($row['prix']) . "</p>
                        
                        <form method='POST' enctype='multipart/form-data' class='mb-2'>
                            <input type='hidden' name='id' value='" . $row['id'] . "'>
                            <input type='text' name='nom' value='" . htmlspecialchars($row['nom']) . "' class='form-control mb-2'>
                            <input type='text' name='specialite' value='" . htmlspecialchars($row['specialite']) . "' class='form-control mb-2'>
                            <input type='text' name='experience' value='" . htmlspecialchars($row['experience']) . "' class='form-control mb-2'>
                            <input type='text' name='prix' value='" . htmlspecialchars($row['prix']) . "' class='form-control mb-2'>
                            <input type='file' name='photo' class='form-control mb-2'>
                            <button type='submit' name='modifier' class='btn btn-warning w-100'>Modifier</button>
                        </form>
                        
                        <a href='?supprimer=" . $row['id'] . "' class='btn btn-danger w-100' onclick='return confirm(\"Voulez-vous vraiment supprimer cet ouvrier ?\");'>Supprimer</a>
                    </div>
                </div>
            </div>";
            }
            ?>
        </div>
    </div>
<?php endif; ?>

</body>
</html>