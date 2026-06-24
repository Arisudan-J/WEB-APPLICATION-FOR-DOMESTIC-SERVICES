<?php 
	include('database/database.php');
	session_start();
    if(empty($_SESSION['ROLE']) || $_SESSION['EMAIL'] == '' || $_SESSION['ROLE'] != 'admin')
	{
        header("Location: ../signin.php");
        die();
	}
    
    $query = " select * from website ";
    $result = mysqli_query($connection, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $charge = $row['website-charge'];
        $tax = $row['tax-present'];
    }

    $query1 = " select * from vendors ";
    $result1 = mysqli_query($connection, $query1);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DASHMIN - Bootstrap Admin Template</title>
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
                    <h3 class="text-primary"><i class="fa fa-hashtag me-2"></i>HOME SERVICE</h3>
                </a>
                <div class="navbar-nav w-100">
                    <a href="index.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>

                    <a href="paymentInfo.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>payment info</a>

                    <a href="venderInfo.php" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>vender info</a>

                    <a href="usersInfo.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>users info</a>

                    <a href="bookings.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>bookings</a>

                    <a href="categories.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Categories</a>

                    <a href="service/logout.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Log out</a>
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
                <div class="row vh-80 bg-light rounded align-items-center justify-content-center mx-0">
                    <div class="col-md-12 text-center">
                        <h3 class="mb-4 mt-4">Profile Update</h3>

                        <div class="table-responsive">
                            <table class="table text-start align-middle table-bordered table-hover mb-0">
                                <thead>
                                    <tr class="text-dark">
                                        <th scope="col">id</th>
                                        <th scope="col">name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">phone number</th>
                                        <th scope="col">Business Name</th>
                                        <th scope="col">Business Location</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                while ($row1 = mysqli_fetch_assoc($result1)) {
                                    $id = $row1['venderId'];
                                    $name = $row1['name'];
                                    $email = $row1['email'];
                                    $phone = $row1['phone'];
                                    $businessname = $row1['businessname'];
                                    $businesslocation = $row1['businesslocation'];
                                ?>
                                    <tr>
                                        
                                        <td><?php echo $id ?></td>
                                        <td><?php echo $name ?></td>
                                        <td><?php echo $email ?></td>
                                        <td><?php echo $phone ?></td>
                                        <td><?php echo $businessname ?></td>
                                        <td><?php echo $businesslocation ?></td>
                                        <td>
                                            <a class="btn btn-sm btn-primary" href="details.php?venderId=<?php echo $id ?>">Detail</a>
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
        function getCurrentLocation() {
            if ("geolocation" in navigator) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;

                    // Set the values of the hidden input fields
                    document.getElementById("latitude").value = latitude;
                    document.getElementById("longitude").value = longitude;

                    // Display the location on the page (optional)
                    const locationDisplay = document.getElementById("locationDisplay");
                    locationDisplay.innerHTML = `Latitude: ${latitude}<br>Longitude: ${longitude}`;

                    // Continue with the form submission
                    document.querySelector("form").submit();
                });
            } else {
                alert("Geolocation is not supported by your browser.");
            }
        }
    </script>
</body>

</html>