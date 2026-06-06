<?php

$conn = mysqli_connect("localhost","root","","medical");

session_start();

$patient_id = $_SESSION['user_id'];

$doctor_id = $_POST['doctor_id'];
$date = $_POST['date_rdv'];
$heure = $_POST['heure_rdv'];
$description = $_POST['description'];

$sql = "INSERT INTO rendezvous
(patient_id, doctor_id, date_rdv, heure_rdv, description)

VALUES

('$patient_id','$doctor_id','$date','$heure','$description')";

if(mysqli_query($conn,$sql)){

    echo "Rendez-vous envoyé";

}else{

    echo "Erreur";
}

?>