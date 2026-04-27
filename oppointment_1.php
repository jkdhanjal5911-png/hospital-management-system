<?php
session_start();
include("connection.php");

$msg = "";

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $doctor = $_POST['doctor'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $message = $_POST['message'];

    if($name && $email && $doctor && $date && $time){

        $sql = "INSERT INTO appointments (name,email,doctor,app_date,app_time,message)
                VALUES ('$name','$email','$doctor','$date','$time','$message')";

        if($database->query($sql)){
            $msg = "✅ Appointment Booked Successfully!";
        } else {
            $msg = "❌ Error: " . $database->error;
        }

    } else {
        $msg = "❌ Please fill all required fields";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Appointment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f5f5f5;font-family:Poppins;}
.box{
    max-width:600px;
    margin:auto;
    margin-top:50px;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
.btn-main{background:#d32f2f;color:white;}
.btn-main:hover{background:black;}
</style>
</head>

<body>

<div class="box">

<h3 class="text-center mb-3">🩺 Book Appointment</h3>

<?php if($msg!=""){ ?>
<div class="alert alert-info"><?php echo $msg; ?></div>
<?php } ?>

<form method="POST">

<input type="text" name="name" class="form-control mb-2" placeholder="Your Name" required>

<input type="email" name="email" class="form-control mb-2" placeholder="Your Email" required>

<select name="doctor" class="form-control mb-2" required>
<option value="">Select Doctor</option>
<option>Dr. Sharma</option>
<option>Dr. Kaur</option>
<option>Dr. Singh</option>
</select>

<input type="date" name="date" class="form-control mb-2" required>

<input type="time" name="time" class="form-control mb-2" required>

<textarea name="message" class="form-control mb-2" placeholder="Message (optional)"></textarea>

<button type="submit" name="submit" class="btn btn-main w-100">
Book Appointment
</button>

</form>

</div>

</body>
</html>