<?php 
	include('database/database.php');
	session_start();
    if(empty($_SESSION['ID']) || $_SESSION['EMAIL'] == '' || $_SESSION['ROLE'] != 'vender')
	{
        header("Location:signin.php");
        die();
	}

    $query = " select * from bookings ";
    $result = mysqli_query($connection,$query);

    $query1 = " select * from website ";
    $result1 = mysqli_query($connection,$query1);
    while ($row = mysqli_fetch_assoc($result1)) {
        $charge = $row['website-charge'];
        $tax = $row['tax-present'];
    }

    $query2 = " select * from vendorprofile ";
    $result2 = mysqli_query($connection,$query2);
    while ($row = mysqli_fetch_assoc($result2)) {
        $venderCharge = $row['workingcharges'];
    }

    $taxCharge = ($tax / 100) * $venderCharge;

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
                <div class="row vh-1 bg-light rounded align-items-center justify-content-center mx-0">
                    <div class="col-12">
                        <!-- Recent Sales Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Bookings</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-start align-middle table-bordered table-hover mb-0">
                            <thead>
                                <tr class="text-dark">
                                    <th scope="col">names</th>
                                    <th scope="col">phone</th>
                                    <th scope="col">service date</th>
                                    <th scope="col">service type</th>
                                    <th scope="col">payment recived</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                while($data = mysqli_fetch_assoc($result))
                                {
                                    $id = $data['id'];
                                    $name = $data['name'];
                                    $phone = $data['phone'];
                                    $serviceDate = $data['serviceDate'];
                                    $serviceType = $data['serviceType'];
                                    $payment = $data['payment'];
                            ?>
                                <tr>
                                    
                                    <td><?php echo $name ?></td>
                                    <td><?php echo $phone ?></td>
                                    <td><?php echo $serviceDate ?></td>
                                    <td><?php echo $serviceType ?></td>
                                    <td><?php echo $payment - $charge - $taxCharge ?></td>
                                    
                                    <td>
                                        <a class="btn btn-sm btn-primary" href="invoice.php?id=<?php echo $id ?>">Detail</a>
                                    </td>
                                </tr>
                            <?php
                                }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Recent Sales End -->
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