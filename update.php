    <?php
        include('connection.php');
        $con = connection();

        $id = $_GET['id'];
        $sql = "SELECT * FROM users WHERE id = '$id'";
        $query = mysqli_query($con, $sql);
        $row = mysqli_fetch_array($query);
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Editar usuarios</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 min-h-screen py-8">
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
            <form action="edit_user.php" method="POST" class="space-y-4">  
                <h1 class="text-2xl font-bold text-gray-800 text-center mb-6">Editar usuario</h1>
                
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                
                <div>
                    <input type="text" 
                        name="name" 
                        placeholder="Nombre" 
                        value="<?= $row['name'] ?>" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <input type="text" 
                        name="lastname" 
                        placeholder="Apellido" 
                        value="<?= $row['lastname'] ?>" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <input type="text" 
                        name="username" 
                        placeholder="Username" 
                        value="<?= $row['username'] ?>" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <input type="password" 
                        name="password" 
                        placeholder="Password" 
                        value="<?= $row['password'] ?>" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <input type="email" 
                        name="email" 
                        placeholder="Email" 
                        value="<?= $row['email'] ?>" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div class="pt-4">
                    <input type="submit" 
                        value="Actualizar información" 
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer font-medium transition-colors duration-200">
                </div>
            </form>
        </div>
    </body>
    </html>
