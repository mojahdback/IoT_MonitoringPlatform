<?php 

require_once "conn.php";

// $sql = "INSERT INTO Devices (nom, serial_numero, etat, loc_id)
//         VALUES ('Device 20', 'SN081', 'En maintenance', 1)";

// mysqli_query($conn,$sql) ;

$totalDvs = "SELECT COUNT(*) AS total FROM Devices";
$on = "SELECT COUNT(*) AS total FROM Devices where etat =  'En ligne' ";
$off = "SELECT COUNT(*) AS total FROM Devices where etat =  'Hors ligne' ";
$up =  "SELECT COUNT(*) AS total FROM Devices where etat =  'En maintenance'";
$last = "SELECT d.nom as device , d.etat as status, l.nom as location FROM Locations l 
         INNER JOIN Devices d ON l.loc_id = d.loc_id
         ORDER BY d.dev_id DESC LIMIT 3 "  ;

$test = mysqli_query($conn,$last) ;
$lastDevices = [] ;

while( $row = mysqli_fetch_all($test , MYSQLI_ASSOC) ){
    $lastDevices = $row ;
}

$all = mysqli_query($conn, $totalDvs);
$onLigne = mysqli_query($conn ,$on);
$ofLigne = mysqli_query($conn ,$off);
$upGoing = mysqli_query($conn ,$up);


$totalDevices = (int) mysqli_fetch_assoc($all)['total'];
$totalOnLigne = (int) mysqli_fetch_assoc($onLigne)['total'];
$totalOfLigne = (int) mysqli_fetch_assoc($ofLigne)['total'];
$totalUpGoing = (int) mysqli_fetch_assoc($upGoing)['total'];


$perOnline = $totalDevices > 0 ? ($totalOnLigne * 100 / $totalDevices) : 0;
$perOffline = $totalDevices > 0 ? ($totalOfLigne * 100 / $totalDevices) : 0;
$perMaintenance = $totalDevices > 0 ? ($totalUpGoing * 100 / $totalDevices) : 0;



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipment Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white p-6 hidden md:block">
            <h1 class="text-2xl font-bold mb-10">EquipManager</h1>

            <nav class="space-y-3">
                <a href="#" class="block bg-blue-600 p-3 rounded-lg">
                    Dashboard
                </a>
                <a href="read.php" class="block p-3 rounded-lg hover:bg-gray-700">
                    Equipments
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
                        Dashboard
                    </h2>
                    <p class="text-gray-500 mt-1">
                        Equipment management overview
                    </p>
                </div>

                <div class="bg-white px-4 py-2 rounded-lg shadow-sm">
                    <span class="text-gray-700 font-medium">Admin</span>
                </div>
            </header>

            <!-- Statistics Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- Total -->
                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-gray-500">Total Equipments</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-3">
                        <?php echo $totalDevices;
                         ?>
                    </h3>
                    <p class="text-sm text-gray-400 mt-2">
                        All registered equipments
                    </p>
                </div>

                <!-- Online -->
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
                    <p class="text-gray-500">En ligne</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-3">
                        <?php echo $totalOnLigne ; 
                        ?>
                    </h3>
                    <p class="text-sm text-gray-400 mt-2">
                        Working equipments
                    </p>
                </div>

                <!-- Offline -->
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-red-500">
                    <p class="text-gray-500">Hors ligne</p>
                    <h3 class="text-3xl font-bold text-red-600 mt-3">
                        <?= $totalOfLigne ?>
                    </h3>
                    <p class="text-sm text-gray-400 mt-2">
                        Currently offline
                    </p>
                </div>

                <!-- Maintenance -->
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500">
                    <p class="text-gray-500">En maintenance</p>
                    <h3 class="text-3xl font-bold text-yellow-600 mt-3">
                        <?= $totalUpGoing?>
                    </h3>
                    <p class="text-sm text-gray-400 mt-2">
                        Under maintenance
                    </p>
                </div>

            </section>

            <!-- Equipment Overview -->
            <section class="bg-white rounded-xl shadow-sm p-6 mt-8">

                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    Equipment Overview
                </h3>

                <div class="space-y-6">

                    <!-- Online -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">En ligne</span>
                            
                             <span class="font-semibold text-green-600"><?= $totalOnLigne?></span>
                         
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-green-500 h-3 rounded-full"
                                 style="width: <?= $perOnline ?>%"></div>
                        </div>
                    </div>

                    <!-- Offline -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Hors ligne</span>
                            <span class="font-semibold text-red-600"><?= $totalOfLigne ?></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-red-500 h-3 rounded-full"
                                 style="width: <?= $perOffline ?>% "></div>
                        </div>
                    </div>

                    <!-- Maintenance -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">En maintenance</span>
                            <span class="font-semibold text-yellow-600"><?= $totalUpGoing?></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-yellow-500 h-3 rounded-full"
                                 style="width:  <?= $perMaintenance ?>%"></div>
                        </div>
                    </div>

                </div>
            </section>

                <!-- Recent Equipments -->
            <section class="bg-white rounded-xl shadow-sm p-6 mt-8">

                <h3 class="text-xl font-bold text-gray-800 mb-5">
                    Recent Equipments
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b text-gray-500 text-sm">
                                <th class="py-3">Nom Equipment</th>
                                <th class="py-3">Status</th>
                                <th class="py-3">Location</th>
                            </tr>
                        </thead>

                        <tbody class="text-gray-700">
                            <?php foreach($lastDevices as $key ):?>
                            <tr class="border-b">
                                <td class="py-4"><?= $key['device']?></td>
                                <td><?= $key['status']?></td>
                                <td>
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                       <?= $key['location']?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach ; ?>
                        </tbody>
                    </table>
                </div>

            </section>


        </main>
    </div>

</body>
</html>
