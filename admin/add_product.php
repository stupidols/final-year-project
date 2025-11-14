<?php include('header.php'); ?>






<div class="container-fluid">
    <div class="row" style="min-height: 1000px">
          

        <?php include ('sidemenu.php'); ?>

        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
            <h3>Dasboard</h3>  


            <h2>Add New Product</h2>
            <div class="table-responsive">
    <div class="mx-auto container">
        <form id="edit-form"  enctype="multipart/form-data" method="POST" action="create_product.php">
            <p style="color: red;"><?php if (isset($_GET['error'])) { echo $_GET['error']; } ?></p>
            
                
                <div class="form-group mt-2">
                    <label>Title</label>
                    <input type="text" class="form-control" id="product-name"  name="name" placeholder="Title" required />
                </div>
                <div class="form-group mt-2">
                    <label>Description</label>
                    <input type="text" class="form-control" id="product-desc"  name="description" placeholder="Description" required />
                </div>
                <div class="form-group mt-2">
                    <label>Price</label>
                    <input type="text" class="form-control" id="product-price"  name="price" placeholder="Price" required />
                </div>
                <div class="form-group mt-2">
                    <label>Category</label>
                    <select class="form-select" required name="category">
                        <option value="Guitar">Guitar</option>
                        <option value="Drum">Drum</option>
                        <option value="Piano">Piano</option>
                        <option value="Amplifier">Amplifier</option>
                    </select>
                </div>
                <div class="form-group mt-2">
                    <label>Special Offer</label>
                    <input type="number" class="form-control" id="product-offer"  name="offer" placeholder="Sales %" />
                </div>

                <div class="form-group mt-2">
                    <label>Image 1</label>
                    <input type="file" class="form-control" id="image1"  name="image1" placeholder="Image 1" required />
                </div>

                <div class="form-group mt-2">
                    <label>Image 2</label>
                    <input type="file" class="form-control" id="image2"  name="image2" placeholder="Image 2" required />
                </div>

                <div class="form-group mt-2">
                    <label>Image 3</label>
                    <input type="file" class="form-control" id="image3"  name="image3" placeholder="Image 3" required />
                </div>

                <div class="form-group mt-2">
                    <label>Image 4</label>
                    <input type="file" class="form-control" id="image4"  name="image4" placeholder="Image 4" required />
                </div>

                <div class="form-group mt-3">
                    <input type="submit" class="btn btn-primary" name="create_product" value="Create" />
                </div>
            
        </form>
    </div>
</div>


        </main>

    </div>
</div>

