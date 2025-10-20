<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = strtolower(md5($_POST['password'])); // match DB MD5 format

  $sql = "SELECT * FROM users WHERE userName = ? AND password = ?";
  $params = [$username, $password];
  $stmt = sqlsrv_query($conn, $sql, $params);

  if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
  }

  $user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

  if ($user) {
    $_SESSION['user'] = [
  'id' => $user['userId'],       // Use 'userId' here
  'fullName' => $user['fullName'],
  'userName' => $user['userName']
];


    if ($user['userName'] === 'admin') {
      header("Location: admin.php");
    } else {
      header("Location: index.php");
    }
    exit;
  } else {
    $error = "Invalid username or password.";
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Unique Login Form | Bootstrap Templates</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
  <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
  <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
  <link href="https://fonts.googleapis.com/css?family=Dancing+Script" rel="stylesheet">
  <link href="//maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #222;
      font-family: 'Dancing Script', cursive;
    }
    .form-login {
      background-color: #fff;
      padding: 20px;
      border-radius: 10px;
    }
    .text-white {
      color: white;
    }
    /*author:starttemplate*/
/*reference site : starttemplate.com*/
body {
  background-image:url('bg_image.jpg');
  background-position:center;
  background-size:cover;
  
  -webkit-font-smoothing: antialiased;
  font: normal 14px 'Comic Sans MS', 'Dancing Script', cursive !important;

}

.container {
    padding: 110px;
}
::placeholder { /* Chrome, Firefox, Opera, Safari 10.1+ */
    color: #ffffff!important;
    opacity: 1; /* Firefox */
    font-size:18px!important;
}
.form-login {
    background-color: rgba(0,0,0,0.55);
    padding-top: 10px;
    padding-bottom: 20px;
    padding-left: 20px;
    padding-right: 20px;
    border-radius: 15px;
    border-color:#d2d2d2;
    border-width: 5px;
    color:white;
    box-shadow:0 1px 0 #cfcfcf;
}
.form-control{
    background:transparent!important;
    color:white!important;
    font-size: 18px!important;
}
h1{
    color:white!important;
}
h4 { 
 border:0 solid #fff; 
 border-bottom-width:1px;
 padding-bottom:10px;
 text-align: center;
}

.form-control {
    border-radius: 10px;
}
.text-white{
    color: white!important;
}
.wrapper {
    text-align: center;
}
.footer p{
    font-size: 18px;
}
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center align-items-center">
    <div class="col-md-5 text-center">
      <h1 class='text-white mb-4'>Cheque Printing</h1>
      <form class="form-login" method="post">
        <h4>Secure Login</h4>
        <input type="text" name="username" class="form-control input-sm chat-input mt-3" placeholder="Username" required />
        <input type="password" name="password" class="form-control input-sm chat-input mt-3" placeholder="Password" required />
        <?php if (isset($error)): ?>
          <div class="alert alert-danger mt-3"><?= $error ?></div>
        <?php endif; ?>
        <div class="wrapper mt-4">
          <span class="group-btn">
<button type="submit" class="btn btn-md" style="background-color: #67d9ffff; color: black;">
  Login <i class="fa fa-sign-in"></i>
</button>
          </span>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
