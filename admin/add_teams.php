<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: Login.php"); exit(); }
include '../config/db.php';

// Handle Deletion
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $res = $conn->query("SELECT photo FROM teams WHERE id = $id");
    $row = $res->fetch_assoc();
    if($row) { unlink("../uploads/teams/" . $row['photo']); }
    $conn->query("DELETE FROM teams WHERE id = $id");
    header("Location: add_teams.php");
}

// Handle Add Team Member
if (isset($_POST['save_team'])) {
    $emp_id = mysqli_real_escape_string($conn, $_POST['emp_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    
    $photo = $_FILES['photo']['name'];
    $target_dir = "../uploads/teams/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
    
    $photo_name = time() . "_" . basename($photo);
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_dir . $photo_name)) {
        $conn->query("INSERT INTO teams (emp_id, name, designation, department, location, photo) 
                      VALUES ('$emp_id', '$name', '$designation', '$department', '$location', '$photo_name')");
        header("Location: add_teams.php?status=success");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-7xl mx-auto bg-white p-8 rounded-[40px] shadow-sm">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-2xl font-black text-[#001a0d] uppercase tracking-tighter">Human Resource <span class="text-[#006837]">Registry</span></h2>
            <button onclick="toggleModal(true)" class="bg-[#006837] text-white px-6 py-3 rounded-2xl font-bold shadow-lg hover:bg-[#F7931E] transition-all">
                <i class="fa-solid fa-user-plus mr-2"></i> Add New Member
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-3">
                <thead class="text-gray-400 text-[10px] uppercase font-black tracking-widest">
                    <tr>
                        <th class="px-6">Member</th>
                        <th class="px-6">ID / Dept</th>
                        <th class="px-6">Location</th>
                        <th class="px-6">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM teams ORDER BY id DESC");
                    while($row = $res->fetch_assoc()):
                    ?>
                    <tr class="bg-gray-50 rounded-2xl hover:bg-white hover:shadow-md transition-all">
                        <td class="px-6 py-4 flex items-center gap-4">
                            <img src="../uploads/teams/<?php echo $row['photo']; ?>" class="w-12 h-12 rounded-full object-cover border-2 border-[#006837]">
                            <div>
                                <h4 class="font-bold text-[#001a0d]"><?php echo $row['name']; ?></h4>
                                <p class="text-xs text-[#F7931E] font-bold uppercase"><?php echo $row['designation']; ?></p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-xs font-black text-gray-400"><?php echo $row['emp_id']; ?></p>
                            <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded uppercase font-bold"><?php echo $row['department']; ?></span>
                        </td>
                        <td class="px-6 py-4 font-bold text-sm text-gray-500"><?php echo $row['location']; ?></td>
                        <td class="px-6 py-4">
                            <a href="?del=<?php echo $row['id']; ?>" class="text-red-400 hover:text-red-600" onclick="return confirm('Remove employee?')"><i class="fa-solid fa-trash-can"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="teamModal" class="fixed inset-0 bg-black/70 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-lg p-8 rounded-[40px] shadow-2xl relative">
            <button onclick="toggleModal(false)" class="absolute top-6 right-6 text-gray-400 hover:text-black"><i class="fa-solid fa-xmark text-2xl"></i></button>
            <h3 class="text-xl font-black mb-6 uppercase text-[#006837]">Onboard New Staff</h3>
            <form method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-4">
                <div class="col-span-1">
                    <label class="text-[10px] font-bold uppercase text-gray-400">Employee ID</label>
                    <input type="text" name="emp_id" placeholder="EP-001" required class="w-full border-2 border-gray-100 p-3 rounded-2xl focus:border-[#F7931E] outline-none">
                </div>
                <div class="col-span-1">
                    <label class="text-[10px] font-bold uppercase text-gray-400">Full Name</label>
                    <input type="text" name="name" placeholder="John Doe" required class="w-full border-2 border-gray-100 p-3 rounded-2xl focus:border-[#F7931E] outline-none">
                </div>
                <div class="col-span-1">
                    <label class="text-[10px] font-bold uppercase text-gray-400">Designation</label>
                    <input type="text" name="designation" placeholder="Site Engineer" required class="w-full border-2 border-gray-100 p-3 rounded-2xl focus:border-[#F7931E] outline-none">
                </div>
                <div class="col-span-1">
                    <label class="text-[10px] font-bold uppercase text-gray-400">Department</label>
                    <select name="department" class="w-full border-2 border-gray-100 p-3 rounded-2xl outline-none">
                        <option>Civil</option>
                        <option>Electrical</option>
                        <option>Mechanical</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400">Posting Location</label>
                    <input type="text" name="location" placeholder="Balco Site / Korba" required class="w-full border-2 border-gray-100 p-3 rounded-2xl focus:border-[#F7931E] outline-none">
                </div>
                <div class="col-span-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400">Profile Photo</label>
                    <input type="file" name="photo" required class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-green-50 file:text-green-700">
                </div>
                <button type="submit" name="save_team" class="col-span-2 bg-[#006837] text-white py-4 rounded-2xl font-black uppercase tracking-widest shadow-xl mt-4">Save Employee</button>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(show) { document.getElementById('teamModal').classList.toggle('hidden', !show); }
    </script>
</body>
</html>