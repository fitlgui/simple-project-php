<?php

    require_once dirname(__DIR__) . '/Database/Connection.php';

    use Database\Connection;

    $titulo = 'Simple Project - Registro';

    $message = '';

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if(!empty(trim($username)) && !empty(trim($password))) {
            $sql = 'INSERT INTO users(username, password) VALUES (:username,:password)';
            $db = Connection::getConnection();
            $stmt = $db->prepare($sql);
            $resultado = $stmt->execute([':username' => $username,':password' => $password]);

            if(empty(trim($resultado))) {
                $message = 'Deu ruim para registro';
            } else {
                $message = 'Deu bom no registro';
            }
        }
    }
    
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo '<title>'. $titulo . '</title>';?>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4" defer></script>
</head>
<body class="w-full h-[100vh] overflow-hidden flex items-center justify-center">
    <form class="bg-green-300 rounded-lg shadow-lg p-8 w-1/3 min-h-1/3 space-y-2" action="/registrar" method='POST'>
        <h1 class="text-center text-2xl font-bold font-sans">Registro</h1>
        <div class="flex flex-col space-y-2">
            <label for="username">Usuário: </label>
            <input class="bg-gray-200 rounded-md p-2 text-black border-white animation-none" placeholder="Digite seu usuário: " type="text" name="username">
        </div>

        <div class="flex flex-col space-y-2">
            <label for="password">Senha: </label>
            <input class="bg-gray-200 rounded-md p-2 text-black border-white animation-none" placeholder="Digite sua senha: " type="text" name="password">
        </div>

        <button class="w-full bg-cyan-400 my-3 p-2 rounded-lg font-semibold" type="submit">Login</button>

        <?php if(trim($message) > 0) { echo "<p class='p-5 rounded-lg bg-gray-200 text-black'>" . $message . "</p>";} ?>
    </form>
</body>
</html>