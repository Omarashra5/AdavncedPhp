<?php
include "./includes/header.php";
include "./includes/navbar.php";
$retreve = $pdo->query("SELECT * FROM `categorys`");
?>

<div class="container-fluid mt-3">
  <div class="row">
    <div class="col-2">
      <div class="nav flex-column">
        <h3>MAIN MNUE</h3>
        <a class="nav-link" href="../index.php">Dashborad</a>
        <h3>CONTENT</h3>
        <a class="nav-link" href="posts.php">Posts</a>
        <a class="nav-link" href="">Categoryes</a>
        <a class="nav-link" href="">Comments</a>
        <h3>MANGMENT</h3>
        <a class="nav-link" href="">Users</a>
        <h3>OTHER</h3>
        <a class="nav-link" href="">View Site</a>
      </div>
    </div>
    <div class="col-10">
      <h2>Categoryes</h2>
      <div class="row">
        <div class="col-6">
          <div class="card p-3">
            <div class="card-title bg-primary p-3 text-center text-light">
              <h4>Add New Row</h4>
            </div>
            <form action="" method="post">
              <div class="mt-3">
                <label for="">Name</label>
                <input type="text" name="name" class="form-control" id="">
              </div>
              <div class="mt-3">
                <label for="">description</label>
                <input type="text" name="description" class="form-control" id="">
              </div>
              <div class="mt-3">
                <button class="btn btn-primary w-100" name="add_btn">Add</button>
              </div>
            </form>
            <?php
            if (isset($_POST['add_btn'])) {
              $name = $_POST['name'];
              $description = $_POST['description'];
              $stmt = $pdo->prepare("INSERT INTO `categorys`( `name`, `description`) VALUES (?,?)");
              $stmt->execute([$name, $description]);
              header("Location:categoryes.php");
            }

            ?>
          </div>
        </div>
        <div class="col-6">
          <?php
          if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $select = $pdo->prepare("SELECT * FROM categorys where id = ?");
            $select->execute([$id]);
            $fetch = $select->fetch();
          ?>
            <?php if (isset($_POST['edit_btn'])) {
              $name = $_POST['name'];
              $description = $_POST['description'];
              $stmt = $pdo->prepare("UPDATE `categorys` SET `name`= ?  ,`description`= ? where id = ?");
              $stmt->execute([$name, $description, $id]);
            } ?>
            <div class="card p-3">
              <div class="card-title bg-warning p-3 text-center text-light">
                <h4>Edit Row</h4>
              </div>
              <form action="" method="post">
                <div class="mt-3">
                  <label for="">Name</label>
                  <input type="text" name="name" value="<?= $fetch['name'] ?>" class="form-control" id="">
                </div>
                <div class="mt-3">
                  <label for="">description</label>
                  <input type="text" name="description" value="<?= $fetch['description'] ?>" class="form-control" id="">
                </div>
                <div class="mt-3">
                  <button class="btn btn-warning w-100" name="edit_btn">Edit</button>
                </div>
              </form>
            </div>
          <?php }; ?>
        </div>
      </div>
      <?php
      if (isset($_GET['id_delete'])) {
        $id = $_GET['id_delete'];
        $stmt = $pdo->prepare("DELETE FROM categorys where id = ?");
        $stmt->execute([$id]);
        header("location:categoryes.php");
      }
      ?>
      <table class="table table-success table-hover table-striped mt-3">
        <thead>
          <tr>
            <th>id</th>
            <th>name</th>
            <th>description</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($retreve as $category): ?>
            <tr>
              <td><?= $category['id'] ?></td>
              <td><?= $category['name'] ?></td>
              <td><?= $category['description'] ?></td>
              <td>
                <a href="categoryes.php?id=<?= $category['id']; ?>" class="btn btn-primary">Update</a>
                <a href="categoryes.php?id_delete=<?= $category['id'] ?>" class="btn btn-danger">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php
include "./includes/footer.php";
?>