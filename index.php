<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Image Gallery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <h2 class="text-center mb-4">Image Gallery</h2>
  <div class="row">
    <?php
      $result = $conn->query("SELECT * FROM images ORDER BY id DESC");
      while($row = $result->fetch_assoc()):
    ?>
      <div class="col-md-4 mb-4">
        <div class="card">
          <img src="<?php echo $row['image_path']; ?>" class="card-img-top" alt="">
          <div class="card-body">
            <h5><?php echo $row['title']; ?></h5>
            <p><?php echo $row['description']; ?></p>
            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this image?')">Delete</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
</body>
</html>
