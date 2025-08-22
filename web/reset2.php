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
    
    if(array_key_exists('username', $_GET) && $_GET['username']!=''){
        $user = mysqli_real_escape_string($conn, strtolower($_GET['username']));
        $query = "SELECT `sq1`, `sq2`, `sa1`, `sa2` FROM `users` WHERE `name`='".$user."' LIMIT 1;";
        $data = mysqli_query($conn, $query);
        $result = mysqli_fetch_assoc($data);
    }else{
        die("<h3><a href='reset1.php'>Please pick a username first</a></h3>");
    }
    
    if(array_key_exists('sa1', $_GET) &&
       array_key_exists('sa2', $_GET) &&
       array_key_exists('username', $_GET) &&
       $_GET['username'] !=''){
        if($_GET['sa1'] == $result['sa1'] && $_GET['sa2'] == $result['sa2']){
            header('Location:reset3.php?passed=true&username='.$_GET['username']);
        }else{
            header('Location:reset3.php?passed=false&username='.$_GET['username']);
        }
    }

    $_SESSION['error']='';

    if(array_key_exists('security_answer', $_POST) && $_POST['security_answer']!=''){
        $answer = strtolower(mysqli_real_escape_string($conn, $_POST['security_answer']));
        if($answer == 'admin'){
            header('Location: reset3.php');
            exit();
        }else{
            $_SESSION['error'] = '<p style="color: #ee11bb; font-weight: bold; text-shadow: 0 0 10px #ee11bb;">❌ Security answer incorrect!</p>';
        }
    }
?>
<!DOCTYPE html>
<html>
    <head>
		<title>Password Reset Step 2 - Das Blog</title>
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
						<span>Security questions are so 2000s! <img src="images/skeleton-doot.webp" alt="doot" style="width: 50px; height: 50px;"> Who remembers their answers anyway? </span>
					</div>
					<div class="step-indicator">
						Password Reset - Step 2 of 4
					</div>
					
					<div class="container">
						<h2>Security Question</h2>
						<p>Please answer the security question to verify your identity.</p>
						
						<?php
						if($_SESSION['error']!=''){
							echo($_SESSION['error']);
							unset($_SESSION['error']);
						}
						?>
					
						<div class="security-question">
							<h3>Security Questions:</h3>
							<p><?php echo(($result['sq1']?$result['sq1']:""));?></p>
							<p><?php echo(($result['sq2']?$result['sq2']:""));?></p>
						</div>
					
						<form action="?" method="GET">
							<label for="sa1">Answer to Question 1:</label>
							<input name="sa1" type="text" placeholder="Enter your answer" required/>
							
							<label for="sa2">Answer to Question 2:</label>
							<input name="sa2" type="text" placeholder="Enter your answer" required/>
							
							<input type="hidden" name="username" value="<?php echo($_GET['username']);?>"/>
							<input type="submit" value="Continue to Step 3!"/>
						</form>
					</div>
				</div>
			</div>
		</div>
    </body>
</html>
