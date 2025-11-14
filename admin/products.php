<?php include('header.php'); ?>

<?php 

if(!isset($_SESSION['admin_logged_in'])){
    header('location: login.php');
    exit();
    
}

?>

<?php 


//get orders

   
   
                if(isset($_GET['page_no']) && $_GET['page_no'] !=""){
                    //if user already entered the page then page number is the one tht they selected
                    $page_no = $_GET['page_no'];

                }else{
                    //if user just enter the page then default page is one
                    $page_no= 1;
                }

                //return number of products
                $stmt1 = $conn->prepare("SELECT COUNT(*) as total_records FROM products");
                $stmt1->execute();
                $stmt1->bind_result($total_records);
                $stmt1->store_result();
                $stmt1->fetch();


                //product per page
                $total_records_per_page = 10;

                $offset = ($page_no-1) * $total_records_per_page;

                $previous_page = $page_no - 1;
                $next_page = $page_no + 1;

                $adjacents = "2";

                $total_no_of_pages = ceil($total_records/$total_records_per_page);

                //get all products

                $stmt2 = $conn->prepare("SELECT * FROM products LIMIT $offset,$total_records_per_page");
                $stmt2->execute();
                $products = $stmt2->get_result();


  
?>




    <div class="container-fluid">
        <div class="row" style="min-height: 1000px">
          

        <?php include ('sidemenu.php'); ?>

            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
            <h3>Dasboard</h3>  
                    <!-- Your dashboard content goes here -->



                    <h2>Products</h2>
                    <?php if(isset($_GET['edit_success_message'])) {?>
                        <p class="text-center" style="color: green;"><?php echo $_GET['edit_success_message'];?></p>
                    <?php } ?>
                    

                    <?php if(isset($_GET['edit_failure_message'])) {?>
                        <p class="text-center" style="color: red;"><?php echo $_GET['edit_failure_message'];?></p>
                    <?php } ?>

                    <?php if(isset($_GET['deleted_successfully'])) {?>
                        <p class="text-center" style="color: green;"><?php echo $_GET['deleted_successfully'];?></p>
                    <?php } ?>

                    <?php if(isset($_GET['deleted_failure'])) {?>
                        <p class="text-center" style="color: red;"><?php echo $_GET['deleted_failure'];?></p>
                    <?php } ?>

                    <?php if(isset($_GET['product_created'])) {?>
                        <p class="text-center" style="color: green;"><?php echo $_GET['product_created'];?></p>
                    <?php } ?>

                    <?php if(isset($_GET['product_failed'])) {?>
                        <p class="text-center" style="color: red;"><?php echo $_GET['product_failed'];?></p>
                    <?php } ?>

                    <?php if(isset($_GET['images_updated'])) {?>
                        <p class="text-center" style="color: green;"><?php echo $_GET['images_updated'];?></p>
                    <?php } ?>

                    <?php if(isset($_GET['images_failed'])) {?>
                        <p class="text-center" style="color: red;"><?php echo $_GET['images_failed'];?></p>
                    <?php } ?>

                    <div class="table-responsive">
                        <table class="table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th scope="col">Product ID</th>
                                    <th scope="col">Product Image</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Product Category</th>
                                    <th scope="col">Product Offer</th>
                                    <th scope="col">Edit</th>
                                    <th scope="col">Delete</th>
                                <tr>
                            </thead>      
                            <tbody> 
                            <?php foreach($products as $product){?>

                                <tr>
                                    <td><?php echo $product['product_id'];?></td>
                                    <td><img src="<?php echo"../assets/imgs/". $product['product_image'];?>" style="width: 70px; height: 70px;"/></td>
                                    <td><?php echo $product['product_name'];?></td>
                                    <td><?php echo "RM".$product['product_price'];?></td>
                                    <td><?php echo $product['product_category'];?></td>
                                    <td><?php echo $product['product_special_offer'] . "%";?></td>
                                   <!--<td><a class="btn btn-warning" href="<?php echo  "edit_images.php?product_id=".$product['product_id']."&product_name=".$product['product_name'];?>" >Update</a></td>-->
                                    <td><a class="btn btn-primary" href="edit_product.php?product_id=<?php echo $product['product_id'];?>">Edit</a></td>
                                    <td><a class="btn btn-danger" href="delete_product.php?product_id=<?php echo $product['product_id'];?>">Delete</a></td>
                                </tr>
                            <?php }?>
                            </tbody>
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
            </main>
        </div>



        
    </div>

    <!-- JS, Popper.js, and jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
