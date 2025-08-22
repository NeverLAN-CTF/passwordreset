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

    if(array_key_exists('loggout', $_GET)){
        // Store visitor count before clearing session
        $visitor_count = $_SESSION['visitor_count'] ?? 42;
        session_unset();
        // Restore visitor count after logout
        $_SESSION['visitor_count'] = $visitor_count;
    }

    $_SESSION['error']='';

    if(array_key_exists('username', $_POST) && array_key_exists('password', $_POST) &&
       $_POST['username']!='' && $_POST['password']!=''){
        $name = strtolower(mysqli_real_escape_string($conn, $_POST['username']));
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $query = "SELECT * FROM `users` WHERE `name`='".$name."' AND `password`='".$password."' LIMIT 1;";
        if($data = mysqli_query($conn, $query)){
            if($result = mysqli_fetch_assoc($data)){
                $_SESSION['id'] = mysqli_real_escape_string($conn, $result['id']);
                $_SESSION['name'] = mysqli_real_escape_string($conn, $result['name']);
                $_SESSION['permissions'] = mysqli_real_escape_string($conn, $result['permissions']);
            }else{
                $_SESSION['error'] = '<p style="color: #ee11bb; font-weight: bold; text-shadow: 0 0 10px #ee11bb;">❌ Username/password incorrect!</p>';
                $_SESSION['error'] .= '<a href="reset1.php" class="reset-link">🔑 Forgot Your password?</a>';
            }
        }else{
            $_SESSION['error'] = "<p style='color: #ee11bb; font-weight: bold; text-shadow: 0 0 10px #ee11bb;'>❌ Couldn't connect to database...</p>";
        }
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Login - Das Blog</title>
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
                        <span>🎉 Welcome to my awesome blog! 🎉 Under Construction 🚧 Login works great though! </span>
                    </div>
                    <div class="container">
                    <?php
                    if(array_key_exists('id', $_SESSION) && $_SESSION['id']!=''){
                        echo('<div class="success-message">');
                        echo('<h3>🎉 Hi '.$_SESSION['name'].', you are now logged in! 🎉</h3>');
                        echo('<p>Welcome to the admin area!</p>');
                        echo('</div>');
                        echo('<a href="?loggout" class="reset-link">Logout</a>');
                        echo('<a href="index.php" class="reset-link">Go Home</a>');
                    }else{
                        echo($_SESSION['error']);
                        unset($_SESSION['error']);
                        echo('
                                <h2>Please Login</h2>
                                <form action="?" method="POST">
                                    <label for="username">👤 Username:</label>
                                    <input name="username" type="text" placeholder="Enter your username" required/>

                                    <label for="password">🔒 Password:</label>
                                    <input name="password" type="password" placeholder="Enter your password" required/>
                                    
                                    <input type="submit" value="Login!"/>
                                </form>
                            ');
                    }
                    ?>
		            </div>
		        </div>
	        </div>
	    </div>
    </body>
</html>
