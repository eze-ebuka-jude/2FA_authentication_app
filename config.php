<?php

$conn = mysqli_connect("localhost", "root", "", "complete");

if (!$conn) {
    echo "Connection Failed";
}