<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antecessor e Sucessor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .caixa {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h2 {
            color: #2c3e50;
            margin-top: 0;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            text-align: left;
        }
        label {
            font-weight: bold;
            color: #555;
        }
        input {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
        }
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background-color: #2980b9;
        }
        .resultado {
            margin-top: 25px;
            padding: 15px;
            background-color: #ebf5fb;
            border: 1px solid #bce8f1;
            border-radius: 6px;
            color: #31708f;
        }
        .destaque {
            font-size: 18px;
            font-weight: bold;
            color: #2980b9;
        }
    </style>
</head>
<body>

    <div class="caixa">
        <h2>Analisador de Números</h2>
        
        <form action="" method="POST">
            <label for="numero">Digite um número inteiro:</label>
            <input type="number" name="numero" id="numero" required 
                   value="<?php echo $_POST['numero'] ?? ''; ?>">
            
            <button type="submit">Analisar</button>
        </form>

        <?php
       if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            $numero = (int) $_POST["numero"];
            
            $antecessor = $numero - 1;
            $sucessor = $numero + 1;

            echo "<div class='resultado'>";
            echo "<p>O número escolhido foi: <span class='destaque'>$numero</span></p>";
            echo "<p>O seu antecessor é: <strong>$antecessor</strong></p>";
            echo "<p>O seu sucessor é: <strong>$sucessor</strong></p>";
            echo "</div>";
        }
        ?>
    </div>

</body>
</html>