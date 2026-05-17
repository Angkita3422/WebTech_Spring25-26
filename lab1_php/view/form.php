<?php
include "../controller/formController.php";
?>

<!DOCTYPE html>
<html>

<body>

    <p><span style="color:red;">* required field</span></p>

    <form method="post" action="">

        <table>

            <tr>
                <td>
                    <label for="name">Name:</label>
                </td>

                <td>
                    <input type="text" id="name" name="name">
                    <label style="color:red;">*</label>
                    <?php echo $name; ?>
                </td>
            </tr>

            <tr>
                <td>
                    <label for="email">E-mail:</label>
                </td>

                <td>
                    <input type="email" id="email" name="email">
                    <label style="color:red;">*</label>
                    <?php echo $email; ?>
                </td>
            </tr>

            <tr>
                <td>
                    <label for="website">Website:</label>
                </td>

                <td>
                    <input type="text" id="website" name="website">
                    <?php echo $website; ?>
                </td>
            </tr>

            <tr>
                <td>
                    <label for="comment">Comment:</label>
                </td>

                <td>
                    <textarea id="comment" name="comment" rows="10" cols="60"></textarea>
                    <?php echo $comment; ?>
                </td>
            </tr>

            <tr>
                <td>
                    <label>Gender:</label>
                </td>

                <td>
                    <input type="radio" id="female" name="gender" value="Female">
                    <label for="female">Female</label>

                    <input type="radio" id="male" name="gender" value="Male">
                    <label for="male">Male</label>

                    <input type="radio" id="other" name="gender" value="Other">
                    <label for="other">Other</label>
                    <label style="color:red;">*</label>
                    <?php echo $gender; ?>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="submit" id="submit" name="submit" value="Submit">
                </td>
            </tr>

        </table>

    </form>

</body>

</html>