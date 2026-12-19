
<?php

require_once "connexion.php";

$sql = "SELECT id, name FROM couriers";

$stmt = $pdo->query($sql);

$couriers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delivery Service</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: 30px auto;
            background-color: white;
           padding: 25px;http://localhost:8002/
            border-radius: 10px;
            box-shadow: 0 3px 10px #00000015;
        }

        h2 {
            text-align: center;
            color: #1e293b;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 22px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>

<body>
<?php if (isset($_GET["success"])): ?>
    <p style="color: green;">
        Commande ajoutée avec succès !
    </p>
<?php endif; ?>
    <div class="container">

        <h2>Ajouter une livraison</h2>

        <form action="ajouter.php" method="POST">


        

            <label for="reference">Référence :</label>
            <input type="text" id="reference" name="reference"
                   placeholder="Ex: DAF031" required>

            <label for="description">Description :</label>
            <textarea id="description" name="description"
                      placeholder="Description de la commande" required></textarea>

            <label for="amount">Montant (DH) :</label>
            <input type="number" id="amount" name="amount"
                   min="0.01" step="0.01" required>

            <label for="delivery_date">Date de livraison :</label>
            <input type="date" id="delivery_date"
                   name="delivery_date" required>

            <label for="status">Statut :</label>
            <select id="status" name="status" required>
                <option value="">Choisir un statut</option>
                <option value="pending">Pending</option>
                <option value="delivered">Delivered</option>
            </select>

            <label for="courier_id">Livreur :</label>

            <select id="courier_id" name="courier_id" required>

                <option value="">Choisir un livreur</option>

                <?php foreach ($couriers as $courier): ?>

                    <option value="<?= $courier['id'] ?>">
                        <?= htmlspecialchars($courier['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">
                Ajouter la livraison
            </button>

        </form>

    </div>

</body>
</html>
