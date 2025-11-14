<?php include('header.php'); ?>


<?php 

if(isset($_GET['product_id'])){

    $product_id = $_GET['product_id']; 
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id= ?");
    $stmt->bind_param('i',$product_id);
    $stmt->execute();
    $products = $stmt->get_result();



}else if(isset($_POST['edit_btn'])){

    $product_id = $_POST['product_id'];
    $title=$_POST['title'];
    $description=$_POST['description'];
    $price=$_POST['price'];
    $offer=$_POST['offer'];
    $category=$_POST['category'];

    $stmt = $conn->prepare("UPDATE products SET product_name=?, product_description=?,product_price=?,
                            product_special_offer=?,product_category=? WHERE product_id =?");
    $stmt->bind_param('sssssi',$title,$description,$price,$offer,$category,$product_id);

    if($stmt->execute()){
        
        header('location: products.php?edit_success_message=Product has been updated successfully');

    }else{
        header('location: products.php?edit_failure_message=Error occured. try again');
    }

    

}else{
    header('products.php');
    exit;
}


?>

<div class="container-fluid">
    <div class="row" style="min-height: 1000px">
          

        <?php include ('sidemenu.php'); ?>

        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
            <h3>Dasboard</h3>  


            <h2>Products</h2>
            <div class="table-responsive">
    <div class="mx-auto container">
        <form id="edit-form" method="POST" action="edit_product.php">
            <p style="color: red;"><?php if (isset($_GET['error'])) { echo $_GET['error']; } ?></p>
            <?php foreach ($products as $product) { ?>
                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>" />
                <div class="form-group mt-2">
                    <label>Title</label>
                    <input type="text" class="form-control" id="product-name" value="<?php echo $product['product_name']; ?>" name="title" placeholder="Title" required />
                </div>
                <div class="form-group mt-2">
                    <label>Description</label>
                    <input type="text" class="form-control" id="product-desc" value="<?php echo $product['product_description']; ?>" name="description" placeholder="Description" required />
                </div>
                <div class="form-group mt-2">
                    <label>Price</label>
                    <input type="text" class="form-control" id="product-price" value="<?php echo $product['product_price']; ?>" name="price" placeholder="Price" required />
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
                    <input type="number" class="form-control" id="product-offer" value="<?php echo $product['product_special_offer']; ?>" name="offer" placeholder="Sales %" required />
                </div>
                <div class="form-group mt-3">
                    <input type="submit" class="btn btn-primary" name="edit_btn" value="Edit" />
                </div>
            <?php } ?>
        </form>
    </div>
</div>


        </main>

    </div>
</div>

