<!DOCTYPE html>
<html>
<head>
  <title>Dynamic Form Generator</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="container mt-4">
  <h2 class="text-center">Dynamic Form Generator</h2>
  <form method="POST" action="form.php" class="p-3 border rounded shadow">
      <label>Select Field Type:</label>
      <select name="fieldType" class="form-select mb-3" required>
          <option value="text">Text</option>
          <option value="email">Email</option>
          <option value="password">Password</option>
          <option value="dropdown">Dropdown</option>
          <option value="checkbox">Checkbox</option>
      </select>
      <button type="submit" name="generate" class="btn btn-primary">Generate Form</button>
  </form>
</body>
</html>
