<?php
include "../controller/registrationController.php";
?>

<!DOCTYPE html>
<html>

<body>

<h2>Registration Form</h2>
<p><span style="color:red;">* required field</span></p>

<form method="post" action="">

<table>

<tr>
<td>Name:</td>
<td>
<input type="text" name="name">
<label style="color:red;">*</label>

<?php
if(!empty($nameErr)) echo $nameErr;
else echo $name;
?>
</td>
</tr>

<tr>
<td>Email:</td>
<td>
<input type="email" name="email">
<label style="color:red;">*</label>

<?php
if(!empty($emailErr)) echo $emailErr;
else echo $email;
?>
</td>
</tr>

<tr>
<td>Password:</td>
<td>
<input type="password" name="password">
<label style="color:red;">*</label>

<?php
if(!empty($passwordErr)) echo $passwordErr;
else echo $password;
?>
</td>
</tr>

<tr>
<td>Gender:</td>
<td>

<input type="radio" name="gender" value="Female"> Female
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Other"> Other

<label style="color:red;">*</label>

<?php
if(!empty($genderErr)) echo $genderErr;
else echo $gender;
?>

</td>
</tr>

<tr>
<td>
<input type="submit" value="Register">
</td>
</tr>

<tr>
<td colspan="2" style="text-align:center; padding-top:10px;">Already Registered?<a href="../view/login.php">Login</a>
</td>
</tr>

</table>

</form>

</body>
</html>