<?php include('header.php'); ?>

<?php
if(isset($_GET['product_id'])){
    $product_id=$_GET['product_id'];
    $product_name=$_GET['product_name'];
}
?>

<div class="container-fluid">
    <div class="row" style="min-height: 1000px">
        <?php include ('sidemenu.php'); ?>

        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
            <h3>Dashboard</h3>
            <h2>Admin Account</h2>

            <div class="container">
                <table class="table table-striped">
                    <tbody>
                        <tr>
                            <th scope="row">ID</th>
                            <td><?php echo $_SESSION['admin_id'];?></td>
                        </tr>
                        <tr>
                            <th scope="row">Name</th>
                            <td><?php echo $_SESSION['admin_name'];?></td>
                        </tr>
                        <tr>
                            <th scope="row">Email</th>
                            <td><?php echo $_SESSION['admin_email'];?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
