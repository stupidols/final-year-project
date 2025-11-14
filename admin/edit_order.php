<?php include('header.php'); ?>





<?php 

if(isset($_GET['order_id'])){

    $order_id = $_GET['order_id']; 
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id= ?");
    $stmt->bind_param('i',$order_id);
    $stmt->execute();
    $order = $stmt->get_result();



}else if(isset($_POST['edit_order'])){

    $order_status= $_POST['order_status'];
    $order_id=$_POST['order_id'];
    
    $stmt = $conn->prepare("UPDATE orders SET order_status=? WHERE order_id =?");
    $stmt->bind_param('si',$order_status,$order_id);

    if($stmt->execute()){
        
        header('location: dashboard.php?order_updated=Order has been updated successfully');

    }else{
        header('location: dashboard.php?order_failed=Error occured. try again');
    }

    

}else{
    header('location: dashboard.php');
    exit;
}


?>

<div class="container-fluid">
    <div class="row" style="min-height: 1000px">
          

        <?php include ('sidemenu.php'); ?>

        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
            <h3>Dasboard</h3>  


            <h2>Edit Orders</h2>
            <div class="table-responsive">
    <div class="mx-auto container">

        <form id="edit-order-form" method="POST" action="edit_order.php">
            <p style="color: red;"><?php if (isset($_GET['error'])) { echo $_GET['error']; } ?></p>


            <?php foreach ($order as $r ) { ?>
                

                <div class="form-group mt-2">
                    <label>OrderId</label>
                    <p class="my-4"><?php echo $r['order_id'];?></p>
                </div>

                <div class="form-group mt-2">
                    <label>Order Cost</label>
                    <p class="my-4"><?php echo $r['order_cost'];?></p>
                </div>


                <input type="hidden" name="order_id" value="<?php echo $r['order_id']; ?>" />


                <div class="form-group mt-3">
                    <label>Order Status</label>
                    <select class="form-select" required name="order_status">

                        <option value="not paid" <?php if($r['order_status'] =='not paid'){echo "selected";}?>>Not Paid</option>
                        <option value="paid" <?php if($r['order_status'] =='paid'){echo "selected";}?>>Paid</option>
                        <option value="shipped" <?php if($r['order_status'] =='shipped'){echo "selected";}?>>Shipped</option>
                        <option value="delivered" <?php if($r['order_status'] =='delivered'){echo "selected";}?>>Delivered</option>
                    </select>
                </div>

                <div class="form-group mt-2">
                    <label>OrderDate</label>
                    <p class="my-4"><?php echo $r['order_date'];?></p>
                </div>

                <div class="form-group mt-3">
                    <input type="submit" class="btn btn-primary" name="edit_order" value="Edit" />
                </div>

                
            <?php } ?>
        </form>
    </div>
</div>


        </main>

    </div>
</div>

