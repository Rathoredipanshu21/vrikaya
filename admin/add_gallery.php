<?php
session_start();
// Admin authentication check
if (!isset($_SESSION['admin'])) { header("Location: Login.php"); exit(); }
include '../config/db.php';

// Handle Image Deletion
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $res = $conn->query("SELECT image_path FROM gallery WHERE id = $id");
    $row = $res->fetch_assoc();
    if($row) { 
        $file_path = "../uploads/gallery/" . $row['image_path'];
        if(file_exists($file_path)) unlink($file_path); 
    }
    $conn->query("DELETE FROM gallery WHERE id = $id");
    header("Location: add_gallery.php");
    exit();
}

// Handle Image Upload
if (isset($_POST['submit_gallery'])) {
    $heading = mysqli_real_escape_string($conn, $_POST['heading']);
    $image = $_FILES['gallery_img']['name'];
    $target_dir = "../uploads/gallery/";

    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

    $img_name = time() . "_" . basename($image);
    if (move_uploaded_file($_FILES['gallery_img']['tmp_name'], $target_dir . $img_name)) {
        $conn->query("INSERT INTO gallery (heading, image_path) VALUES ('$heading', '$img_name')");
        header("Location: add_gallery.php?status=success");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Manager | Vrikaya Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'v-gold': '#AA864C',
                        'v-dark': '#1B1B1B',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .squircle { border-radius: 25px; } /* Matching product card style */
    </style>
</head>
<body class="bg-[#F8F9FA] p-4 md:p-10">

    <div class="max-w-7xl mx-auto bg-white p-6 md:p-10 rounded-3xl shadow-sm min-h-[85vh]">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6 border-b-2 border-v-gold pb-6">
            <div>
                <h2 class="text-3xl font-black text-v-dark uppercase tracking-tighter">
                    <i class="fa-solid fa-wand-magic-sparkles text-v-gold mr-3"></i>Gallery Control
                </h2>
                <p class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-widest">Manage Visual Assets</p>
            </div>
            <button onclick="openModal()" class="bg-v-dark text-white px-8 py-4 rounded-xl font-bold hover:bg-v-gold transition-all shadow-xl hover:-translate-y-1 active:scale-95 uppercase text-xs tracking-widest">
                <i class="fa-solid fa-plus-circle mr-2"></i> Add Masterpiece
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-8">
            <?php
            $res = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
            while($row = $res->fetch_assoc()):
            ?>
            <div class="group relative squircle overflow-hidden border border-gray-100 shadow-lg bg-white transition-all hover:shadow-2xl">
                <div class="h-56 w-full overflow-hidden">
                    <img src="../uploads/gallery/<?php echo $row['image_path']; ?>" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                
                <div class="absolute inset-0 bg-v-dark/80 opacity-0 group-hover:opacity-100 transition-all duration-300 flex flex-col items-center justify-center p-6 text-center">
                    <p class="text-white font-bold text-xs uppercase mb-4 tracking-widest"><?php echo $row['heading'] ?: 'Untitled Collection'; ?></p>
                    <a href="?del=<?php echo $row['id']; ?>" class="bg-red-600 text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-white hover:text-red-600 transition-colors shadow-lg" onclick="return confirm('Permanently remove this image from the gallery?')">
                        <i class="fa-solid fa-trash-can"></i>
                    </a>
                </div>
                
                <div class="p-3 bg-white border-t border-gray-50">
                    <p class="text-[10px] font-black text-v-dark uppercase truncate tracking-wider"><?php echo $row['heading'] ?: 'Exclusive Design'; ?></p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div id="galleryModal" class="fixed inset-0 bg-v-dark/90 hidden flex items-center justify-center z-[9999] p-6 backdrop-blur-sm">
        <div class="bg-white w-full max-w-lg p-10 rounded-[40px] relative shadow-2xl border-4 border-v-gold">
            <button onclick="closeModal()" class="absolute top-8 right-8 text-gray-400 hover:text-v-dark transition-colors">
                <i class="fa-solid fa-circle-xmark text-3xl"></i>
            </button>
            
            <div class="text-center mb-8">
                <h3 class="text-2xl font-black uppercase text-v-dark tracking-tighter">Upload to Gallery</h3>
                <div class="w-12 h-1 bg-v-gold mx-auto mt-2"></div>
            </div>

            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                <div>
                    <label class="text-[10px] font-black uppercase text-v-gold block mb-2 tracking-widest">Image Heading</label>
                    <input type="text" name="heading" placeholder="e.g. Premium Charcoal Texture" class="w-full border-2 border-gray-100 p-4 rounded-2xl focus:border-v-gold outline-none transition-all font-semibold text-v-dark">
                </div>
                
                <div class="relative border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-v-gold transition-colors group">
                    <input type="file" name="gallery_img" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <i class="fa-solid fa-cloud-arrow-up text-4xl text-gray-300 group-hover:text-v-gold transition-colors mb-3"></i>
                    <p class="text-xs font-bold text-gray-400 group-hover:text-v-dark">Drag & drop or <span class="text-v-gold">browse files</span></p>
                </div>

                <button type="submit" name="submit_gallery" class="w-full bg-v-dark text-white py-5 rounded-2xl font-black uppercase tracking-[0.2em] shadow-2xl hover:bg-v-gold transition-all transform hover:-translate-y-1">
                    Publish to Gallery
                </button>
            </form>
        </div>
    </div>

    <script>
        function openModal() { document.getElementById('galleryModal').classList.remove('hidden'); }
        function closeModal() { document.getElementById('galleryModal').classList.add('hidden'); }
        
        // Close modal on escape key
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeModal();
        });
    </script>
</body>
</html>