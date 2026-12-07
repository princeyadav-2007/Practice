
<?php
require 'db.php';

$q = trim($_POST['q'] ?? '');

$sql = "SELECT * FROM products WHERE name LIKE ? OR description LIKE ?";

$stmt = $conn->prepare($sql);

$search = "%$q%";

$stmt->bind_param("ss", $search, $search);

$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Search</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Product Search</h2>

    <form method="POST">
        <div class="mb-3">
            <input type="text"
                   name="q"
                   class="form-control"
                   placeholder="Search products..."
                   value="<?= htmlspecialchars($q) ?>">
        </div>

        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <hr>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
            </tr>
        </thead>

        <tbody>

        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['category']) ?></td>
                <td>$<?= htmlspecialchars($row['price']) ?></td>
                <td><?= $row['stock'] ?></td>
            </tr>
        <?php endwhile; ?>

        </tbody>
    </table>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
