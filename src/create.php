<?php

require_once "conn.php";

$nameDevice = '';
$serialNumber = '';
$status = '';
$placeID = '';

$errors = [];
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get values
    $nameDevice = trim($_POST['nom'] ?? '');
    $serialNumber = trim($_POST['serial_numero'] ?? '');
    $status = trim($_POST['etat'] ?? '');
    $placeID = trim($_POST['loc_id'] ?? '');

    // Validate Device Name
    if ($nameDevice === '') {
        $errors['nom'] = "Name is required";
    } elseif (strlen($nameDevice) < 2) {
        $errors['nom'] = "Name must have at least 2 characters";
    }

    // Validate Serial Number
    if ($serialNumber === '') {
        $errors['serial_numero'] = "Serial number is required";
    } elseif (strlen($serialNumber) < 2) {
        $errors['serial_numero'] = "Serial number must have at least 2 characters";
    }


    // Insert into database
    if (empty($errors)) {

        $addDevice = "INSERT INTO Devices
        (nom, serial_numero, etat, loc_id)
        VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $addDevice);

        if ($stmt) {

            $locationID = (int)$placeID;

            mysqli_stmt_bind_param(
                $stmt,
                "sssi",
                $nameDevice,
                $serialNumber,
                $status,
                $locationID
            );

            if (mysqli_stmt_execute($stmt)) {
                $submitted = true;
                  header("Location: read.php");
                    exit;
            } else {
                $errors['database'] = "Error inserting device";
            }

            mysqli_stmt_close($stmt);

        } else {
            $errors['database'] = "Database query preparation failed";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Device</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

    <div class="min-h-screen flex items-center justify-center p-5">

        <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl overflow-hidden">

            <!-- Header -->
            <div class="bg-blue-600 px-6 py-6 text-white">

                <div class="flex items-center gap-3">

                    <div class="bg-white/20 p-3 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-7 h-7"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 3h6m-7 4h8m-9 4h10m-9 4h8m-9 4h10M5 3h14v18H5z"/>
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold">
                            Create New Device
                        </h1>
                        <p class="text-blue-100 text-sm mt-1">
                            Add a new device to your system
                        </p>
                    </div>

                </div>
            </div>

            <!-- Form -->
            <form action="" method="POST" class="p-6 space-y-5">

                <!-- Device Name -->
                <div>
                    <label for="name"
                        class="block text-sm font-semibold text-gray-700 mb-2">
                        Device Name
                    </label>

                    <input type="text"
                        id="name"
                        name="nom"
                        placeholder="Enter device name"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                </div>
                 <?php if (isset($errors['nom'])): ?>
                     <p class="text-red-500 text-sm mt-1">
                <?= htmlspecialchars($errors['nom']) ?>
                </p>
                <?php endif; ?>

                <!-- Serial Number -->
                <div>
                    <label for="serial"
                        class="block text-sm font-semibold text-gray-700 mb-2">
                        Serial Number
                    </label>

                    <input type="text"
                        id="serial"
                        name="serial_numero"
                        placeholder="Enter serial number"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                </div>
                <?php if (isset($errors['serial_numero'])): ?>
                     <p class="text-red-500 text-sm mt-1">
                <?= htmlspecialchars($errors['serial_numero']) ?>
                </p>
                <?php endif; ?>

                <!-- Status -->
                <div>
                    <label for="etat"
                        class="block text-sm font-semibold text-gray-700 mb-2">
                        Device Status
                    </label>

                    <select name="etat"
                        id="etat"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">

                        <option value="En ligne">En ligne</option>
                        <option value="Hors ligne">Hors ligne</option>
                        <option value="En maintenance">En maintenance</option>

                    </select>
                </div>

                <!-- Location ID -->
                <div>
                     <select name="loc_id" 
                         class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">     >

                        <?php
                             $locations = mysqli_query($conn, "SELECT loc_id, nom FROM Locations");

                     while ($location = mysqli_fetch_assoc($locations)) {
                    ?>
                    <option value="<?= $location['loc_id'] ?>">
                    <?= htmlspecialchars($location['nom']) ?>
                  </option>
                     <?php } ?>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex items-center gap-3 pt-3">

                    <a href="index.php"
                        class="w-1/2 text-center py-3 rounded-xl border border-gray-300 text-gray-600 font-semibold hover:bg-gray-100 transition">
                        Cancel
                    </a>

                    <button type="submit"
                        class="w-1/2 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-md shadow-blue-200 transition">
                        Create Device
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>
</html>
