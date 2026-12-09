<!-- Coast City Computers Header component -->
<?php
	// Pages in the nav menu: filename => label
	$nav_links = [
		"ccc_home.php"    => "Home",
		"ccc_about.php"   => "About",
		"ccc_contact.php" => "Contact",
	];

	// Name of the page currently being viewed (used to highlight its link)
	$current_page = basename($_SERVER["SCRIPT_NAME"]);
?>
<header class="site-header">
	<div class="container">
		<h1>Coast City Computers</h1>
		<p class="header-phone">Buy Online or Call: 1-800-555-9009</p>

		<nav class="site-nav" aria-label="Main navigation">
			<ul>
				<?php foreach ($nav_links as $file => $label): ?>
					<li>
						<a href="<?php echo $file; ?>"<?php if ($file === $current_page) echo ' class="active" aria-current="page"'; ?>><?php echo $label; ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
	</div>
</header>
