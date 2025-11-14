
<?php include('layouts/header.php'); ?>

<?php


include('server/connection.php');

//use the search section
    if(isset($_POST['search'])){

        if(isset($_GET['page_no']) && $_GET['page_no'] !=""){
            //if user already entered the page then page number is the one tht they selected
            $page_no = $_GET['page_no'];

        }else{
            //if user just enter the page then default page is one
            $page_no= 1;
        }

        
            $category = $_POST['category'];
            $price = $_POST['price'];

            //return number of products
            $stmt1 = $conn->prepare("SELECT COUNT(*) as total_records FROM products WHERE product_category=? AND product_price<=?");
            $stmt1->bind_param('si',$category,$price);
            $stmt1->execute();
            $stmt1->bind_result($total_records);
            $stmt1->store_result();
            $stmt1->fetch();


            //product per page
            $total_records_per_page = 8;

            $offset = ($page_no-1) * $total_records_per_page;

            $previous_page = $page_no - 1;
            $next_page = $page_no + 1;

            $adjacents = "2";

            $total_no_of_pages = ceil($total_records/$total_records_per_page);


            $stmt2 = $conn->prepare("SELECT * FROM products WHERE product_category=? AND product_price<=? LIMIT $offset,$total_records_per_page");
            $stmt2->bind_param('si',$category,$price);
            $stmt2->execute();
            $products = $stmt2->get_result();

         

 //return product if you ha 
    }else{

        // determined page numbers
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
        $total_records_per_page = 4;

        $offset = ($page_no-1) * $total_records_per_page;

        $previous_page = $page_no - 1;
        $next_page = $page_no + 1;

        $adjacents = "2";

        $total_no_of_pages = ceil($total_records/$total_records_per_page);

        //get all products

        $stmt2 = $conn->prepare("SELECT * FROM products LIMIT $offset,$total_records_per_page");
        $stmt2->execute();
        $products = $stmt2->get_result();
 }





?>

<?php include('layouts/header.php'); ?>

    
<!--SEARCH-->
<div class="container">
    <div class="row">
        <section id="search" class="col-lg-3" style="margin-left: 0; padding-left: 0;">
            <div class="container" style="margin-left: 0; padding-left: 0;">
                <div style="margin-left: 0; padding-left: 0;">
                    <div class="col-lg-6" style="margin-left: 0; padding-left: 0;">
                        <div class="py-3" style="margin-left: 0; padding-left: 0;">
                            <br>
                            <h4 class="mb-4">Search Products</h4>
                            <form action="shop.php" method="POST">
                                <div class="mb-4">
                                    <p class="mb-3" style="font-size: 14px; text-align: left;">Category</p>
                                    <div class="form-check">
                                        <input class="form-check-input" value="Guitar" type="radio" name="category" id="category_one" <?php if(isset($category) && $category=='Guitar'){echo 'checked';} ?>>
                                        <label class="form-check-label" for="flexRadioDeafult2">
                                            Guitar
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" value="Drum" type="radio" name="category" id="category_two" <?php if(isset($category) && $category=='Drum'){echo 'checked';} ?>>
                                        <label class="form-check-label" for="flexRadioDeafult2">
                                            Drum
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" value="Piano" type="radio" name="category" id="category_three" <?php if(isset($category) && $category=='Piano'){echo 'checked';} ?>>
                                        <label class="form-check-label" for="flexRadioDeafult2">
                                            Piano
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" value="Amplifier" type="radio" name="category" id="category_four" <?php if(isset($category) && $category=='Amplifier'){echo 'checked';} ?>>
                                        <label class="form-check-label" for="flexRadioDeafult2">
                                            Amplifier
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <p class="mb-3">Price</p>
                                    <input type="range" class="form-range w-100" name="price" value="<?php if (isset($price)) {echo $price;}else{echo "100";}?>" min="100" max="10000" id="customeRange2">
                                    <div class=" w-100 d-flex justify-content-between">
                                    <span style="float: left;">100</span>
                                    <span style="float: right;">10000</span>
                                    </div>

                                </div>

                                <div class="form-group mb-0">
                                    <input type="submit" name="search" value="Search" class="btn btn-primary">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <!--Shop-->
        <section id="Shop"  class="col-lg-9 d-flex justify-content-center">
        <div class="container">
            <div class="row mx-auto">
            <!--featured 1-->
            
                <br>
                <h3>Our Products</h3>
                <hr>
                <p>Here you can check out our  product</p>
            
            
            

                <?php while($row = $products->fetch_assoc()){ ?>

                <div onClick="window.location.href='single_product.php';" class="product text-center col-lg-3 col-md-4 col-sm-5">
                <a href="<?php echo 'single_product.php?product_id='.$row['product_id']; ?>">
                    <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>"/>
                </a>

                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h5 class="p-name"><?php echo $row['product_name'];?></h5>
                    <h4 class="p-price">RM<?php echo $row['product_price'];?></h4>
                    <a class=" buy-btn" href="<?php echo "single_product.php?product_id=".$row['product_id'];?>">Buy Now</a>
                </div>
                <?php } ?>
            
                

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
            </div>
            </div>
        </div>
        </section>
    </div>

</div>
<?php include('layouts/footer.php');?>