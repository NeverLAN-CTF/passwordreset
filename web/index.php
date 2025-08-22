<?php
    // Start session before any output
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    // Ensure $_SESSION is initialized
    if (!isset($_SESSION)) {
        $_SESSION = array();
    }
    
    // Initialize visitor counter
    if (!isset($_SESSION['visitor_count'])) {
        $_SESSION['visitor_count'] = 42;
    } else {
        $_SESSION['visitor_count']++;
    }
    
    // Include database connection
    include_once('db.php');
?>
<!DOCTYPE html>
<html>
    <head>
		<title>Das Blog</title>
		<link rel="stylesheet" href="css/main.css">
    </head>
    <body>
		<div class="sticky-header">
			<img src="images/skeleton-doot.webp" alt="Doot doot" style="width: 100px; height: 100px;">
			<h1>Das Blog</h1>
			<img src="images/skeleton-doot.webp" alt="Doot doot" style="width: 100px; height: 100px;">
		</div>
	
		<div id="main">
			<div class="column">
				<div id="sidebar" class="container">
					<img src="images/educaplay-computer.jpg" alt="computer"/>
					<p><strong>no libraries no responsiveness just vibes</strong></p>
					<a href="index.php">home</a>
					<a href="login.php">login</a>
					<div class="counter">
						Visitors: <?php echo str_pad($_SESSION['visitor_count'], 6, '0', STR_PAD_LEFT); ?>
					</div>
				</div>
			
				<div class="main-content">
					<div class="marquee">
						<span>🎉 Welcome to my awesome blog! 🎉 Under Construction 🚧 </span>
					</div>
					
					<?php
					$POSTS = [];
					
					if(array_key_exists('id',$_SESSION) && $_SESSION['id']!=''){
						$query = "SELECT * FROM `posts` WHERE `permissions`='ADMIN';";
						$data = mysqli_query($conn, $query);
						while($result = mysqli_fetch_assoc($data)){
						$POSTS[] = "
							<div class='post'>
							<h3>".$result['title']."</h3>
							<div class='post_body'>
							".$result['content']."
							</div>
							</div>
						";
						}
					}
					$query = "SELECT * FROM `posts` WHERE `permissions`='OPEN';";
					$data = mysqli_query($conn, $query);
					while($result = mysqli_fetch_assoc($data)){
						$POSTS[] = "
						<div class='post'>
							<h3>".$result['title']."</h3>
							<div class='post_body'>
							".$result['content']."
							</div>
						</div>
						";
					}
				
					if(array_key_exists("id", $_SESSION) && $_SESSION['id']!=''){
						echo("<div class='welcome'><h3>Welcome Admin!</h3><p>You have special access to secret posts!</p></div>");
					}else{	
						echo("<div class='welcome'><h3>Welcome Visitor!</h3><p>There is 1 hidden post for admins only!</p><a href='login.php' class='login-link'>Login Here!</a></div>");
					}
					foreach($POSTS as $key=>$val){
						echo($val);
					}
					?>
					
					<div class="footer">
						<p><strong>© 2025 Das Blog</strong> | Made with ❤️ and lots of coffee ☕</p>
					</div>
				</div>
			</div>
		</div>
    </body>
</html>
