<?php

require_once "../config/database.php";
require_once "../models/Terrain.php";

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../views/login.php");
    exit();
}

$db = new Database();
$conn = $db->connect();

$terrain = new Terrain($conn);

if (isset($_POST['add'])) {

    $imageName = "";

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $imageName);
    }

    $terrain->add(
        $_POST['nom'],
        $_POST['emplacement'],
        $_POST['prix'],
        $imageName,
        $_POST['localisation']
    );

    header("Location: TerrainController.php");
    exit();
}

if (isset($_GET['delete'])) {
    $terrain->delete($_GET['delete']);
    header("Location: TerrainController.php");
    exit();
}

$terrains = $terrain->getAll();

include "../views/admin/terrains.php";