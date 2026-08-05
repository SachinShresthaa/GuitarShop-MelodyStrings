<?php
$conn = new mysqli("localhost", "root", "", "guitar_shop");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
/* ===== DELETE BRAND (when clicking delete) ===== */
if (isset($_GET['delete_brand'])) {
    $id = (int)$_GET['delete_brand'];

    $res = $conn->query("SELECT logo FROM brands WHERE id = $id");
    if ($row = $res->fetch_assoc()) {
        @unlink('../images/' . $row['logo']);
    }
    $conn->query("DELETE FROM brands WHERE id = $id");
    echo "<script>alert('Brand deleted successfully'); window.location.href='manage_brands.php';</script>";
    exit;
}

/* ===== ADD BRAND (form submission) =====
   Only run this when the Add Brand form itself was submitted (i.e. brand_name
   is present). This file gets included alongside addProduct.php on the same
   admin dashboard page, so without this check, submitting the Add Product
   form (also a POST) would trigger this block too with missing fields. */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['brand_name'], $_FILES['brand_logo'])) {
    $brand_name = $conn->real_escape_string($_POST['brand_name']);
    $logo_name  = basename($_FILES['brand_logo']['name']);
    $logo_path  = '../images/' . $logo_name;

    if (move_uploaded_file($_FILES['brand_logo']['tmp_name'], $logo_path)) {
        $conn->query("INSERT INTO brands (name, logo) VALUES ('$brand_name', '$logo_name')");
        echo "<script>alert('Brand added successfully'); window.location.href='index.php?products';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Brands</title>
    <link rel="stylesheet" href="../css/addprodct.css">
</head>
<style>
.upper-form {
    max-width: 650px;
    margin: 20px auto;
    padding: 30px;
    border-radius: 15px;
}
h2 {
    font-size: 25px;
    padding-bottom: 20px;
}
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    font-size: 20px;
    margin-bottom: 8px;
}
input[type="text"],input[type="file"] {
    width: 100%;
    padding: 15px;
    border-radius: 10px;
    border: 1px solid #444;
    background-color: #d8d4d4ff;
    font-size: 16px;
}
table{
    width:90%;
    margin:auto;
    border-collapse:collapse;
    margin-top:30px;
}
table th,table td{
    padding:12px;
    text-align:center;
    border:2px solid #ddd;
    font-size:16px;
}
table th{
    background:#2E2E2E;
    color:white;
}
img{border-radius:8px;}
.action-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:8px 18px;
    margin:2px;
    border-radius:8px;
    font-size:16px;
    font-weight:600;
    text-decoration:none;
    cursor:pointer;
    transition:.3s;
    border:none;
    color:white;
}
.edit{background:#28a745;}
.edit:hover{background:#1e7e34;}
.delete{background:#dc3545;}
.delete:hover{background:#b21f2d;}
</style>
<body>

<div class="upper-form">
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Brand Name:</label>
            <input type="text" name="brand_name" placeholder="Brand Name" required>
        </div>
        <div class="form-group">
            <label>Brand Logo:</label>
            <input type="file" name="brand_logo" accept="image/*" required>
        </div>
        <button type="submit" class="btn">Add Brand</button>
    </form>
</div>

<h2 style="text-align:center;">Brands List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Logo</th>
        <th>Action</th>
    </tr>
    <?php
    $brands = $conn->query("SELECT * FROM brands");
    while($b = $brands->fetch_assoc()):
    ?>
    <tr>
        <td><?= $b['id'] ?></td>
        <td><?= htmlspecialchars($b['name']) ?></td>
        <td><img src="../images/<?= htmlspecialchars($b['logo']) ?>" height="50"></td>
        <td>
            <a href="edit_brand.php?id=<?= $b['id'] ?>" class="action-btn edit">Edit</a>
            <a href="?delete_brand=<?= $b['id'] ?>" class="action-btn delete" onclick="return confirm('Delete this brand?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>