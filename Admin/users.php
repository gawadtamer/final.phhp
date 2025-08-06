<?php
session_start();
include('init.php');
$page = "All";
if(isset($_GET['page'])){
    $page = $_GET['page'];
}



if($page =="All"){


$statment = $connect->prepare("SELECT * FROM user");
$statment->execute();
$userCount = $statment->rowCount();
$resul = $statment->fetchAll();
?>

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-md-10 m-auto">

        <div class="tamer">     
       <?php
            if(isset($_SESSION['massage'])){
                echo "<h4 class='alert alert-success text-center '>".$_SESSION['massage']. "<button class='close-btn' onclick='hidemassage()'>" . "x" . "</button>"."</h4>";
                unset($_SESSION['massage']);
              
            }
        ?>
       </div>
       <div >
           <h3 class="text-center text-uppercase bg-dark text-white py-3 mb-4 rounded shadow fade-in" >Welcom To Table Of Users <span class="badge badge-success"> <?php  echo $userCount  ?></span> </h3>
              <a href="?page=create" class="custom-btn">
               <i class="fa fa-user-plus mr-2"></i> Add New User
                </a>
       </div>
         <table class="table table-dark text-center">
            <thead>
                <tr>
                    <th>ID</th>
                     <th>Name</th>
                      <th>Email</th>
                       <th>Status</th>
                        <th>Role</th>
                         <th>Created</th>
                         <th>Opration</th>
                </tr>
            </thead>
            <tbody>
              <?php
                    foreach($resul as $item){
                    ?>
                 <tr>
                    <td><?php  echo $item ['user_id'] ?></td>
                     <td><?php  echo $item ['username'] ?></td>
                      <td><?php  echo $item ['email'] ?></td>
                       <td><?php  echo $item ['status'] ?></td>
                        <td><?php  echo $item ['role'] ?></td>
                         <td><?php  echo $item ['created_at'] ?></td>
                         <td>
                            <a href="?page=show&user_id= <?php echo $item ['user_id'] ?>" class="btn btn-success"><i class="fa-solid fa-eye fa-xl"></i></a>
                             <a href="#" class="btn btn-primary"><i class="fa-solid fa-pen-to-square fa-lg"></i></a>
                              <a href="?page=delete&user_id=<?php  echo $item['user_id']  ?>" class="btn btn-danger"><i class="fa-solid fa-trash fa-lg"></i></a>
                              
                         </td>
                 </tr>
                   
                    <?php
                    }
                     ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<?php
} else if($page == 'show'){
    if(isset($_GET['user_id'])){
    $user_id = $_GET['user_id'];
    }
    $statment = $connect->prepare("SELECT * FROM user WHERE user_id =?");
    $statment->execute(array($user_id));
    $item = $statment->fetch();
    ?>

    <div class="container mt-5 pt-5">
      <div class="row">
        <div class="col-md-10 m-auto">
          <h3 class="text-center text-uppercase bg-dark text-white py-3 mb-4 rounded shadow fade-in" > Datalist Of Record <span class="badge badge-success"> 1 </span> </h3>
            <table class="table table-dark text-center">
            <thead>
                <tr>
                    <th>ID</th>
                     <th>Name</th>
                      <th>Email</th>
                       <th>Status</th>
                        <th>Role</th>
                         <th>Created</th>
                         <th>Opration</th>
                </tr>
            </thead>
            <tbody>
                 <tr>
                    <td><?php  echo $item ['user_id'] ?></td>
                     <td><?php  echo $item ['username'] ?></td>
                      <td><?php  echo $item ['email'] ?></td>
                       <td><?php  echo $item ['status'] ?></td>
                        <td><?php  echo $item ['role'] ?></td>
                         <td><?php  echo $item ['created_at'] ?></td>
                         <td>
                            <a href="users.php?page=All" class="btn btn-success"><i class="fa-solid fa-house fa-2xl"></i></a>
                           
                       </td>
                 </tr>
            </tbody>
        </table>
        </div>
    </div>
</div>

    <?php

}else if ($page == 'delete'){

if (isset($_GET['user_id'])){
    $user_id = $_GET['user_id'];
}

   $statment = $connect->prepare("DELETE FROM user WHERE user_id=? ");
   $statment->execute (array($user_id));
  $_SESSION['massage'] = "Deleted successfully";
   header('Location:users.php?page=All');
}else if ($page =="create"){
    ?>
   <div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <form action="?page=savenew" method="post" class="p-4 custom-form shadow rounded">
        <h4 class="mb-4 text-center text-uppercase text-light">Enter User ID</h4>
        
        <div class="form-group">
          <label for="id" class="font-weight-bold">ID</label>
          <input type="text" name="id" id="id" class="form-control" placeholder="<?php 
          if(isset($_SESSION['id_error'])){
            echo  $_SESSION['id_error'];
            unset ($_SESSION['id_error']);
          }
           ?>">
        
          <label for="id" class="font-weight-bold mt-3">Name</label>
          <input type="text" name="user" id="id" class="form-control " value=" <?php 
          if(isset($_SESSION['name_error'])){
            echo  $_SESSION['name_error'];
            unset ($_SESSION['name_error']);
          }
          
          ?> " >
       
          <label for="id" class="font-weight-bold mt-3">E-mail</label>
          <input type="text" name="email" id="id" class="form-control "  value=" <?php 
          if(isset($_SESSION['email_error'])){
            echo  $_SESSION['email_error'];
            unset ($_SESSION['email_error']);
          }
          
          ?> " >
          
            <label for="id" class="font-weight-bold mt-3">Password</label>
          <input type="password" name="pass" id="id" class="form-control " placeholder="Enter your password">

          
         <div class="form-group mt-3">
                <label for="status" class="font-weight-bold">User Status</label>
                <select id="status" name="status" class="form-control custom-select-box">
                <option value="0">🚫 Block</option>
                <option value="1">✅ Active</option>
                </select>
            </div>

            <br>
            
         
         <div class="form-group mt-auto">
                <label for="rola" class="font-weight-bold">rola</label>
                <select id="rola" name="rola" class="form-control custom-select-box">
                <option value="0">user</option>
                <option value="1">admin</option>
                </select>
            </div>
            
          


        </div>

       <div class="text-center mt-4">
         <button type="submit" class="btn btn-success btn-lg custom-submit-btn">Creat New User</button>
       </div>

        </div>
      </form>
    </div>
  </div>
</div>

          


          <?php

      }else if($page=='savenew'){
        
          if($_SERVER['REQUEST_METHOD']=="POST"){
            $id = $_POST['id'];
            $user = $_POST['user'];
            $email = $_POST['email'];
            $pass = $_POST['pass'];  
            $status = $_POST['status'];
              $rola = $_POST['rola'];
          
            try{


              $statment = $connect->prepare('INSERT INTO user
              (user_id,username,email,`password`,`status`,`role`,created_at)
                VALUES(?,?,?,?,?,?,now())               
              ');
              $statment->execute(array($id,$user,$email,$pass,$status,$rola)); //في الجدول بتااعي role td visual rola
              $_SESSION['message'] = "Created successfully";
              header("Location:users.php");
            }catch(PDOException $e){
              echo "
                  <div class='alert alert-danger alert-dismissible fade show text-center shadow-sm rounded' role='alert'>
                      🚫 Duplicate ID 
                      <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                          <span aria-hidden='true'>&times;</span>
                      </button>
                  </div>";
              $_SESSION['id-error'] = "Enter Anthor ID ";
                $_SESSION['name-error'] =  $user;
                  $_SESSION['user-error'] = $email;
            header('Refresh:3;url=users.php?page=create');
            }

          }
      }
      ?>


      <?php

include('includes/temp/footer.php');

?>