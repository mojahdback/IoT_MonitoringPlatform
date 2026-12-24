<?php 

require_once "conn.php" ;

$info = "SELECT l.nom as location , l.adresse as address , d.dev_id , d.nom as device , d.serial_numero as serial , d.etat as status FROM Locations l 
           INNER JOIN Devices d on d.loc_id = l.loc_id " ;

$result = mysqli_query($conn , $info);
$list = [];

$list = mysqli_fetch_all($result ,MYSQLI_ASSOC);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Document</title>
</head>
<body class="bg-gray-100">
        <div class="flex min-h-screen">
                <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white p-6 hidden md:block">
            <h1 class="text-2xl font-bold mb-10">EquipManager</h1>

            <nav class="space-y-3">
                <a href="#" class="block bg-blue-600 p-3 rounded-lg">
                 Des équipements 
                </a>
                <a href="index.php" class="block p-3 rounded-lg hover:bg-gray-700">
                    Dashboard
                </a>
                <a href="#" class="block p-3 rounded-lg hover:bg-gray-700">
                    Maintenance
                </a>
                <a href="#" class="block p-3 rounded-lg hover:bg-gray-700">
                    Users
                </a>
                <a href="#" class="block p-3 rounded-lg hover:bg-gray-700">
                    Settings
                </a>
            </nav>
        </aside>
                <!-- Main Content -->
        <main class="flex-1 p-8">

            <!-- Header -->
            <header class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">
                        Equipments
                    </h2>
                    <p class="text-gray-500 mt-1">
                        Equipment management overview
                    </p>
                </div>

                <div class="bg-white px-4 py-2 rounded-lg shadow-sm">
                    <span class="text-gray-700 font-medium">User</span>
                </div>
                
            </header>
            <a href="create.php"
   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
    + Add New Device
</a>                               <!-- Recent Equipments -->
            <section class="bg-white rounded-xl shadow-sm p-6 mt-8">

                <h3 class="text-xl font-bold text-gray-800 mb-5">
                    Recent Equipments
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b text-gray-500 text-sm">
                                <th class="py-3">Nom Equipment</th>
                                <th class="py-3">Serial Numero</th>
                                 <th class="py-3">Status</th>
                                 <th class="py-3">Nom de location</th>
                                <th class="py-3">address</th></th> 
                            </tr>
                        </thead>

                        <tbody class="text-gray-700">
                            <?php foreach($list as $row): ?>
                            <tr class="border-b">
                                <td class="py-4"><?= $row['device']?></td>
                                <td><?= $row['serial']?></td>
                                <td>
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    <?= $row['status']?>
                                    </span>
                                </td>
                                <td class="py-4"><?= $row['location']?></td>
                                <td><?= $row['address']?></td>
                               <td class="px-4 py-3 flex gap-2">

                              <a href="update.php?id=<?= $row['dev_id'] ?>"
                                   class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg">
                                   Update
                              </a>

                            <a href="delete.php?id=<?= $row['dev_id']?>"
                                 class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">
                                Delete
                            </a>

                            </td>
                            </tr>
                           <?php endforeach?>
                        </tbody>
                    </table>
                </div>

            </section>


        
        </main>
        </div>
   

</body>
</html>