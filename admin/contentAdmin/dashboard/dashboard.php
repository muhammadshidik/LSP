<?php
include 'admin/controller/koneksi.php';

$id = $_SESSION['id'];
$queryUser = mysqli_query($config, "SELECT * FROM user where id = $id");
$rowUser = mysqli_fetch_assoc($queryUser);

?>

<div class="card-body">
    <div class="col-md-8 order-md-1" style="margin: auto;">
        <h3 class="text-muted">Hello, Welcome <b><?= $rowUser['username'] ?></b></h3>
    </div>
</div>

</div>