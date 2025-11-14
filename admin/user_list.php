<?php include('header.php'); ?>

<?php 

if(!isset($_SESSION['admin_logged_in'])){
    header('location: login.php');
    exit();
    
}

?>


<?php
// Your database connection and other necessary includes go here

if(isset($_GET['delete_user'])) {
    $user_id = $_GET['delete_user'];

    // Code to delete the user based on $user_id
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param('i', $user_id);

    if($stmt->execute()) {
        header('location: user_list.php?user_deleted=User has been deleted successfully');
    } else {
        header('location: user_list.php?user_failed=Error occurred while deleting user');
    }

} else {
    // Fetch user data
    $user_query = $conn->query("SELECT * FROM users");
    $users = $user_query->fetch_all(MYSQLI_ASSOC);

    // Display user list
   
}
?>

<div class="container-fluid">
        <div class="row" style="min-height: 1000px">
          

        <?php include ('sidemenu.php'); ?>

            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
            <h3>Dasboard</h3>  

                <div class="container">
                    <h2>User List</h2>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td><?php echo $user['user_id']; ?></td>
                                <td><?php echo $user['user_name']; ?></td>
                                <td><?php echo $user['user_email']; ?></td>
                                <td>
                                    
                                <a href="user_list.php?delete_user=<?php echo $user['user_id']; ?>" class="btn btn-danger">Delete</a>

                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </main>

JS, Popper.js, and jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>