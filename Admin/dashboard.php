<?php
include('init.php');
$q1 = $connect->prepare("SELECT *from user");
$q1->execute();
$userCount = $q1->rowCount();

$q2 = $connect->prepare("SELECT *from categories");
$q2->execute();
$cateCount = $q2->rowCount();

$q3 = $connect->prepare("SELECT *from posts");
$q3->execute();
$postCount = $q3->rowCount();

$q4 = $connect->prepare("SELECT *from comments");
$q4->execute();
$commentCount = $q4->rowCount();

?>

<div class="container mt-5 pt-5 text-center">
    <div class="row">
        <div class="col-md-3" text-center>
            <div class="box">
                <i class="fa-solid fa-user fa-2xl m-3"></i>
                <h3 class="my-3">Users</h3>
                <h6 class="m-3"><?php echo $userCount   ?></h6>
                <a href="Users.php" class="btn btn-success">show</a>
            </div>
        </div>
         <div class="col-md-3" text-center>
            <div class="box">
                <i class="fa-solid fa-shapes fa-2xl"></i>
                <h3 class="my-3">Categories</h3>
                <h6 class="m-3"><?php echo $cateCount ?></h6>
                <a href="categories.php" class="btn btn-primary">show</a>
            </div>
        </div>
        <div class="col-md-3" text-center>
            <div class="box">
                <i class="fa-solid fa-address-card fa-2xl"></i>
                <h3 class="my-3">Posts</h3>
                <h6 class="m-3"><?php echo $postCount   ?></h6>
                <a href="posts.php" class="btn btn-warning">show</a>
            </div>
        </div>
        <div class="col-md-3" text-center>
            <div class="box">
                <i class="fa-solid fa-comment fa-2xl"></i>
                <h3 class="my-3">Comments</h3>
                <h6 class="m-3"><?php echo $commentCount   ?></h6>
                <a href="comments.php" class="btn btn-danger">show</a>
            </div>
        </div>
    </div>
</div>

  <?php
include('includes/temp/footer.php')


?>
