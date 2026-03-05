<?php
$name = "MUNYESHYA";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($name); ?> PHP</title>
</head>
<body>

  <h1><?php echo htmlspecialchars($name); ?> PHP</h1>

  <pre>
    M   M
    MM MM
    M M M
    M   M
    M   M
  </pre>

  <p>
    The SHA256 hash of "<?php echo htmlspecialchars($name); ?>" is
    <?php print hash('sha256', $name); ?>
  </p>

  <hr>

  <p>
    Check the error setting here:
    <a href="check.php">check.php</a>
  </p>

  <p>
    Cause a fatal error here:
    <a href="fail.php">fail.php</a>
  </p>

</body>
</html>