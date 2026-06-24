<?php 
    require_once("database/database.php"); 
    session_start();
    if(empty($_SESSION['ID']) || $_SESSION['EMAIL'] == '' || $_SESSION['ROLE'] != 'vender')
	{
        header("Location:signin.php");
        die();
	}

    $Id = $_SESSION['ID'];
    $query = "select * from vendorprofile where venderId='".$Id."' ";
    $result = mysqli_query($connection,$query);
    while($row = mysqli_fetch_assoc($result))
    {
        $name = $row['name'];
        $description  = $row['description'];
        $location = $row['location'];
        $workingSpecfication = $row['workingSpecfication'];
        $phone = $row['phone'];
        $image = $row['image'];
        $categorie = $row['categorie'];
    }

    $query1 = " select * from categories ";
    $result1 = mysqli_query($connection,$query1);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Home Service Vendor Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">
                <a href="index.php" class="navbar-brand mx-2 mb-1">
                    <h3 class="text-primary"><i class="fa fa-hashtag me-2"></i>HOMESERVICE</h3>
                </a>
                <div class="navbar-nav w-100">
                    <a href="index.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>

                    <a href="updateInfo.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Info</a>

                    <a href="updateProfile.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Profile</a>

                    <a href="bookings.php" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>bookings</a>

                    <a href="" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Log out</a>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
                <a href="index.php" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-hashtag"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
            </nav>
            <!-- Navbar End -->


            <!-- Blank Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row vh-100 bg-light rounded align-items-center justify-content-center mx-0">
                    <div class="col-md-8 text-center">
                        <h3 class="mb-4">Profile Update</h3>

                        <form action="service/vendorUpdateProfileService.php?Id=<?php echo $Id ?>" method="post" enctype="multipart/form-data">

                        <div class="form-floating mb-3">
                            <input type="file" class="form-control" id="floatingInput"  value="<?php echo $image ?>" name="image"
                                placeholder="profile image">
                            <label for="floatingInput">profile image</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="floatingInput" value="<?php echo $name ?>" name="name"
                                placeholder="name">
                            <label for="floatingInput">Name</label>
                        </div>

                        <div class="form-floating mb-4">

                            <select class="form-control pb-2" id="categorie" name="categorie">
                            <option value="<?php echo $categorie ?>"><?php echo $categorie ?></option>
                                <?php
                                    while($data1 = mysqli_fetch_assoc($result1))
                                    {
                                        $id1 = $data1['id'];
                                        $name1 = $data1['name'];
                                ?>
                                <option value="<?php echo $name1 ?>"><?php echo $name1 ?></option>
                                <?php
                                    }
                                ?>
                            </select>
                            <label for="categorie">Your working categorie</label>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control" placeholder="description" name="description"
                                id="floatingTextarea" style="height: 200px;"><?php echo $description ?></textarea>
                            <label for="floatingTextarea">description</label>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control" placeholder="Address" name="location"
                                id="floatingTextarea" style="height: 100px;"><?php echo $location ?></textarea>
                            <label for="floatingTextarea">woking locations Specfication</label>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control" placeholder="Address" name="workingSpecfication"
                                id="floatingTextarea" style="height: 200px;"><?php echo $workingSpecfication ?></textarea>
                            <label for="floatingTextarea">working Specfication</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="floatingInput" value="<?php echo $phone ?>" name="phone"
                                placeholder="Phone">
                            <label for="floatingInput">Phone number</label>
                        </div>

                        <button type="submit" name="signin" value="signin" class="btn btn-primary mb-3">update</button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Blank End -->

        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <script>
        function updateLocation() {
        if ("geolocation" in navigator) {
            navigator.geolocation.getCurrentPosition(function (position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;
                var id = <?php echo $_SESSION['ID']?>;
                console.log(latitude);
                console.log(longitude);
                console.log(id);

                // Now, you can send this location data to your server-side PHP script to insert it into the database.
                // You can use AJAX to send an HTTP POST request to your PHP script.

                // Example using jQuery for AJAX (you need to include jQuery library):
                $.ajax({
                    type: "POST",
                    url: "get_data.php", // Replace with your PHP script URL
                    data: { latitude: latitude, longitude: longitude, venderId: id },
                    success: function (response) {
                        console.log("Location added to the database successfully");
                    },
                    error: function (error) {
                        console.error("Error adding location to the database");
                    }
                });
            });
        } else {
            console.error("Geolocation is not available in this browser.");
        }
    }
    updateLocation();
    setInterval(updateLocation, 10000);
    </script>
</body>

</html>