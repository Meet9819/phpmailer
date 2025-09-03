<?php
$name = $_POST['name'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];
$email = $_POST['email'];
$message = $_POST['message'];
$callback = $_POST['callback'];

if(isset($_POST["SubmitBtn"])){


$to = "info@disrepairhelp.co.uk, asifshah0504@gmail.com";
$subject = "Secure Claim";
$from=$_POST["email"];

$email_body = "Customer name: $name.\n".
				"Customer Phone: $phone.\n".
				"Customer Subject: $subject.\n".
				"Customer Email: $email.\n".
				"Customer Message: $message.\n".
				"Customer Callback Time: $callback.\n";

$headers = "From: $from";

mail($to,$subject,$email_body);
echo "Email successfully sent.";
}
?>


<script>
 {
  location.replace("https://disrepairhelp.co.uk/")
}
</script>