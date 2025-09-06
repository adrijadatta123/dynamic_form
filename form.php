<?php
if (isset($_POST['generate'])) {
    $fieldType = $_POST['fieldType'];
    ?>
    <!DOCTYPE html>
    <html>
    <head>
      <title>Dynamic Form</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    </head>
    <body class="container mt-4">
      <h2 class="text-center">Fill the Form</h2>
      <form method="POST" action="validate.php" class="p-3 border rounded mt-3">
          <?php
          switch ($fieldType) {
              case "text":
                  echo "<label>Name:</label>
                        <input type='text' name='name' class='form-control mb-3' required>";
                  break;
              case "email":
                  echo "<label>Email:</label>
                        <input type='email' name='email' class='form-control mb-3' required>";
                  break;
              case "password":
                  echo "<label>Password:</label>
                        <input type='password' name='password' class='form-control mb-3' required>";
                  break;
              case "dropdown":
                  echo "<label>Select Department:</label>
                        <select name='dept' class='form-select mb-3' required>
                            <option value='IT'>IT</option>
                            <option value='HR'>HR</option>
                            <option value='Sales'>Sales</option>
                        </select>";
                  break;
              case "checkbox":
                  echo "<label>Hobbies:</label><br>
                        <input type='checkbox' name='hobby[]' value='Reading'> Reading<br>
                        <input type='checkbox' name='hobby[]' value='Sports'> Sports<br>
                        <input type='checkbox' name='hobby[]' value='Music'> Music<br>";
                  break;
              default:
                  echo "<p style='color:red;'>Invalid field type selected!</p>";
          }
          ?>
          <button type="submit" name="submit" class="btn btn-success mt-3">Submit</button>
      </form>
    </body>
    </html>
    <?php
} else {
    // Redirect if accessed directly
    header("Location: index.php");
    exit();
}
?>
