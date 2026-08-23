<?php session_start();
include('includes/dbconnection.php');

if(isset($_POST['submit']))
  {
    $uname=$_POST['id'];
    $emailid=$_POST['emailid'];
    $Password=$_POST['password'];
    $query=mysqli_query($con,"select ID,loginid from tbl_login where  loginid='$uname' && AdminEmail='$emailid' ");
    $ret=mysqli_fetch_array($query);
    if($ret>0){
$ret=mysqli_query($con,"update tbl_login set password='$Password' where loginid='$uname' && AdminEmail='$emailid' ");
echo '<script>alert("Your password successully changed.")</script>';
echo "<script>window.location.href='login.php'</script>";
    }
    else{
 echo '<script>alert("invalid details")</script>';
    }
  }
  ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Student Record Management System | Password Recovery</title>

    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        html, body {
            width: 100%;
            min-height: 100%;
            margin: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            background:
                radial-gradient(circle at 92% 8%, rgba(53, 137, 201, .72) 0, rgba(53, 137, 201, 0) 30%),
                radial-gradient(circle at 8% 92%, rgba(177, 38, 98, .72) 0, rgba(177, 38, 98, 0) 29%),
                linear-gradient(135deg, #10132e 0%, #20205b 48%, #4b1590 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 18px;
            overflow-x: hidden;
        }

        .recovery-wrapper {
            width: 100%;
            max-width: 475px;
        }

        .recovery-card {
            background: rgba(255,255,255,.98);
            border-radius: 26px;
            padding: 48px 46px 45px;
            box-shadow: 0 24px 60px rgba(0,0,0,.28);
        }

        .brand-icon {
            width: 74px;
            height: 74px;
            margin: 0 auto 18px;
            border-radius: 20px;
            background: linear-gradient(145deg, #5543e9, #7b35ea);
            box-shadow: 0 12px 28px rgba(89, 65, 235, .28);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 29px;
        }

        .brand-icon.logo-brand {
            width: 150px; height: 150px; margin: 0 auto 16px;
            border-radius: 18px; background: #fff; box-shadow: none; overflow: hidden;
        }
        .brand-icon.logo-brand img {
            display: block; width: 100%; height: 100%; object-fit: contain;
        }

        .title {
            margin: 0;
            color: #101827;
            text-align: center;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .subtitle {
            margin: 7px 0 28px;
            color: #71809a;
            text-align: center;
            font-size: 15px;
            font-weight: 400;
        }

        .field-label {
            display: block;
            margin: 0 0 8px;
            color: #17233a;
            font-size: 14px;
            font-weight: 600;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: stretch;
            height: 56px;
            margin-bottom: 19px;
        }

        .input-icon {
            width: 49px;
            flex: 0 0 49px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f4f9;
            color: #5143e8;
            border: 1px solid #dce3ef;
            border-right: 0;
            border-radius: 13px 0 0 13px;
            font-size: 16px;
        }

        .input-wrap input {
            width: 100%;
            height: 56px;
            border: 1px solid #dce3ef;
            border-left: 0;
            border-radius: 0 13px 13px 0;
            outline: none;
            padding: 0 16px;
            color: #202a3b;
            background: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            box-shadow: none;
        }

        .input-wrap:focus-within .input-icon,
        .input-wrap:focus-within input {
            border-color: #5b4df0;
        }

        .input-wrap:focus-within input {
            box-shadow: 0 0 0 2px rgba(91,77,240,.10);
        }

        .input-wrap input::placeholder {
            color: #9aa5b7;
        }

        .password-row {
            position: relative;
        }

        .show-password {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: -6px 0 20px 2px;
            color: #52617a;
            font-size: 13px;
            cursor: pointer;
            user-select: none;
        }

        .show-password input {
            width: 15px;
            height: 15px;
            margin: 0;
            accent-color: #5b43ea;
        }

        .bottom-row {
            text-align: center;
            margin: 0 0 23px;
        }

        .bottom-row a {
            color: #5141e8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .bottom-row a:hover {
            text-decoration: underline;
        }

        .change-btn {
            width: 100%;
            height: 55px;
            border: 0;
            border-radius: 13px;
            background: linear-gradient(90deg, #5746e8, #7d32e8);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 700;
            box-shadow: 0 12px 24px rgba(92, 60, 228, .28);
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .change-btn:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 15px 28px rgba(92, 60, 228, .34);
        }

        @media (max-width: 520px) {
            body { padding: 22px 14px; }
            .recovery-card { padding: 38px 25px 34px; border-radius: 22px; }
            .title { font-size: 25px; }
            .subtitle { font-size: 13px; }
        }
    </style>
</head>

<body>
    <div class="recovery-wrapper">
        <div class="recovery-card">

            <div class="brand-icon logo-brand">
                <img src="assets/student-management-logo.png" alt="Student Management System Logo">
            </div>

            <h1 class="title">Password Recovery</h1>
            <p class="subtitle">Enter your details to reset your password</p>

            <form method="post" autocomplete="off">
                <label class="field-label" for="id">Login ID</label>
                <div class="input-wrap">
                    <span class="input-icon"><i class="fa fa-user"></i></span>
                    <input id="id" name="id" type="text"
                           placeholder="Enter login id"
                           required autofocus>
                </div>

                <label class="field-label" for="emailid">Admin Email ID</label>
                <div class="input-wrap">
                    <span class="input-icon"><i class="fa fa-envelope"></i></span>
                    <input id="emailid" name="emailid" type="email"
                           placeholder="Enter admin email id"
                           required>
                </div>

                <label class="field-label" for="password">New Password</label>
                <div class="input-wrap password-row">
                    <span class="input-icon"><i class="fa fa-lock"></i></span>
                    <input id="password" name="password" type="password"
                           placeholder="Enter new password"
                           class="pwd-toggle"
                           required>
                </div>

                <label class="show-password" for="showpw">
                    <input type="checkbox" id="showpw" onclick="togglePasswords()">
                    <span>Show Password</span>
                </label>

                <div class="bottom-row">
                    <a href="login.php">Back to Login</a>
                </div>

                <input type="submit" value="Change Password" name="submit"
                       class="change-btn">
            </form>
        </div>
    </div>

    <script>
        function togglePasswords() {
            var inputs = document.querySelectorAll('.pwd-toggle');
            inputs.forEach(function(input) {
                input.type = input.type === 'password' ? 'text' : 'password';
            });
        }
    </script>
</body>
</html>