<?php

session_start();

require_once 'include/config.php';

if (empty($_SESSION['isLogin'])) {

    echo "<script>alert('Kindly login to proceed');location.href='index.php'</script>";
}

require_once 'include/header.php';

?>

    <!-- Page Header Start -->
    <div
      class="container-fluid header-bg py-5 mb-5 wow fadeIn"
      data-wow-delay="0.1s"
    >
      <div class="container py-5">
        <h1 class="display-4 text-white mb-3 animated slideInDown">About Us</h1>
        <nav aria-label="breadcrumb animated slideInDown">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a class="text-white" href="home.php">Home</a>
            </li>
            <li class="breadcrumb-item">
              <a class="text-white" href="#">Pages</a>
            </li>
            <li class="breadcrumb-item text-primary active" aria-current="page">
              About Us
            </li>
          </ol>
        </nav>
      </div>
    </div>
    <!-- Page Header End -->

    <!-- About Start -->
    <div class="container-xxl py-5">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
            <p><span class="text-primary me-2">#</span>Welcome To SHAR-ZOO</p>
            <h1 class="display-5 mb-4">
              Why You Should Visit
              <span class="text-primary">SHAR-ZOO</span> Park!
            </h1>
            <p class="mb-4">
            Pilikula Nisargadhama (or Nisarga Dhama) is a multi-purpose tourist attraction, 
              at Vamanjoor, eastern part of Mangalore city in Karnataka, managed by the District Administration of Dakshina Kannada. 
              It is a major tourist attraction of Mangalore. It attracts large number of tourists due to the availability of multiple facilities.
            </p>
            <h5 class="mb-3">
              <i class="far fa-check-circle text-primary me-3"></i>Free Car
              Parking
            </h5>
            <h5 class="mb-3">
              <i class="far fa-check-circle text-primary me-3"></i>Natural
              Environment
            </h5>
            <h5 class="mb-3">
              <i class="far fa-check-circle text-primary me-3"></i>Professional
              Guide & Security
            </h5>
            <h5 class="mb-3">
              <i class="far fa-check-circle text-primary me-3"></i>World Best
              Animals
            </h5>
            <!-- <a class="btn btn-primary py-3 px-5 mt-3" href="">Read More</a> -->
          </div>
          <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
            <div class="img-border">
              <img class="img-fluid" src="img/about.jpg" alt="" />
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- About End -->

    <!-- Facts Start -->
    <div
      class="container-xxl bg-primary facts my-5 py-5 wow fadeInUp"
      data-wow-delay="0.1s"
    >
      <div class="container py-5">
        <div class="row g-4">
          <div
            class="col-md-6 col-lg-3 text-center wow fadeIn"
            data-wow-delay="0.1s"
          >
          <?php
                                $qry = "SELECT count(animal_id ) as total FROM animal_master";
                                $resul = mysqli_query($conn, $qry);

                                if ($resul) {
                                    $rowss = mysqli_fetch_assoc($resul);
                                        $total = $rowss['total'];
                                    
                                }
                                ?>
            <i class="fa fa-paw fa-3x text-primary mb-3"></i>
            <h1 class="text-white mb-2" data-toggle="counter-up"><?php echo $total; ?></h1>
            <p class="text-white mb-0">Total Animal</p>
          </div>
          <div
            class="col-md-6 col-lg-3 text-center wow fadeIn"
            data-wow-delay="0.3s"
          >
          <?php
                                $qry = "SELECT count(adoption_id ) as total FROM animal_adoption";
                                $resul = mysqli_query($conn, $qry);

                                if ($resul) {
                                    $rowss = mysqli_fetch_assoc($resul);
                                        $total2 = $rowss['total'];
                                    
                                }
                                ?>
            <i class="fa fa-users fa-3x text-primary mb-3"></i>
            <h1 class="text-white mb-2" data-toggle="counter-up"><?php echo $total2; ?></h1>
            <p class="text-white mb-0">Adoptions</p>
          </div>
          <div
            class="col-md-6 col-lg-3 text-center wow fadeIn"
            data-wow-delay="0.5s"
          >
          <?php
                                $qry = "SELECT count(ticket_id ) as total FROM ticket_booking";
                                $resul = mysqli_query($conn, $qry);

                                if ($resul) {
                                    $rowss = mysqli_fetch_assoc($resul);
                                        $total3 = $rowss['total'];
                                    
                                }
                                ?>
            <i class="fa fa-certificate fa-3x text-primary mb-3"></i>
            <h1 class="text-white mb-2" data-toggle="counter-up"><?php echo $total3; ?></h1>
            <p class="text-white mb-0">Bookings</p>
          </div>
          <div
            class="col-md-6 col-lg-3 text-center wow fadeIn"
            data-wow-delay="0.7s"
          >
          <?php
                                $qry = "SELECT count(customer_id ) as total FROM customer_details";
                                $resul = mysqli_query($conn, $qry);

                                if ($resul) {
                                    $rowss = mysqli_fetch_assoc($resul);
                                        $total4 = $rowss['total'];
                                    
                                }
                                ?>
            <i class="fa fa-shield-alt fa-3x text-primary mb-3"></i>
            <h1 class="text-white mb-2" data-toggle="counter-up"><?php echo $total4; ?></h1>
            <p class="text-white mb-0">Customers</p>
          </div>
        </div>
      </div>
    </div>
    <!-- Facts End -->

    
<?php

require_once 'include/footer.php';

?>