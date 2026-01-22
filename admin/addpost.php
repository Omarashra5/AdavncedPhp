<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "./includes/header.php";
include "./includes/navbar.php";
?>

<div class="container-fluid mt-3">
  <div class="row">
    <div class="col-2">
      <div class="nav flex-column">
        <h3>MAIN MNUE</h3>
        <a class="nav-link" href="">Dashborad</a>
        <h3>CONTENT</h3>
        <a class="nav-link" href="posts.php">Posts</a>
        <a class="nav-link" href="categoryes.php">Categoryes</a>
        <a class="nav-link" href="">Comments</a>
        <h3>MANGMENT</h3>
        <a class="nav-link" href="">Users</a>
        <h3>OTHER</h3>
        <a class="nav-link" href="">View Site</a>
      </div>
    </div>
    <div class="col-10">
      <div class="mt-3 p-3 bg-primary text-light text-center">
        <h3>Add New Post </h3>
      </div>
      <form action="" method="post" enctype="multipart/form-data">
        <div class="mt-3">
          <label for="">Title</label>
          <input type="text" name="title" class="form-control" id="">
        </div>
        <div class="mt-3">
          <label for="">Content</label>
          <textarea type="text" name="content" class="form-control" id=""></textarea>
        </div>
        <div class="mt-3">
          <label for="">image</label>
          <input type="file" name="img" class="form-control" id="" />
        </div>
        <div class="mt-3">
          <select name="id" class="form-select" id="">
            <?php
            $retreve = $pdo->query("SELECT * FROM `categorys`");
            foreach ($retreve as $cat):
            ?>
              <option value="<?= $cat['id'] ?>"> <?= $cat['name'] ?> </option>
            <?php endforeach; ?>
          </select>
          <div class="mt-3">
            <select name="status" id="" class="form-select">
              <option value="draft" >Draft</option>
              <option value="publiched">Published</option>
            </select>
          </div>
        </div>
        <div class="mt-3">
          <button class="btn btn-primary w-100" name="add_btn">Add</button>
        </div>
      </form>
      <?php
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $title   = $_POST['title'];
        $content = $_POST['content'];
        $cat_id  = $_POST['id'];
        $status = $_POST['status'];
        $img_name = $_FILES['img']['name'];
        if ($img_name) {
          $imgTarget = '../up/';
          move_uploaded_file($_FILES['img']['tmp_name'], $imgTarget . $img_name);
          $stmt = $pdo->prepare("INSERT INTO `posts` (`title`, `content`, `cat_id` , `image` , `status`) VALUES (?, ?, ?,?,?)");
          $stmt->execute([$title, $content, $cat_id, $img_name, $status]);
          echo "<div class='alert alert-success mt-3'>Post added successfully!</div>";
        }
      }
      ?>
    </div>
  </div>
</div>

<?php
include "./includes/footer.php";
?>