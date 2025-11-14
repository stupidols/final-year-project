<?php include('layouts/header.php'); ?>

<?php 
include('server/connection.php');

if(isset($_POST["submit"])){

    $description = $_POST["desc"];
    $user_id = $_SESSION["user_id"];
    $datetime = date("Y-m-d H:i:s");

    $stmt1 = $conn->prepare("INSERT INTO reviews (user_id, `description`, created_at) VALUES ('$user_id', '$description', '$datetime')");
    $stmt1->execute();

    echo "<script>
        alert('Review successfully added. Thank you.');
        window.location.href='reviews.php';
        </script>";
}


if(isset($_GET['page_no']) && $_GET['page_no'] !=""){
    //if user already entered the page then page number is the one tht they selected
    $page_no = $_GET['page_no'];

}else{
    //if user just enter the page then default page is one
    $page_no= 1;
}

        //return number of products
        $stmt1 = $conn->prepare("SELECT COUNT(*) as total_reviews FROM reviews");
        $stmt1->execute();
        $stmt1->bind_result($total_reviews);
        $stmt1->store_result();
        $stmt1->fetch();


        //product per page
        $total_reviews_per_page = 4;

        $offset = ($page_no-1) * $total_reviews_per_page;

        $previous_page = $page_no - 1;
        $next_page = $page_no + 1;

        $adjacents = "2";

        $total_no_of_pages = ceil($total_reviews/$total_reviews_per_page);

        //get all products

        $stmt2 = $conn->prepare("SELECT * FROM reviews JOIN users ON users.user_id = reviews.user_id ORDER BY created_at DESC LIMIT ?, ?");
        $stmt2->bind_param("ii", $offset, $total_reviews_per_page);
        $stmt2->execute();
        $reviews = $stmt2->get_result();
?>

<div class="container" style="margin-top: 150px">
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center">
                <h1>Reviews</h1>
            </div>
            <hr>
           
                <?php if(isset($_SESSION["user_id"])){ ?>
                <form method="post">
                <div class="form-group">
                    <textarea class="form-control" id="desc" name="desc" placeholder="Place your review here."></textarea>
                </div>
                <button type="submit" name="submit" class="btn btn-primary mt-3">Save</button>
                </form>
                <?php } ?>

            </div>
        </div>
        <hr>
        
            <div class="mb-5">
                <div class="row">
                <?php while($row = $reviews->fetch_assoc() ){?>
                   
                    <div class="col-md-12 margin-btm-20 mb-4">
                  
                        <div class="quote green">
                            <blockquote>
                                <p>
                                <?php echo $row["description"]; ?>                         
                                </p>
                            </blockquote>                        
                        </div>
                        <div class="quote-footer text-right">
                            <div class="quote-author-img">
                                <img src="assets/imgs/avatar.png" alt="">
                            </div>
                            <h4><?php echo $row["user_name"]; ?></h4>
                            <p>
                                <strong><?php echo date("l jS \of F Y h:i A", strtotime($row["created_at"])); ?></strong>
                            </p>
                        </div>
                    </div><!--colored quote box col-->
                    <?php } ?>
                
                </div><!--testimonials row-->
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

<?php include('layouts/footer.php');?>