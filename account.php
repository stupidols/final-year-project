<?php include('layouts/header.php');?>
<?php


include('server/connection.php');

if(!isset($_SESSION['logged_in'])){
  header('location: login.php');
  exit;
  //get orders

}

if (isset($_SESSION["user_id"])) {
  $user_id = $_SESSION["user_id"];



// Fetch orders only if the user is logged in
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$orders = $stmt->get_result();
}
if(isset($_GET['logout'])){
  if(isset($_SESSION['logged_in'])){
    // unset($_SESSION['logged_in']);
    // unset($_SESSION['user_email']);
    // unset($_SESSION['user_name']);
    // unset($_SESSION['user_id']);

    // remove all session variables
    session_unset();
    // destroy the session
    session_destroy();

    header('location: login.php');
    exit;
  }

}


if(isset($_POST['change_password'])){

      $password = $_POST['password'];
      $confirmPassword = $_POST['confirmPassword'];
      $user_email = $_SESSION['user_email'];


      //if password dont match
      if($password !== $confirmPassword){
        header('location: account.php?error=passwords dont match');

      
      //iff password is less than 6 char
      }else if(strlen($password) < 6){
        header('location: account.php?error=password must be at least 6 charachters');
      
        //no errors
      }else{
        
        $stmt = $conn->prepare("UPDATE users SET user_password= ? WHERE user_email =?");
        $stmt->bind_param('ss',md5($password),$user_email);

        if($stmt->execute()){
            
          header('location: account.php?message=password has been updated');
        }else{
          header('location: account.php?error=could not update password');
        }


      }
}






  if(isset($_GET['page_no']) && $_GET['page_no'] !=""){
                    //if user already entered the page then page number is the one tht they selected
                    $page_no = $_GET['page_no'];

                }else{
                    //if user just enter the page then default page is one
                    $page_no= 1;
                }

                //return number of products
                $stmt1 = $conn->prepare("SELECT COUNT(*) as total_orders FROM orders");
                $stmt1->execute();
                $stmt1->bind_result($total_orders);
                $stmt1->store_result();
                $stmt1->fetch();


                //product per page
                $total_orders_per_page = 10;

                $offset = ($page_no - 1) * $total_orders_per_page;

                $previous_page = $page_no - 1;
                $next_page = $page_no + 1;

                $adjacents = "2";

                $total_no_of_pages = ceil($total_orders / $total_orders_per_page);

                //get all products

                $stmt2 = $conn->prepare("SELECT * FROM orders WHERE user_id=? LIMIT ?, ?");
                $stmt2->bind_param("iii", $user_id,$offset, $total_orders_per_page);
                $stmt2->execute();
                $orders = $stmt2->get_result();
?>






  



    <!--Account-->
    <section class="my-5 py-4">
        <div class="row container mx-auto">
          <?php if(isset($_GET['payment_message'])){ ?>
            <p class="mt-5 text-center" style="color:green"><?php echo $_GET['payment_message']?></p>
          <?php } ?>
          <?php if(isset($_GET['error'])){ ?>
            <p class="mt-5 text-center"><?php echo $_GET['error']?></p>
          <?php } ?>
             
            <div class=" text-center mt-3 pt-5 col-lg-6 col-md-12 col-sm-12">
            <p class="text-center" style="color:green"><?php if(isset($_GET['register_success'])){ echo $_GET['register_success'];}?></p>
            <p class="text-center" style="color:green"><?php if(isset($_GET['login_success'])){ echo $_GET['login_success'];}?></p>
                <h3 class="font-weight-bold">Account info</h3> 
                <hr class="mx-auto">
                <div class="account-info">
                    <p>Name: <span><?php  if(isset($_SESSION['user_name'])) {echo $_SESSION['user_name'];}?></span></p>
                    <p>Email: <span><?php if(isset($_SESSION['user_email'])){ echo $_SESSION['user_email'];}?></span></p>
                    <p><a href="#orders" id="order-btn">Your Orders</a></p>
                    <p><a href="account.php?logout=1" id="logout-btn">Logout</a></p>
                </div>
            </div>          
            
            <div class="col-lg-6 col-md-12 col-sm-12">
                <form id="account-form" method="POST" action="account.php">
                  <p class="text-center" style="color:red"><?php if(isset($_GET['error'])){ echo $_GET['error'];}?></p> 
                  <p class="text-center" style="color:green"><?php if(isset($_GET['message'])){ echo $_GET['message'];}?></p> 
                    <h3>Change Password</h3>
                    <hr class="mx-auto">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" id="account-password" name="password" placeholder="Password" required>
                    </div>

                    <div class="form-group">
                        <label>Confirm password</label>
                        <input type="password" class="form-control" id="account-password-confirm" name="confirmPassword" placeholder="Confirm Password" required>
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Change Password" name="change_password" class="btn" id="change-pass-btn">
                    </div>
                </form>
            </div>
            
        </div>
    

    <!--order-->
    <section id="orders" class="orders container my-3 py-1">

        <div class="container mt-2">
            <h2 class="font-weight-bold text-center">Your Orders</h2>
            <hr class="mt-auto">
        </div>  

   

        <table class="mt-5 pt-5">
            <tr>

                <th>Order Id</th>
                <th>User Id</th>
                <th>Order Cost</th>
                <th>Order Status</th>
                <th>Order Date</th>
                <th>Order Details</th>
            </tr>   

            <?php while($row = $orders->fetch_assoc() ){?>
           
                        <tr>

                                <td>
                                  <span><?php echo $row['order_id']; ?></span>
                                </td>
                                <td>
                                  <span><?php echo $row['user_id']; ?></span>
                                </td>

                                <td>
                                  <span>RM<?php echo $row['order_cost']; ?></span>
                                </td>

                                <td>
                                  <span><?php echo $row['order_status'];?></span>
                                </td>
                                  
                                <td>
                                  <span><?php echo $row['order_date'];?></span>
                                </td>

                              <td>
                                <form method="POST" action="order_details.php">
                                  <input type="hidden" value="<?php echo $row['order_status'];?>" name="order_status"/>
                                  <input type="hidden" value="<?php echo $row['order_id'];?>" name="order_id"/>
                                  <input class="btn order-details-btn" name="order_details_btn" type="submit" value="details" />
                                </form>
                              </td>
                          </tr>

            <?php } ?>
                        
          </table>

          <nav aria-label="Page navigation example ">
                    <ul class="pagination mt-5 mx-auto ">

                        <li class="page-item <?php if($page_no<=1){echo 'disabled';}?>">
                            <a class="page-link" href="<?php if($page_no <= 1){echo '#';}else {echo "?page_no=". ($page_no-1);}?>">Previous</a>
                        </li>

                        <li class="page-item"><a class="page-link" href="?page_no=1">1</a></li>
                        <li class="page-item"><a class="page-link" href="?page_no=2">2</a></li>

                        <?php if ( $page_no>=3) {?>
                            <li class="page-item"><a class="page-link" href="#">...</a></li>
                            <li class="page-item"><a class="page-link" href="<?php echo "?page_no=".$page_no;?>"><?php echo $page_no;?></a></li>
                        <?php } ?>

                        <li class="page-item <?php if($page_no>= $total_no_of_pages){echo'disabled;';}?>">
                            <a class="page-link" href="<?php if($page_no>=$total_no_of_pages) {echo '#';} else{echo "?page_no=" .($page_no+1);}?>">Next</a>
                        </li>
                    </ul>
                
                </nav>
      
    </section>

  



    <?php include('layouts/footer.php');?>