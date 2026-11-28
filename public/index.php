<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

// TODO: implement the form handling here.

$errors=[];
if($_SERVER['REQUEST_METHOD']=='POST'){
  $name=trim($_POST['name']??'');
  $Email=trim($_POST['email']??'');
  $msg=trim($_POST['message']??'');

if(!validate_required($name)||!(validate_length($name,2,60))){
$errors['name']="enter Valide name 2-60 charcters ";
}
  
  if(!validate_email($Email)){
  $errors['email']="Enter Valid Email";
  }
  if(!(validate_length($msg,10,1000))){
    $errors['message']="Enter valid message";
    }
    if(empty($errors)){
      header("location: success.php");
      exit();}
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <!-- TODO: render the form, inline errors, and repopulated values -->
  <form method="post" action="index.php">
        <label>Name <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"></label><span><?php echo htmlspecialchars($errors['name'] ?? ''); ?></span><br>
        <label>Email <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"></label><span><?php echo htmlspecialchars($errors['email'] ?? ''); ?></span><br>
        <label>Message <textarea name="message"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea></label><span><?php echo htmlspecialchars($errors['message'] ?? ''); ?></span><br>
    <button type="submit">Send</button>
  </form>
</body>
</html>
