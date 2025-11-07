<?php
include 'db.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM images WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Image</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2>Edit Image</h2>
  <form action="update.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <input type="hidden" name="old_image" value="<?php echo $row['image_path']; ?>">

    <div class="mb-3">
      <label>Title</label>
      <input type="text" name="title" value="<?php echo $row['title']; ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control"><?php echo $row['description']; ?></textarea>
    </div>

    <div class="mb-3">
      <label>Current Image</label><br>
      <img src="<?php echo $row['image_path']; ?>" width="200">
    </div>

    <div class="mb-3">
      <label>Upload New Image (optional)</label>
      <input type="file" name="image" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>
