<?php
include "./includes/header.php";
include "./includes/navbar.php";
?>

<div class="container-fluid mt-3">
  <div class="row">
    <div class="col-2">
      <div class="nav flex-column">
        <h3>MAIN MNUE</h3>
        <a  class="nav-link" href="">Dashborad</a>
        <h3>CONTENT</h3>
        <a class="nav-link"  href="./admin/posts.php">Posts</a>
        <a  class="nav-link" href="./admin/categoryes.php">Categoryes</a>
        <a  class="nav-link" href="">Comments</a>
        <h3>MANGMENT</h3>
        <a  class="nav-link" href="">Users</a>
        <h3>OTHER</h3>
        <a class="nav-link"  href="">View Site</a>
      </div>
    </div>
    <div class="col-10">
      <h2>Dashborad Overview</h2>
    </div>
  </div>
</div>

<?php
include "./includes/footer.php";
?>