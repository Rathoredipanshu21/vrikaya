<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: Login.php"); exit(); }
include '../config/db.php';

// Handle Delete
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    
    // Optional: Clean up physical files before deleting from DB
    $img_res = $conn->query("SELECT image_path FROM service_images WHERE service_id = $id");
    while($img_row = $img_res->fetch_assoc()) {
        $file_path = "../uploads/services/" . $img_row['image_path'];
        if(file_exists($file_path)) unlink($file_path);
    }
    
    $conn->query("DELETE FROM services WHERE id = $id");
    header("Location: add_services.php");
}

// Handle Add/Edit
if (isset($_POST['save_service'])) {
    $name = $_POST['service_name'];
    $s_desc = $_POST['short_desc'];
    $l_desc = $_POST['long_desc'];
    $spec = $_POST['speciality'];
    $id = $_POST['service_id'];

    if ($id) {
        $conn->query("UPDATE services SET service_name='$name', short_desc='$s_desc', long_desc='$l_desc', speciality='$spec' WHERE id=$id");
    } else {
        $conn->query("INSERT INTO services (service_name, short_desc, long_desc, speciality) VALUES ('$name', '$s_desc', '$l_desc', '$spec')");
        $id = $conn->insert_id;
    }

    // --- UPDATED IMAGE HANDLING LOGIC ---
    if (!empty($_FILES['images']['name'][0])) {
        $target_dir = "../uploads/services/";

        // Check if the services folder exists, if not, create it with full permissions
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $original_name = $_FILES['images']['name'][$key];
            $img_name = time() . "_" . $original_name;
            $target_file = $target_dir . $img_name;

            // Move the file to the newly verified directory
            if (move_uploaded_file($tmp_name, $target_file)) {
                $conn->query("INSERT INTO service_images (service_id, image_path) VALUES ('$id', '$img_name')");
            }
        }
    }
    header("Location: add_services.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root { --ep-green: #006837; --ep-orange: #F7931E; }
        .bg-ep-green { background-color: var(--ep-green); }
    </style>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-6xl mx-auto bg-white p-8 rounded-2xl shadow-md">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-2xl font-bold text-gray-800"><i class="fa-solid fa-gears text-green-700 mr-2"></i> Service Manager</h2>
            <button onclick="openModal()" class="bg-ep-green text-white px-6 py-2 rounded-lg font-bold"><i class="fa-solid fa-plus mr-2"></i> Add Service</button>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-green-800 uppercase text-xs">
                    <th class="p-4 border">Service Name</th>
                    <th class="p-4 border">Images</th>
                    <th class="p-4 border text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("SELECT * FROM services");
                while($row = $res->fetch_assoc()):
                    $sid = $row['id'];
                    $img = $conn->query("SELECT image_path FROM service_images WHERE service_id=$sid LIMIT 1")->fetch_assoc();
                ?>
                <tr>
                    <td class="p-4 border font-bold"><?php echo $row['service_name']; ?></td>
                    <td class="p-4 border">
                        <?php if ($img): ?>
                            <img src="../uploads/services/<?php echo $img['image_path']; ?>" class="h-12 w-20 object-cover rounded">
                        <?php else: ?>
                            <span class="text-gray-400 italic">No image</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 border text-center">
                        <button onclick='editService(<?php echo json_encode($row); ?>)' class="text-blue-600 mr-4"><i class="fa-solid fa-pen"></i></button>
                        <a href="?del=<?php echo $row['id']; ?>" class="text-red-600" onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div id="serviceModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50">
        <div class="bg-white w-full max-w-2xl p-8 rounded-2xl relative">
            <button onclick="closeModal()" class="absolute top-4 right-4 text-2xl">&times;</button>
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="service_id" id="sid">
                <input type="text" name="service_name" id="sname" placeholder="Service Name" class="w-full border p-3 rounded-lg" required>
                <textarea name="short_desc" id="s_desc" placeholder="Short Description" class="w-full border p-3 rounded-lg"></textarea>
                <textarea name="long_desc" id="l_desc" placeholder="Long Description" class="w-full border p-3 rounded-lg h-32"></textarea>
                <input type="text" name="speciality" id="sspec" placeholder="Specialities (comma separated)" class="w-full border p-3 rounded-lg">
                <div class="bg-orange-50 p-4 border-l-4 border-orange-500 text-xs font-bold text-orange-700 uppercase">Minimum 2 images recommended</div>
                <input type="file" name="images[]" multiple class="w-full border p-2 rounded-lg">
                <button type="submit" name="save_service" class="w-full bg-ep-green text-white py-3 rounded-lg font-bold">Save Service</button>
            </form>
        </div>
    </div>

    <script>
        function openModal() { 
            // Clear fields for new entry
            document.getElementById('sid').value = '';
            document.getElementById('sname').value = '';
            document.getElementById('s_desc').value = '';
            document.getElementById('l_desc').value = '';
            document.getElementById('sspec').value = '';
            document.getElementById('serviceModal').classList.remove('hidden'); 
        }
        function closeModal() { document.getElementById('serviceModal').classList.add('hidden'); }
        function editService(data) {
            document.getElementById('sid').value = data.id;
            document.getElementById('sname').value = data.service_name;
            document.getElementById('s_desc').value = data.short_desc;
            document.getElementById('l_desc').value = data.long_desc;
            document.getElementById('sspec').value = data.speciality;
            document.getElementById('serviceModal').classList.remove('hidden');
        }
    </script>
</body>
</html>