<?php
include "../controller/loginController.php";
?>

<!DOCTYPE html>
<html>

<body>

<h2>Login Form</h2>
<p><span style="color:red;">* required field</span></p>

<form method="post" action="">

<table>

<tr>
<td>Email:</td>
<td>
<input type="email" name="email">
<label style="color:red;">*</label>

<?php
if(!empty($emailErr)) echo $emailErr;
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
?>
</td>
</tr>

<tr>
<td>
<input type="submit" value="Login">
</td>
</tr>

</table>

</form>

<?php
if(!empty($success)) echo "<p style='color:green;'>$success</p>";
if(!empty($error)) echo "<p style='color:red;'>$error</p>";
?>

</body>
</html>