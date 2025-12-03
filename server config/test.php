<?php
$link = mysqli_connect(‘localhost’, ‘autuser’, ‘[m0vgaoieldoqU7S’);
if (!$link) {
die(‘Could not connect: ‘ . mysqli_error());
}
echo ‘Connected successfully’;
mysqli_close($link);
?>