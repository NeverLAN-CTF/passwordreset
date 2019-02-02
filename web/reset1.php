<!DOCTYPE html>
<html>
    <head>
	<title>reset your pasword</title>
	<style>
	   body{
			text-align:center;
			background-color:#f0f4f4;
	    }
	    .loginBox{
	    	width: 30%;
		    margin: auto;
		    height: 10rem;
		    padding: 1rem;
		    background-color: white;
	    }
	    input{
	    	display: block;
		    width: 75%;
		    margin: .5rem auto 1rem;
	    }
	</style>
    </head>
    <body>
	<h3>First We need your Username</h3>
	<div class="loginBox">
		<form method="GET" action="reset2.php">
		    <label for="username">Username</label>
		    <input name="username" type="text"/>
		    <input type="submit"/>
		</form>	
	</div>
    </body>
</html>
