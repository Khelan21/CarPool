<!--<?php
/*include("connect.php");

if(isset($_POST["submit"])){
  $fname =$_POST["fname"];
  $lname =$_POST["lname"];
  $gender =$_POST["gender"];
  $email =$_POST["email"];
  $password =$_POST["password"];
  $address =$_POST["address"];

  //$ins ="INSERT INTO `contact`(fname,lname,gender,email,password,address)VALUES('$fname','$lname','$gender','$email','$password','$address')";
  $rd="SELECT * from `contact` where lname='patel'";
  //$co =mysqli_query($con,$ins);
  $co2 =mysqli_query($con,$rd);
  if($co2){
    echo "SELECT * from `contact` where lname='patel'";
    die;
  }
  //if($co){
  //   echo "<script>alert('data submitted successfully')</script>";
  //   header("location: index.php");
  // }
  //else{
  //   echo "<script>alert('can't inserted data')</script>";
  // }

// for selecting the data from database
$select = "SELECT * FROM `contact` where lname = 'patel'";
$result = mysqli_query($con,$select);
while($row = mysqli_fetch_assoc($result)){
  print_r($row['id'].$row['fname']."<br>");
  }

die;

}
*/?> -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="style.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js">
    </script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js">
    </script>
    <script
    src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    ></script>
    <!-- for popper cdn -->
    <script
    src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <!-- for bootstrap js cdn -->
    <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    <style>
        .h1data{
            
            text-align: center;
            padding: 10px;
        }
        .brdr{
            border:solid black 2px;
            padding: 10px;
        }
    </style>
</head>
<body>

<div class="container brdr">
    <h1 class="h1data"> Enter your data</h1>
    <form method="post" action="Index.php">
        <div class="form-row">
            <div class="form-group col-md-6">
              <label for="inputFName4">First Name</label>
              <input type="text" class="form-control" id="inputFName4" name="fname">
            </div>
            <div class="form-group col-md-6">
              <label for="inputLName4">Last Name</label>
              <input type="text" class="form-control" id="inputLName4" name="lname">
            </div>
        </div>
        <fieldset class="form-group row">
            <legend class="col-form-label col-sm-2 float-sm-left pt-0">Gender</legend>
            <div class="col-sm-10">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="gridRadios1" value="male" checked>
                <label class="form-check-label" for="gridRadios1">
                  Male
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="gridRadios2" value="female">
                <label class="form-check-label" for="gridRadios2">
                  Female
                </label>
              </div>
              <div class="form-check disabled">
                <input class="form-check-input" type="radio" name="gender" id="gridRadios3" value="others">
                <label class="form-check-label" for="gridRadios3">
                 Other
                </label>
              </div>
            </div>
          </fieldset>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="inputEmail4">Email</label>
            <input type="email" class="form-control" id="inputEmail4" name="email">
          </div>
          <div class="form-group col-md-6">
            <label for="inputPassword4">Aadhar No.</label>
            <input type="password" class="form-control" id="inputPassword4" name="password">
          </div>
        </div>
        <div class="form-row">
        <div class="form-group col-md-6">
          <label for="inputAddress">Pickup Address</label>
          <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St" name="paddress">
        </div>
        <div class="form-group col-md-4">
            <label for="inputzip">Pincode</label>
            <input type="text" class="form-control" id="inputzip" placeholder="" name="pzipcode">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="inputAddress">Destination Address</label>
            <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St" name="daddress">
          </div>
          <div class="form-group col-md-4">
              <label for="inputzip">Pincode</label>
              <input type="text" class="form-control" id="inputzip" placeholder="" name="dzipcode">
            </div>
          </div>
          <fieldset class="form-group row">
            <legend class="col-form-label col-sm-2 float-sm-left pt-0">Type of vehicle you own</legend>
            <div class="col-sm-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="veh" id="gridRadios4" value="male" checked>
                <label class="form-check-label" for="gridRadios4">
                  2 wheeler
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="veh" id="gridRadios5" value="female">
                <label class="form-check-label" for="gridRadios5">
                  4 wheeler
                </label>
              </div>
              <div class="form-check disabled">
                <input class="form-check-input" type="radio" name="veh" id="gridRadios6" value="others">
                <label class="form-check-label" for="gridRadios6">
                 No vehicle
                </label>
              </div>
            </div>
            <div class="col-sm-6">
              <label for="">Licence No.</label>
              <input type="text" placeholder="If you have" name="lnum">
            </div>
          </fieldset>
        <button type="submit" onclick="fun()" class="btn btn-primary" name="submit">Submit</button>
      </form>
</div>
<script>
    function fun(){
        alert("Your data has been submitted");
    }
</script>
<div class="container-xxl-fluid bg-primary my-3">
    <div class="row">
        <div class="col-md-12">
            <h4 class="text-center text-white p-3">All Rights reserved © 2023</h4>
        </div>
    </div>
</div>
</body>
</html>