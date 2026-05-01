<?php
include '../config/db.php';

// Handle Delete Request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_query = "DELETE FROM contact_inquiries WHERE id = $delete_id";
    if (mysqli_query($conn, $delete_query)) {
        header("Location: manage_enquiries.php?msg=DeletedSuccessfully");
        exit();
    }
}

// Fetch all enquiries
$query = "SELECT * FROM contact_inquiries ORDER BY created_at DESC";
$enquiries = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Enquiries | GlowMax Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; color: #0B395A; }
        .table-container { border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="p-6 md:p-10">

    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-800 text-[#0B395A] tracking-tighter uppercase">Customer <span class="text-[#8AB831]">Enquiries</span></h1>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mt-1">GlowMax Global (OPC) Pvt. Ltd</p>
            </div>
            <div class="flex gap-3">
                <a href="manage_products.php" class="bg-white text-[#0B395A] px-5 py-2.5 rounded-xl font-bold text-sm border border-gray-200 shadow-sm hover:bg-gray-50 transition">
                    <i class="fa-solid fa-box mr-2"></i> Products
                </a>
            </div>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="bg-green-500 text-white p-4 rounded-xl mb-8 font-bold text-sm animate-bounce">
                <i class="fa-solid fa-check-circle mr-2"></i> Inquiry deleted successfully.
            </div>
        <?php endif; ?>

        <div class="table-container bg-white border border-gray-100">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="p-5 text-[10px] font-900 uppercase tracking-widest text-gray-400">Date</th>
                            <th class="p-5 text-[10px] font-900 uppercase tracking-widest text-gray-400">Customer Info</th>
                            <th class="p-5 text-[10px] font-900 uppercase tracking-widest text-gray-400">Subject</th>
                            <th class="p-5 text-[10px] font-900 uppercase tracking-widest text-gray-400">Message</th>
                            <th class="p-5 text-[10px] font-900 uppercase tracking-widest text-gray-400 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if(mysqli_num_rows($enquiries) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($enquiries)): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-5">
                                    <p class="text-xs font-bold text-gray-400"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></p>
                                    <p class="text-[10px] text-gray-300"><?php echo date('H:i A', strtotime($row['created_at'])); ?></p>
                                </td>
                                <td class="p-5">
                                    <p class="font-800 text-sm text-[#0B395A]"><?php echo $row['name']; ?></p>
                                    <p class="text-xs text-gray-400 font-medium"><?php echo $row['email']; ?></p>
                                    <p class="text-[10px] text-[#8AB831] font-black uppercase mt-1"><?php echo $row['phone']; ?></p>
                                </td>
                                <td class="p-5">
                                    <p class="text-xs font-bold text-[#0B395A] max-w-[150px] truncate"><?php echo $row['subject']; ?></p>
                                </td>
                                <td class="p-5">
                                    <button onclick="viewMessage('<?php echo addslashes($row['name']); ?>', '<?php echo addslashes($row['message']); ?>')" 
                                            class="text-[10px] font-black uppercase tracking-widest text-[#F7931E] hover:underline">
                                        Read Message
                                    </button>
                                </td>
                                <td class="p-5 text-center">
                                    <a href="manage_enquiries.php?delete_id=<?php echo $row['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this inquiry?')"
                                       class="w-10 h-10 inline-flex items-center justify-center rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="p-20 text-center">
                                    <i class="fa-solid fa-inbox text-5xl text-gray-100 mb-4"></i>
                                    <p class="font-bold text-gray-300">No enquiries received yet.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="msgModal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-[2.5rem] p-8 md:p-12 relative shadow-2xl animate-in fade-in zoom-in duration-300">
            <button onclick="closeModal()" class="absolute top-6 right-6 text-gray-300 hover:text-red-500 transition">
                <i class="fa-solid fa-circle-xmark text-2xl"></i>
            </button>
            
            <div class="mb-6">
                <span class="text-[#8AB831] text-[10px] font-black uppercase tracking-widest">Message From</span>
                <h2 id="modalName" class="text-2xl font-800 text-[#0B395A]">Customer Name</h2>
            </div>
            
            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 custom-scrollbar overflow-y-auto max-height-[40vh]">
                <p id="modalBody" class="text-sm text-gray-600 leading-relaxed whitespace-pre-line font-medium">
                    Message content goes here...
                </p>
            </div>

            <button onclick="closeModal()" class="w-full mt-8 bg-[#0B395A] text-white py-4 rounded-xl font-800 shadow-lg hover:bg-[#F7931E] transition uppercase tracking-widest text-xs">
                Close View
            </button>
        </div>
    </div>

    <script>
        function viewMessage(name, message) {
            document.getElementById('modalName').innerText = name;
            document.getElementById('modalBody').innerText = message;
            document.getElementById('msgModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('msgModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    </script>
</body>
</html>