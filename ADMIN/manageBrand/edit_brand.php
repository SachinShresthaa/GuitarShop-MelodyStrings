<?php
inlcude "../connection.php";

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $brand = $conn->query("SELECT * FROM brands WHERE id = $id")->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $conn->query("UPDATE brands SET name='$name' WHERE id=$id");

    header("Location: admin_panel.php");
    exit();
}
?>

<h2>Edit Brand</h2>
<form method="post">
  Brand Name: <input name="name" value="<?= $brand['name'] ?>"><br>
  <button type="submit">Update</button>
</form>
