<?php
include "./includes/header.php";
include "./includes/navbar.php";
?>

<div class="container-fluid mt-3">
  <div class="row">
    <div class="col-2">
      <div class="nav flex-column">
        <h3>MAIN MNUE</h3>
        <a  class="nav-link" href="../index.php">Dashborad</a>
        <h3>CONTENT</h3>
        <a class="nav-link"  href="">Posts</a>
        <a  class="nav-link" href="categoryes.php">Categoryes</a>
        <a  class="nav-link" href="">Comments</a>
        <h3>MANGMENT</h3>
        <a  class="nav-link" href="">Users</a>
        <h3>OTHER</h3>
        <a class="nav-link"  href="">View Site</a>
      </div>
    </div>
    <div class="col-10">
      <h2>Posts Bage</h2>
      <a href="addpost.php" class="btn btn-primary w-100">Add Post</a>
      <table class="table table-dark table-hover table-striped mt-3">
        <thead>
          <tr>
            <th>id</th>
            <th>Title</th>
            <th>Content</th>
            <th>Status</th>
            <th>image</th>
            <th>created_at</th>
            <th>Actions</th>
          </tr>
        </thead>
        <?php 
        $stmt=$pdo->query("SELECT * FROM posts");
        foreach($stmt as $post):
        ?>
        <tbody>
          <tr>
            <td><?=$post['id']?></td>
            <td><?=$post['title']?></td>
            <td><?=$post['content']?></td>
            <td><?=$post['status']?></td>
            <td>
              <img src="../up/<?=$post['image']?>" width="50" alt="">
            </td>
            <td><?=$post['created_at']?></td>
            <td>
              <a href="" class="btn btn-warning">Edit</a>
              <a href="" class="btn btn-danger">Delete</a>
            </td>
          </tr>
          <?php endforeach?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php
include "./includes/footer.php";
?>