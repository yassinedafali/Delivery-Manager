
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/connexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $reference = $_POST["reference"];
    $description = $_POST["description"];
    $amount = $_POST["amount"];
    $delivery_date = $_POST["delivery_date"];
    $status = $_POST["status"];
    $courier_id = $_POST["courier_id"];

    try {

        $sql = "INSERT INTO deliveries
                (order_reference, description, amount, delivery_date, status, courier_id)
                VALUES
                (:reference, :description, :amount, :delivery_date, :status, :courier_id)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":reference" => $reference,
            ":description" => $description,
            ":amount" => $amount,
            ":delivery_date" => $delivery_date,
            ":status" => $status,
            ":courier_id" => $courier_id
        ]);

        echo "Commande ajoutée avec succès !";

    } catch (PDOException $e) {

        echo "Erreur lors de l'ajout : " . $e->getMessage();

    }

} else {
    echo "Aucune donnée reçue.";
}
