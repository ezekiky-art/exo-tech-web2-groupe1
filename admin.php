<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

try {
    $db = new PDO("mysql:host=localhost;dbname=upb_bd_td_web;charset=utf8", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}

if (isset($_POST['ajouter'])) {
    if (!is_dir("uploads"))
        mkdir("uploads");

    $photo = "uploads/" . time() . "_" . basename($_FILES["photo"]["name"]);
    move_uploaded_file($_FILES["photo"]["tmp_name"], $photo);

    $sql = "INSERT INTO ouvriers(nom, specialite, experience, prix, photo) VALUES(?,?,?,?,?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([$_POST['nom'], $_POST['specialite'], $_POST['experience'], $_POST['prix'], $photo]);

    header("Location: admin.php");
    exit();
}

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

    header("Location: admin.php");
    exit();
}

if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $stmt = $db->prepare("DELETE FROM ouvriers WHERE id=?");
    $stmt->execute([$id]);

    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Ouvriers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-primary">ADMINISTRATEUR</h1>
            <a href="logout.php" class="btn btn-danger">Déconnexion</a>
        </div>

        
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

</body>

</html>