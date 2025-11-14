
<?php include('layouts/header.php'); ?>




      <!--Home-->
      <section id="home">
        <div class="container">
            <h5>NEW ARRIVAL</h5>
            <h1><span>Best Price</span> This Season</h1>
            <P>The best music instrument for the most affordable prices</P>
            <a class="nav-link" href="shop.php"><button>Shop Now</button></a>

            
        </div>
      </section>

      <!--Brands-->
      <section id="brand" class="container">
        <div class="row">
            <img class="img-fluid col-lg-3 col-md-6 col-sm-12" src="assets/imgs/brand1.jpg"/>
            <img class="img-fluid col-lg-3 col-md-6 col-sm-12" src="assets/imgs/brand2.jpg"/>
            <img class="img-fluid col-lg-3 col-md-6 col-sm-12" src="assets/imgs/brand3.jpg"/>
            <img class="img-fluid col-lg-3 col-md-6 col-sm-12" src="assets/imgs/brand4.jpg"/>
        </div>
      </section>

     

      <!--Featured-->
      <section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h3>Our Featured</h3>
            <hr>
            <p>Here you can check out our featured product</p>
        </div>
        <div class="row mx-auto container-fluid">

        <?php include('server/get_featured_products.php'); ?>



           <?php while($row= $featured_products->fetch_assoc()){ ?>
          
              <div class="product text-center col-lg-3 col-md-4 col-sm-12">
                  <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
                  <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                  </div>
                  <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
                  <h4 class="p-price">RM<?php echo $row['product_price']; ?></h4>
                  <a href="<?php echo "single_product.php?product_id=". $row['product_id'];?>">
                    <button class="buy-btn">Buy Now</button>
                  </a>
              </div>
           
            <?php } ?>
        </div>
      </section>

      <!--Banner-->
      <section id="banner" class="my-5 py-5">
        <div class="container">
            <h4>MID SEASON'S SALE</h4>
            <h1>SET COMBO <br> UP to 30% OFF</h1>
            <a class="nav-link" href="shop.php"><button>Shop Now</button></a>
        </div>
      </section>

      <!--Guitars-->



      <section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h3>Electric Guitar</h3>
            <hr>
            <p>Here you can check out electric guitar</p>
        </div>
        <div class="row mx-auto container-fluid">

              <?php include('server/get_guitar.php'); ?>


                  <?php while($row= $guitar->fetch_assoc()){ ?>

                        <div class="product text-center col-lg-3 col-md-4 col-sm-12">
                        <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
                            <div class="star">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
                            <h4 class="p-price">RM<?php echo $row['product_price']; ?></h4>
                            <a href="<?php echo "single_product.php?product_id=". $row['product_id'];?>">
                                <button class="buy-btn">Buy Now</button>
                            </a>
                        </div>
                 <?php }?>
             
           
            
        </div>
      </section>


       <!--drum-->

       <section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h3>Drum</h3>
            <hr>
            <p>Here you can check out drum</p>
        </div>
        <div class="row mx-auto container-fluid">

             <?php include('server/get_drum.php'); ?>
                    <!-- 1-->
                 <?php while($row= $drum->fetch_assoc()){ ?>
                    
                    <div class="product text-center col-lg-3 col-md-4 col-sm-12">
                    <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
                        <div class="star">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
                        <h4 class="p-price">RM<?php echo $row['product_price']; ?></h4>
                        <a href="<?php echo "single_product.php?product_id=". $row['product_id'];?>">
                            <button class="buy-btn">Buy Now</button>
                        </a>
                    </div>
                 <?php }?>
           
            
        </div>
      </section>

       <!--piano-->

       <section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h3>Piano</h3>
            <hr>
            <p>Here you can check out piano</p>
        </div>
        <div class="row mx-auto container-fluid">
          <!-- 1-->
          <?php include('server/get_piano.php'); ?>
                    <!-- 1-->
                 <?php while($row= $piano->fetch_assoc()){ ?>
                    
                    <div class="product text-center col-lg-3 col-md-4 col-sm-12">
                    <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
                        <div class="star">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
                        <h4 class="p-price">RM<?php echo $row['product_price']; ?></h4>
                        <a href="<?php echo "single_product.php?product_id=". $row['product_id'];?>">
                            <button class="buy-btn">Buy Now</button>
                        </a>
                    </div>
                 <?php }?>
           
            
        </div>
      </section>

      
   
<?php include('layouts/footer.php');?>