
<?php include('layouts/header.php'); ?>
<?php

include('server/connection.php');

// Retrieve a random set of related products from your database
$stmt = $conn->prepare("SELECT * FROM products ORDER BY RAND() LIMIT 4");
$stmt->execute();
$relatedProducts = $stmt->get_result();

if(isset($_GET['product_id'])){

  $product_id = $_GET['product_id'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i",$product_id);

    $stmt->execute();
  
  
    $product=$stmt->get_result();//this is an array
  
}else{

  header('location: index.php');
}



?>




    
    <!--single product-->
    <section class="container single-product my-5 pt-5">
        <div class="row mt-5">

          <?php  while($row = $product->fetch_assoc()){ ?>
            
          

            <div class="col-lg-5 col-md-6 col-sm-12">
                <img class="img-fluid w-100 pb-1" src="assets/imgs/<?php echo $row['product_image']; ?>" id="mainimg"/>
                <div class="small-img-group">
                    <div class="small-img-col">
                        <img src="assets/imgs/<?php echo $row['product_image']; ?>"width="100%" class="small-img"/>
                    </div>
                    <div class="small-img-col">
                        <img src="assets/imgs/<?php echo $row['product_image2']; ?>"width="100%" class="small-img"/>
                    </div>
                    <div class="small-img-col">
                        <img src="assets/imgs/<?php echo $row['product_image3']; ?>"width="100%" class="small-img"/>
                    </div>
                    <div class="small-img-col">
                        <img src="assets/imgs/<?php echo $row['product_image4']; ?>"width="100%" class="small-img"/>
                    </div>
                </div>
           </div>
          

            <div class ="col-lg-6 col-md-12 col-12">
                <h6>Guitar Electric</h6>
                <h3 class="py-4"><?php echo $row['product_name']; ?></h3>
                <h2>RM<?php echo $row['product_price']; ?></h2>

                <form method="POST" action="cart.php"> 
                  <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>"/>
                  <input type="hidden" name="product_image" value="<?php echo $row['product_image']; ?>"/>
                  <input type="hidden" name="product_name" value="<?php echo $row['product_name']; ?>"/>
                  <input type="hidden" name="product_price" value="<?php echo  $row['product_price']; ?>"/>

                    <input type="number" name="product_quantity" value="1"/>
                    <button class="buy-btn" type="submit" name="add_to_cart">Add To Cart</button>

                </form>
                
                <h4 class="mt-5 mb-5">Product details</h4>
                <span><?php echo $row['product_description']; ?></span>

            
          <?php } ?>
            
        </div>
    </section>

    <!--Related Product-->
    <section id="related-product" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h3>Related Product</h3>
        </div>
        <div class="row mx-auto container-fluid">
        <?php while ($product = $relatedProducts->fetch_assoc()) { ?>
            <div class="product text-center col-lg-3 col-md-4 col-sm-12">
                <img class="img-fluid mb-3" src="assets/imgs/<?php echo $product['product_image']; ?>"/>
                <h5 class="p-name"><?php echo $product['product_name']; ?></h5>
                <h4 class="p-price">RM<?php echo $product['product_price']; ?></h4>
                <a class="buy-btn" href="<?php echo "single_product.php?product_id=".$product['product_id'];?>">Buy Now</a>
                <!-- Add other product details as needed -->
            </div>
        <?php } ?>


          
        </div>
      </section>
    









    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    <script>

        var mainimg = document.getElementById("mainimg");
        var samllimg = document.getElementsByClassName("small-img");
        var originalSrc = mainimg.src;
    
        for (var i = 0; i < samllimg.length; i++) {
          samllimg[i].onclick = function() {
            if (mainimg.src === this.src) {
              mainimg.src = originalSrc;
            } else {
              mainimg.src = this.src;
            }
          }
        }
    </script>
    
<?php include('layouts/footer.php');?>