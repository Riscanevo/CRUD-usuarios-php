                    <?php
                    include('connection.php');
                    $con = connection();
                    $sql = "SELECT * FROM users";
                    $query = mysqli_query($con, $sql);
                    ?>

                    <!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Usuarios CRUD</title>
                        
                        <script src="https://cdn.tailwindcss.com"></script>
                        
                        <link rel="stylesheet" href="CSS/style.css">
                    </head>
                    <body class="bg-gray-100 min-h-screen py-8">

                    
                        <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6 mb-8 fade-in custom-shadow">
                                <form action="insert_user.php" method="POST" class="space-y-4">
                                <h1 class="text-2xl font-bold text-gray-800 text-center mb-6">Crear Usuario</h1>

                                <input type="text" name="name" placeholder="Nombre" 
                                    class="form-input w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <input type="text" name="lastname" placeholder="Apellido" 
                                    class="form-input w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <input type="text" name="username" placeholder="Username" 
                                    class="form-input w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <input type="password" name="password" placeholder="Password" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <input type="email" name="email" placeholder="Email" 
                                    class="form-input w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">

                                <button type="submit" 
                                        class="btn-primary w-full py-2 px-4 rounded-md text-white font-semibold hover:opacity-90 transition duration-200">
                                    Crear Usuario
                                </button>
                            </form>
                        </div>

                        
                        <div class="max-w-6xl mx-auto bg-white rounded-lg shadow-md p-6 fade-in custom-shadow">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Usuarios Registrados</h2>
                            
                            <div class="overflow-x-auto">
                                <table class="min-w-full table-auto border border-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Apellido</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Password</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                            <th class="px-6 py-3"></th>
                                            <th class="px-6 py-3"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php while($row = mysqli_fetch_array($query)): ?>
                                        <tr class="hover:bg-gray-50">
                                    <th><?= $row['id'] ?></th>
                                    <th class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $row['name'] ?></th>
                                    <th class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $row['lastname'] ?></th>
                                    <th class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $row['username'] ?></th>
                                    <th class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $row['password'] ?></th>
                                    <th class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $row['email'] ?></th>
                                    <th class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><a href="update.php?id=<?= $row['id'] ?>" class="users-table--edit text-indigo-600 hover:text-indigo-900">Editar</a></th>
                                    <th class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><a href="delete_user.php?id=<?= $row['id'] ?>" class="users-table--delete text-red-600 hover:text-red-900" >Eliminar</a></th>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </body>
                    </html>