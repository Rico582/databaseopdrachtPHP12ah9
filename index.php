<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title><link rel="stylesheet" href="style.css">

</head>
<body>
 <style>
table, td {
border: 1px solid black; /*zet de naampies erin*/
border-collapse: collapse; /*verwijdert dubbele randen*/
}
td {
padding: 8px;
text-align: left; /*tekst uitlijning in cellen */
}
 </style>
</body>
</html>




<?php
//auteur Rico Terlouw
//Klas SOD1A
//opdracht 12a h9:


//proberen om een verbinding te maken met de database en haal gegevens op!
try {


$db = new PDO("mysql:host=localhost;dbname=cijfersrgo1a", "root", "");


//bereidt de SQL-query voor om de leerlingnamen en cijfers op te halen

$query = $db->prepare("SELECT * FROM cijfers");

//voert de voorbereide query uit

$query->execute();


//haalt alle resulaten op als een associatieve array
$result = $query->fetchAll(PDO::FETCH_ASSOC);

//Een associatieve array is een array waarbij je zelfgekozen namen (keys) gebruikt in plaats van nummers
//Dat maakt je data veel duidelijker en makkelijker te gebruiken.

//begint met het bouwen van de HTML-tabel:
echo "<table>";
//voegt een rij toe met kopjes voor de kolommen
echo "<tr><th>leerling</th><th>cijfer</th></tr>";

//loopt door elk resultaat en voegt een rij toe aan de tabel voor elke leerling deze onderstaande code!
foreach ($result as $data) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($data['leerling']) . "</td>";
    echo "<td>" . htmlspecialchars($data['cijfer']) . "</td>";
    echo "</tr>";


}
echo "</table>"; //sluit de tabe; af


} catch (PDOException $e) {};






















