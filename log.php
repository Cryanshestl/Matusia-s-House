<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log in</title>
  <link rel="stylesheet" href="log.css">
</head>
<body>
  <h1>Log into your account</h1>
  <form action="login.php" method="POST">
  <div class="row">
      <div>
        <label for="uname">Username</label>
        <input id="uname" name="uname" type="text" maxlength="20" required placeholder="russophob_pro" >
      </div>
      <div>
        <label for="password">Password</label>
        <input id="psw" autocomplete="current-password" name="psw" type="psw" maxlength="50" required placeholder="12345..." >
      </div>
    </div>
    <button id="logBt" type="submit">Login</button>
    </form>
    <?php
      include('api/lib.php');

      if(isset($_SESSION['error'])) { ?>
        <p><?php echo $_SESSION['error'] ?> </p>
        <?php unset($_SESSION['error']);
      }

      if (isset($_GET['action']) && $_GET['action'] === 'logout') {
          logOut();
          header("Location: main-front.php");
          exit;
      }
       ?>
</body>
</html>