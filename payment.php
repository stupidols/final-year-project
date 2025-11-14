<?php include('layouts/header.php'); ?>
<?php





if( isset($_POST['order_pay_btn'])){

    $order_status = $_POST['order_status'];
    $order_total_price = $_POST['order_total_price'];
}

?>





<!--Payment-->
<section class="my-5 py-5 text-center">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Payment</h2>
        <hr class="mx-auto " >
    </div>
    <div class="container  ">



    
    <?php  if(isset($_POST['order_status']) && $_POST['order_status'] == "not paid"){ ?>
            <?php $amount = strval($_POST['order_total_price']); ?>
            <?php $order_id = $_POST['order_id'] ?>
            <p>Total Payment: RM<?php echo $_POST['order_total_price']; ?></p>
            <div class="d-flex justify-content-center">
                <div id="paypal-button-container"></div>
            </div>
            

           <form method="post" action="server/complete_payment.php">
                
                <input type="hidden" name="order_total_price" value="<?php echo $order_total_price; ?>">
                <input type="hidden" name="order_id" value="<?php echo $order_id; ?>"> <!-- Add this line -->
                <input type="hidden" name="order_status" value="not paid"> <!-- Add this line -->
                <input id="cashOnDeliveryButton" name="cod_btn"  type="submit" class="btn btn-primary" value="Cash on Delivery">
            </form>
             

    <?php }else if(isset($_SESSION['total']) && $_SESSION['total'] !=0){ ?>
            <?php $amount = strval($_SESSION['total']); ?>
            <?php $order_id = $_SESSION['order_id'];?>
            <p>Total Payment: RM<?php echo $_SESSION['total']; ?> </p>
           <div class="d-flex justify-content-center">
                <div id="paypal-button-container"></div>
            </div>
            

            <!-- Cash on Delivery option -->
            <form method="post" action="server/complete_payment.php">
                
                <input type="hidden" name="order_total_price" value="<?php echo $order_total_price; ?>">
                <input type="hidden" name="order_id" value="<?php echo $order_id; ?>"> <!-- Add this line -->
                <input type="hidden" name="order_status" value="not paid"> <!-- Add this line -->
                <input  type="submit"  name="cod_btn" class="btn btn-primary" value="Cash on Delivery">
            </form>
             

        <?php } else { ?>
            <p>You don't have an order</p>
        <?php } ?>
    
        
         
                
                

                
    </div>
</section>


 <!-- Replace "test" with your own sandbox Business account app client ID -->
 <script src="https://www.paypal.com/sdk/js?client-id=AQtMGazMbcfSh0Pmp20L-f1VYeHzOquyfp71Qvu5j_dF7OI8y_5Ag-e-CCyczg52qiuZPvM41w40HXbo&currency=USD"></script>
    <script>
       paypal.Buttons({
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value:<?php echo $amount;?>
                        }
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(orderData){
                    //successfully capture! for demo purpose :
                    console.log('Capture result', orderData, JSON.stringify(orderData, null, 2));
                    var transaction = orderData.purchase_units[0].payments.capture[0];
                    alert('Transaction' + transaction.status + ': ' + transaction.id + '\n\nSee console for all available');

                   
                });
            }
          }).render('#paypal-button-container');

      
         

    </script>



<?php include('layouts/footer.php');?>