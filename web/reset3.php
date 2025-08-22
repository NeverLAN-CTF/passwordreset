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
?>
<!DOCTYPE html>
<html>
    <head>
		<title>Password Reset Step 3 - Das Blog</title>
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
					<?php
					if(array_key_exists('passed', $_GET) &&
					array_key_exists('username', $_GET) &&
					$_GET['username'] !=''){
						if($_GET['passed'] == 'true'){
							echo('<div class="marquee">
									<span>Time to pick a new password! <img src="images/thinking-math.webp" alt="thinking pepe math" style="width: 50px; height: 50px;"> Make it something you\'ll remember this time! </span>
								</div>');
						}else{
							echo('<div class="marquee">
									<span>Security questions failed! <img src="images/failed.gif" alt="fail" style="width: 50px; height: 50px;"> Better luck next time! </span>
								</div>');
						}
					}else{
						echo('<div class="marquee">
								<span><img src="images/uh-uh-uh.gif" alt="uh-uh-uh" style="width: 50px; height: 50px;"> Access denied! <img src="images/uh-uh-uh.gif" alt="uh-uh-uh" style="width: 50px; height: 50px;"> You need to complete security questions first! <img src="images/uh-uh-uh.gif" alt="uh-uh-uh" style="width: 50px; height: 50px;"> </span>
							</div>');
					}
					?>
					<div class="step-indicator">
						Password Reset - Step 3 of 4
					</div>
					
					<?php
					if(array_key_exists('passed', $_GET) &&
					array_key_exists('username', $_GET) &&
					$_GET['username'] !=''){
						if($_GET['passed'] == 'true'){
							echo('
							<div class="container">
								<h2>Set New Password</h2>
								<p>Please enter your new password and confirm it.</p>
								
								');
							if($_SESSION['error']!=''){
								echo($_SESSION['error']);
								unset($_SESSION['error']);
							}
							echo('
								
								<div class="password-requirements">
									<h3>Password Requirements:</h3>
									<ul>
										<li>At least 8 characters long</li>
										<li>Can contain any characters</li>
										<li>Make sure to remember it!</li>
									</ul>
								</div>
								
								<form action="reset4.php" method="GET">
									<label for="new_pass">New Password:</label>
									<input name="new_pass" type="text" placeholder="Enter your new password" required/>
									
									<label for="new_pass2">Repeat Password:</label>
									<input name="new_pass2" type="text" placeholder="Confirm your new password" required/>
									
									<input type="hidden" name="username" value="'.htmlspecialchars($_GET['username']).'"/>
									<input type="hidden" name="passed" value="'.htmlspecialchars($_GET['passed']).'"/>
									<input type="submit" value="Set New Password!"/>
								</form>
							</div>
							');
						}else{
							echo('<div class="container"><h2>Security Questions Failed</h2><p>Sorry, you missed a security question!</p><a href="reset2.php?username='.$_GET['username'].'">Try Again?</a></div>');
						}
					}else{
						echo('<div class="container"><h2>Access Denied</h2><p>You must complete the security questions first!</p><a href="reset1.php">Start Over</a></div>');
					}
					?>
				</div>
			</div>
		</div>
    </body>
</html>
