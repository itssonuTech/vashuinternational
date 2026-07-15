<?php
// Proxy script to fetch blog data from the live API to avoid CORS issues on localhost.
$url = 'https://goldenleafresorts.com/include/ajax/blogNew.php';

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $_POST);

$response = curl_exec($ch);
curl_close($ch);

header('Content-Type: application/json');
echo $response;
