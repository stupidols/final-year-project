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
$stmt1 = $conn->prepare("SELECT COUNT(*) as total_records FROM orders");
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
if(isset($_GET["fm"]) && isset($_GET["fy"])){
    $fYear = $_GET["fy"];
    $fMonth = $_GET["fm"];
}else{
    $fYear = date("Y");
    $fMonth = date("m");
}

$stmt2 = $conn->prepare("SELECT * FROM orders WHERE order_status IN ( 'paid' , 'shipped' , 'delivered')  AND YEAR(order_date) = '$fYear' AND MONTH(order_date) = '$fMonth' LIMIT $offset,$total_records_per_page");
$stmt2->execute();
$orders = $stmt2->get_result();

$stmt3 = $conn->prepare("SELECT SUM(order_cost) FROM orders WHERE order_status IN ( 'paid' , 'shipped' , 'delivered') AND YEAR(order_date) = '$fYear' AND MONTH(order_date) = '$fMonth'");
$stmt3->execute();
$stmt3->bind_result($total);
$stmt3->fetch();
$stmt3->close();

$stmt4 = $conn->prepare("SELECT SUM(product_quantity) FROM order_items WHERE order_id IN (SELECT order_id FROM orders WHERE order_status IN ( 'paid' , 'shipped' , 'delivered')  AND YEAR(order_date) = '$fYear' AND MONTH(order_date) = '$fMonth')");
$stmt4->execute();
$stmt4->bind_result($total_items_sold);
$stmt4->fetch();
$stmt4->close();

$stmt4 = $conn->prepare("SELECT product_id, SUM(product_quantity) as total_sold FROM order_items WHERE order_id IN (SELECT order_id FROM orders WHERE order_status IN ( 'paid' , 'shipped' , 'delivered')  AND YEAR(order_date) = '$fYear' AND MONTH(order_date) = '$fMonth') GROUP BY product_id");
$stmt4->execute();
$result = $stmt4->get_result();
?>




    <div class="container-fluid">
        <div class="row" style="min-height: 1000px">
          

        <?php include ('sidemenu.php'); ?>

            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
            <h3>Sales Report</h3>  
                    <!-- Your dashboard content goes here -->

                    <h2>Report</h2>

                    <form method="GET">
                    <div class="form-row align-items-center">
                        <div class="col-sm-3 my-1">
                            <label class="sr-only" for="inlineFormInputName">Year</label>
                            <select class="form-control" name="fy">
                                <option value="2023" <?php echo $fYear=="2023"?"selected":""; ?>>2023</option>
                                <option value="2024" <?php echo $fYear=="2024"?"selected":""; ?>>2024</option>
                            </select>
                        </div>
                        <div class="col-sm-3 my-1">
                            <label class="sr-only" for="inlineFormInputGroupUsername">Month</label>
                            <select class="form-control" name="fm">
                                    <option value="01" <?php echo $fMonth=="01"?"selected":""; ?>>Jan</option>
                                    <option value="02" <?php echo $fMonth=="02"?"selected":""; ?>>Feb</option>
                                    <option value="03" <?php echo $fMonth=="03"?"selected":""; ?>>Mar</option>
                                    <option value="04" <?php echo $fMonth=="04"?"selected":""; ?>>Apr</option>
                                    <option value="05" <?php echo $fMonth=="05"?"selected":""; ?>>May</option>
                                    <option value="06" <?php echo $fMonth=="06"?"selected":""; ?>>Jun</option>
                                    <option value="07" <?php echo $fMonth=="07"?"selected":""; ?>>Jul</option>
                                    <option value="08" <?php echo $fMonth=="08"?"selected":""; ?>>Aug</option>
                                    <option value="09" <?php echo $fMonth=="09"?"selected":""; ?>>Sept</option>
                                    <option value="10" <?php echo $fMonth=="10"?"selected":""; ?>>Oct</option>
                                    <option value="11" <?php echo $fMonth=="11"?"selected":""; ?>>Nov</option>
                                    <option value="12" <?php echo $fMonth=="12"?"selected":""; ?>>Dec</option>
                            </select>
                        </div>
                        <div class="col-auto my-1">
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>
                    </div>
                    </form>
                    <br>
                    <h4>Total sales : RM <?php echo $total; ?></h4>
                    <br>
                    <br>
                    <h4>Total item sold :  <?php echo $total_items_sold; ?></h4>
                    <br>

                    <h4>Total items sold by product:</h4>
                    <br>
                <?php
                while ($row = $result->fetch_assoc()) {
                    echo "Product ID: " . $row['product_id'] . ", Total Sold: " . $row['total_sold'] . "<br>";
                }
                ?>

                    <div class="table-responsive">
                        <table class="table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th scope="col">Order ID</th>
                                    <th scope="col">Order Status</th>
                                    <th scope="col">User ID</th>
                                    <th scope="col">Order Date</th>
                                    <th scope="col">User Phone</th>
                                    <th scope="col">Order Cost</th>
                                <tr>
                            </thead>      
                            <tbody> 
                            <?php foreach($orders as $order){?>

                                <tr>
                                    <td><?php echo $order['order_id'];?></td>
                                    <td><?php echo $order['order_status'];?></td>
                                    <td><?php echo $order['user_id'];?></td>
                                    <td><?php echo $order['order_date'];?></td>
                                    <td><?php echo $order['user_phone'];?></td>
                                    <td><?php echo $order['order_cost'];?></td>
                                </tr>
                            <?php }?>
                            </tbody>
                        </table>
                        


                <nav aria-label="Page navigation example ">
                    <ul class="pagination mt-5 mx-auto ">

                        <li class="page-item <?php if($page_no<=1){echo 'disabled';}?>">
                            <a class="page-link" href="<?php if($page_no <= 1){echo '#';}else {echo "?fy=".$fYear."&fm=".$fMonth."&page_no=". ($page_no-1);}?>">Previous</a>
                        </li>

                        <li class="page-item"><a class="page-link" href="?fy=<?php echo $fYear; ?>&fm=<?php echo $fMonth; ?>&page_no=1">1</a></li>
                        <li class="page-item"><a class="page-link" href="?fy=<?php echo $fYear; ?>&fm=<?php echo $fMonth; ?>&page_no=2">2</a></li>

                        <?php if ( $page_no>=3) {?>
                            <li class="page-item"><a class="page-link" href="#">...</a></li>
                            <li class="page-item"><a class="page-link" href="<?php echo "?fy=".$fYear."&fm=".$fMonth."&page_no=".$page_no;?>"><?php echo $page_no;?></a></li>
                        <?php } ?>

                        <li class="page-item <?php if($page_no>= $total_no_of_pages){echo'disabled;';}?>">
                            <a class="page-link" href="<?php if($page_no>=$total_no_of_pages) {echo '#';} else{echo "?fy=".$fYear."&fm=".$fMonth."&page_no=" .($page_no+1);}?>">Next</a>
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
