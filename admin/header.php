<?php session_start();?>

<?php include('../server/connection.php')?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- CSS only -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<style>
.login-container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh; /* Adjust as needed */
}

.form-signin {
    width: 100%;
    max-width: 330px; /* Adjust as needed */
    padding: 15px;
    margin: auto;
}

.form-group {
    margin-bottom: 1.5rem;
}
.form-group label {
    font-weight: bold;
    margin-bottom: .1rem;
    
    
}
.form-group p {
    padding: .375rem .75rem;
    background-color: #f8f9fa;
    border: 1px solid black;
    border-radius: .25rem;
    width: 50%;

}
body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }
        .container-fluid {
            padding-top: 20px;
            padding-bottom: 20px;
        }
        h2, h3, h4 {
            color: navy;
        }
        .form-control, .btn-primary {
            border-radius: 0;
        }
        table {
            width: 100%;
            margin-bottom: 20px;
            background-color: #fff;
            border: 1px solid #dee2e6;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        .pagination {
            justify-content: center;
            margin-top: 20px;
        }
        #sidebarMenu {
    position: fixed;
    top: 0;
    left: 0;
    height: 100%;
    width: 230px;
    padding-top: 56px; /* Adjust based on your header's height */
    overflow-y: auto;
    transition: all 0.3s ease;
}

#sidebarMenu .nav-link {
    padding: 10px 15px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s ease;
}

#sidebarMenu .nav-link:hover {
    background-color: navy;
    color: #fff;
}

#sidebarMenu .nav-link.active {
    background-color: navy;
    color: #fff;
}


</style>

    
</head>
<body>

<header class ="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar navbar-expand-lg"></a>
        <a class="navbar-brand col-md-3 col-lg-10 me-0 px-3" href="#">Admin Dashboard</a>
        <button class="navbar-toggle position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapsed">
            <span class="navbar-toggler-icon"></span>
        </button>

        
        <div class="navbar-nav">
            <div class="nav-item text-nowrap">
                <?php if(isset($_SESSION['admin_logged_in'])){ ?>
                <a class="nav-link px-3" href="logout.php?logout=1">Sign out</a>
                <?php } ?>
            </div>
        </div>
</header>