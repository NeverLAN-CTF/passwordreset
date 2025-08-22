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
    
    require_once('db.php');

    $_SESSION['error']='';

    if(array_key_exists('username', $_POST) && $_POST['username']!=''){
        $name = strtolower(mysqli_real_escape_string($conn, $_POST['username']));
        $query = "SELECT * FROM `users` WHERE `name`='".$name."' LIMIT 1;";
        if($data = mysqli_query($conn, $query)){
            if($result = mysqli_fetch_assoc($data)){
                $username = mysqli_real_escape_string($conn, $result['name']);
                header('Location: reset2.php?username='.$username);
                exit();
            }else{
                $_SESSION['error'] = '<p style="color: #ee11bb; font-weight: bold; text-shadow: 0 0 10px #ee11bb;">❌ Username not found!</p>';
            }
        }else{
            $_SESSION['error'] = "<p style='color: #ee11bb; font-weight: bold; text-shadow: 0 0 10px #ee11bb;'>❌ Couldn't connect to database...</p>";
        }
    }
?>
<!DOCTYPE html>
<html>
    <head>
		<title>Password Reset Step 1 - Das Blog</title>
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
						<span> Did  you forget your password again? <img src="images/cat-hugs.gif" alt="forgot password" style="width: 100px; height: 100px;"> </span>
					</div>
					<div class="step-indicator">
						Password Reset - Step 1 of 4
					</div>
					
					<div class="container">
						<h2>Enter Your Username</h2>
						<p>Please enter your username to begin the password reset process.</p>
						
						<?php
						if($_SESSION['error']!=''){
							echo($_SESSION['error']);
							unset($_SESSION['error']);
						}
						?>
					
						<form action="?" method="POST">
							<label for="username">👤 Username:</label>
							<input name="username" type="text" placeholder="Enter your username" required/>
							
							<input type="submit" value="Continue to Step 2!"/>
						</form>
					</div>
				</div>
			</div>
		</div>
    </body>
</html>
