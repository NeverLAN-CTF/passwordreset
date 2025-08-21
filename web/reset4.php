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

    if(array_key_exists('passed', $_GET) &&
       array_key_exists('username', $_GET) &&
       array_key_exists('new_pass', $_GET)){
	if($_GET['passed']=='true'){
	    $Npass = mysqli_real_escape_string($conn, $_GET['new_pass']);
	    $user = mysqli_real_escape_string($conn, $_GET['username']);
	    $query="UPDATE `users` SET `password`='".$Npass."' WHERE `name`='".$user."';";
	    if($data = mysqli_query($conn, $query)){
		$success = true;
		$message = "Password has been reset";
	    }else{
		$success = false;
		$message = "Oops, An error occurred";
		$error = mysqli_error($conn);
	    }
	}else{
	    $success = false;
	    $message = "Sorry, looks like you missed a security question";
	}
    }else{
	$success = false;
	$message = "You must reset your password";
    }
?>
<!DOCTYPE html>
<html>
    <head>
		<title>Password Reset Complete - Das Blog</title>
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
					<?php if($success): ?>
					<div class="marquee">
						<span>🎉 Password reset successful! <img src="images/celebrate-1.gif" alt="cat" style="width: 50px; height: 50px;"> Time to test your new password! <img src="images/celebrate-2.webp" alt="cat" style="width: 50px; height: 50px;"> </span>
					</div>
					<div class="step-indicator">
						Password Reset - Complete!
					</div>
					
					<div class="success-message">
						<h3>Password Reset Complete!</h3>
						<p>Your password has been successfully updated!</p>
					</div>
					
					<div class="container">
						<h2>Success!</h2>
						<p>You have successfully reset the password!</p>
						<p>Now you can try logging in with the new credentials.</p>
					</div>
					
					<div style="text-align: center; margin-top: 20px;">
						<a href="login.php">Log In</a>
						<a href="index.php">Back to Home</a>
					</div>
					<?php else: ?>
					<div class="marquee">
						<span>❌ <?php echo htmlspecialchars($message); ?> <img src="images/failed.gif" alt="fail" style="width: 50px; height: 50px;"> </span>
					</div>
					<div class="step-indicator">
						Password Reset - Failed
					</div>
					
					<div class="container">
						<h2>Error</h2>
						<p><?php echo htmlspecialchars($message); ?></p>
						<?php if(isset($error)): ?>
						<p style="color: #ee11bb; font-family: monospace;"><?php echo htmlspecialchars($error); ?></p>
						<?php endif; ?>
					</div>
					
					<div style="text-align: center; margin-top: 20px;">
						<?php if(strpos($message, 'security question') !== false): ?>
						<a href="reset2.php?username=<?php echo htmlspecialchars($_GET['username']); ?>">Try Again?</a>
						<?php else: ?>
						<a href="reset1.php">Start Over</a>
						<?php endif; ?>
						<a href="index.php">Back to Home</a>
					</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
    </body>
</html>
