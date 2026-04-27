<?php session_start();
error_reporting(0);
include('includes/config.php'); ?>
<!DOCTYPE HTML>
<html>

<head>
	<title>TMS | Wonderfly International Travels</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<script
		type="applijewelleryion/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
	<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
	<link href="css/style.css" rel='stylesheet' type='text/css' />
	<link href='//fonts.googleapis.com/css?family=Open+Sans:400,700,600' rel='stylesheet' type='text/css'>
	<link href='//fonts.googleapis.com/css?family=Roboto+Condensed:400,700,300' rel='stylesheet' type='text/css'>
	<link href='//fonts.googleapis.com/css?family=Oswald' rel='stylesheet' type='text/css'>
	<link href="css/font-awesome.css" rel="stylesheet"> <!-- Custom Theme files -->
	<script src="js/jquery-1.12.0.min.js"></script>
	<script src="js/bootstrap.min.js"></script> <!--animate-->
	<link href="css/animate.css" rel="stylesheet" type="text/css" media="all">
	<script src="js/wow.min.js"></script>
	<script> new WOW().init(); </script> <!--//end-animate-->
</head>

<style>
	/* ===== GLOBAL ===== */
	body {
		font-family: 'Poppins', sans-serif;
		background: #f5f7fb;
	}

	/* ===== BANNER ===== */
	.banner {
		height: 400px;
		display: flex;
		align-items: center;
		justify-content: center;
		background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
			url('images/3.jpg') center/cover no-repeat;
	}

	.banner h1 {
		color: #fff;
		font-size: 42px;
		font-weight: 700;
	}

	/* ===== SECTION TITLE ===== */
	.section-title {
		font-size: 32px;
		font-weight: 700;
		margin-bottom: 30px;
	}

	/* ===== PACKAGE CARD ===== */
	.package-card {
		background: #fff;
		border-radius: 16px;
		overflow: hidden;
		box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
		transition: 0.3s;
	}

	.package-card:hover {
		transform: translateY(-8px);
		box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
	}

	.package-card img {
		height: 220px;
		width: 100%;
		object-fit: cover;
	}

	.package-content {
		padding: 20px;
	}

	.package-content h4 {
		font-size: 20px;
		font-weight: 600;
	}

	.location {
		color: #777;
		font-size: 14px;
	}

	.price {
		font-size: 22px;
		font-weight: bold;
		color: #ff6b35;
		margin: 10px 0;
	}

	/* ===== BUTTON ===== */
	.btn-modern {
		display: inline-block;
		padding: 10px 18px;
		background: linear-gradient(135deg, #ff6b35, #ff3c00);
		color: #fff;
		border-radius: 8px;
		text-decoration: none;
		transition: 0.3s;
	}

	.btn-modern:hover {
		background: #000;
		color: #fff;
	}

	/* ===== ROUTES SECTION ===== */
	.routes {
		background: #fff;
		padding: 60px 0;
	}

	.routes-box {
		text-align: center;
	}

	.routes-box h3 {
		color: #ff6b35;
		font-weight: 700;
	}

	.routes-box p {
		color: #777;
	}
</style>
</head>

<body>


	<?php include('includes/header.php'); ?>

	<!-- ===== HERO ===== -->
	<div class="banner">
		<h1>Explore The World With Us</h1>
	</div>

	<!-- ===== PACKAGES ===== -->
	<div class="container py-5">
		<h2 class="section-title text-center">Explore Packages</h2>

		<div class="row">

			<?php
			$sql = "SELECT * from tbltourpackages order by rand() limit 6";
			$query = $dbh->prepare($sql);
			$query->execute();
			$results = $query->fetchAll(PDO::FETCH_OBJ);

			foreach ($results as $result) { ?>

				<div class="col-md-4 mb-4">
					<div class="package-card">

						<img src="admin/pacakgeimages/<?php echo htmlentities($result->PackageImage); ?>" alt="">

						<div class="package-content">
							<h4><?php echo htmlentities($result->PackageName); ?></h4>

							<p class="location">
								<?php echo htmlentities($result->PackageLocation); ?>
							</p>

							<div class="price">
								₹<?php echo htmlentities($result->PackagePrice); ?>
							</div>

							<a href="package-details.php?pkgid=<?php echo htmlentities($result->PackageId); ?>"
								class="btn-modern">
								View Details
							</a>
						</div>

					</div>
				</div>

			<?php } ?>

		</div>

		<div class="text-center mt-4">
			<a href="package-list.php" class="btn-modern">View More Packages</a>
		</div>
	</div>

	<!-- ===== STATS ===== -->
	<div class="routes">
		<div class="container">
			<div class="row text-center">

				<div class="col-md-4 routes-box">
					<h3>80,000+</h3>
					<p>Enquiries</p>
				</div>

				<div class="col-md-4 routes-box">
					<h3>1,900+</h3>
					<p>Users</p>
				</div>

				<div class="col-md-4 routes-box">
					<h3>7 Cr+</h3>
					<p>Bookings</p>
				</div>

			</div>
		</div>
	</div>

	<?php include('includes/footer.php'); ?>

</body>

</html>