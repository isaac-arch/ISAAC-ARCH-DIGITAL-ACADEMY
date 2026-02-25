<?php
include 'config.php';

$file = "certificates/".$_SESSION['student_name'].".pdf";

$content = "Certificate of Completion\n\nAwarded to ".$_SESSION['student_name']."\nFor completing training at Isaac Arch Digital Academy.";

file_put_contents($file, $content);

header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=certificate.pdf");
readfile($file);
?>