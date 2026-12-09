<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Contact Us</title>
	<link rel="stylesheet" href="ccc_styles.css">
</head>
<body class="page-contact">
	<!-- Include Header Here Later -->
	<?php include "ccc_header.php"; ?>

	<main class="container">
		<h2>Contact Us Today!</h2>
		<form class="contact-form" action="#" method="post">
			<label for="cust_name">Please tell us your name:</label>
			<input type="text" id="cust_name" name="cust_name" placeholder="First and Last name" autofocus>

			<label for="cust_email">What is your email?</label>
			<input type="email" id="cust_email" name="cust_email">

			<input type="submit" name="submit" value="Submit Now!">
		</form>
	</main>

	<!-- Add Footer Here Later -->
	<?php include "ccc_footer.php"; ?>
</body>
</html>
