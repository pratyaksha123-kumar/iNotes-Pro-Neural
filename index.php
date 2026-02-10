<?php  
// Database Connection logic remains same
$insert = false;
$update = false;
$delete = false;

$servername = "localhost";
$username = "root";
$password = "";
$database = "notes";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn){
    die("Connection failed: ". mysqli_connect_error());
}

if(isset($_GET['delete'])){
  $sno = $_GET['delete'];
  $sql = "DELETE FROM `notes` WHERE `s.no` = $sno";
  $result = mysqli_query($conn, $sql);
  if($result){ $delete = true; }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    if (isset($_POST['snoEdit'])){
        $sno = $_POST["snoEdit"];
        $title = mysqli_real_escape_string($conn, $_POST["titleEdit"]);
        $description = mysqli_real_escape_string($conn, $_POST["descriptionEdit"]);
        $sql = "UPDATE `notes` SET `title` = '$title' , `description` = '$description' WHERE `notes`.`s.no` = $sno";
        $result = mysqli_query($conn, $sql);
        if($result){ $update = true; }
    }
    else{
        $title = mysqli_real_escape_string($conn, $_POST["title"]);
        $description = mysqli_real_escape_string($conn, $_POST["description"]);
        $sql = "INSERT INTO `notes` (`title`, `description`) VALUES ('$title', '$description')";
        $result = mysqli_query($conn, $sql);
        if($result){ $insert = true; }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iNotes Pro | Neural Workspace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #020617;
            color: #f8fafc;
            overflow-x: hidden;
            background-image: radial-gradient(at 0% 0%, rgba(56, 189, 248, 0.1) 0px, transparent 50%), 
                              radial-gradient(at 100% 100%, rgba(139, 92, 246, 0.1) 0px, transparent 50%);
        }
        .glass {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass:hover {
            border-color: rgba(56, 189, 248, 0.4);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -20px rgba(0,0,0,0.5);
        }
        .neon-text {
            color: #38bdf8;
            text-shadow: 0 0 10px rgba(56, 189, 248, 0.3);
        }
        .sidebar-link:hover {
            background: rgba(56, 189, 248, 0.1);
            color: #38bdf8;
        }
        /* Hide scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
    </style>
</head>
<body class="flex min-h-screen">

    <aside class="w-20 lg:w-64 border-r border-white/5 flex flex-col items-center lg:items-start p-6 space-y-8 sticky top-0 h-screen bg-slate-950/50">
        <div class="flex items-center space-x-3 mb-10">
            <div class="bg-sky-500 p-2 rounded-xl"><i data-lucide="zap" class="text-white"></i></div>
            <span class="text-xl font-bold hidden lg:block tracking-tight">iNotes <span class="text-sky-500">Pro</span></span>
        </div>
        <nav class="flex-1 space-y-4 w-full">
            <a href="#" class="sidebar-link flex items-center p-3 rounded-xl transition-all"><i data-lucide="layout-dashboard"></i><span class="ml-3 hidden lg:block">Dashboard</span></a>
            <a href="#" class="sidebar-link flex items-center p-3 rounded-xl transition-all text-sky-400 bg-sky-500/10"><i data-lucide="sticky-note"></i><span class="ml-3 hidden lg:block">All Notes</span></a>
            <a href="#" class="sidebar-link flex items-center p-3 rounded-xl transition-all"><i data-lucide="star"></i><span class="ml-3 hidden lg:block">Favorites</span></a>
        </nav>
    </aside>

    <main class="flex-1 p-6 lg:p-12">
        
        <header class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-bold">Neural Workspace</h1>
                <p class="text-slate-400 text-sm mt-1">Organize your thoughts with AI-precision.</p>
            </div>
            <button onclick="toggleModal('addModal')" class="bg-sky-500 hover:bg-sky-400 text-white px-6 py-3 rounded-2xl font-bold flex items-center transition-all shadow-lg shadow-sky-500/20">
                <i data-lucide="plus" class="mr-2"></i> New Note
            </button>
        </header>

        <div class="relative mb-8 max-w-2xl">
            <i data-lucide="search" class="absolute left-4 top-3.5 text-slate-500" size="20"></i>
            <input type="text" id="searchInput" placeholder="Search across your memories..." 
                   class="w-full bg-slate-900/50 border border-white/5 py-3.5 pl-12 pr-4 rounded-2xl focus:outline-none focus:border-sky-500 transition-all">
        </div>

        <?php if($insert || $update || $delete): ?>
        <div id="toast" class="fixed top-6 right-6 z-50 bg-sky-500 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-3 animate-bounce">
            <i data-lucide="check-circle"></i>
            <span class="font-bold">Operation Successful! Data Synced.</span>
        </div>
        <?php endif; ?>

        <div id="notesGrid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            <?php 
                $sql = "SELECT * FROM `notes` ORDER BY `s.no` DESC";
                $result = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($result)){
                    echo '
                    <div class="glass p-6 rounded-[2rem] flex flex-col group">
                        <div class="flex justify-between items-start mb-6">
                            <span class="text-[10px] font-bold tracking-widest text-sky-500 uppercase px-3 py-1 bg-sky-500/10 rounded-full">Entry Ref #'.$row['s.no'].'</span>
                            <div class="flex space-x-1">
                                <button onclick="editNote('.$row['s.no'].', `'.$row['title'].'`, `'.$row['description'].'`)" class="p-2 hover:bg-white/5 rounded-lg text-slate-400 hover:text-sky-400"><i data-lucide="edit-3" size="18"></i></button>
                                <button onclick="deleteNote('.$row['s.no'].')" class="p-2 hover:bg-white/5 rounded-lg text-slate-400 hover:text-red-400"><i data-lucide="trash-2" size="18"></i></button>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold mb-3 title-text">'.$row['title'].'</h3>
                        <p class="text-slate-400 text-sm leading-relaxed flex-1 desc-text">'.$row['description'].'</p>
                        <div class="mt-6 pt-6 border-t border-white/5 flex items-center justify-between">
                            <div class="flex -space-x-2">
                                <div class="w-6 h-6 rounded-full bg-sky-500"></div>
                                <div class="w-6 h-6 rounded-full bg-indigo-500"></div>
                            </div>
                            <span class="text-[10px] text-slate-600 font-mono">STABLE ENCRYPTION</span>
                        </div>
                    </div>';
                }
            ?>
        </div>
    </main>

    <div id="addModal" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-md z-[100] flex items-center justify-center p-4">
        <div class="glass max-w-lg w-full p-8 rounded-[2.5rem] animate-in zoom-in duration-300">
            <h2 class="text-2xl font-bold mb-6">Initialize New Note</h2>
            <form action="" method="POST" class="space-y-4">
                <input type="text" name="title" placeholder="Note Headline" required class="w-full bg-slate-800/50 border border-white/10 p-4 rounded-2xl focus:border-sky-500 outline-none">
                <textarea name="description" rows="4" placeholder="Detailed description..." required class="w-full bg-slate-800/50 border border-white/10 p-4 rounded-2xl focus:border-sky-500 outline-none"></textarea>
                <div class="flex space-x-3 pt-4">
                    <button type="button" onclick="toggleModal('addModal')" class="flex-1 py-4 text-slate-400 font-bold">Abort</button>
                    <button type="submit" class="flex-1 bg-sky-500 py-4 rounded-2xl font-bold shadow-lg shadow-sky-500/20">Sync to Cloud</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editModal" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-md z-[100] flex items-center justify-center p-4">
        <div class="glass max-w-lg w-full p-8 rounded-[2.5rem]">
            <h2 class="text-2xl font-bold mb-6">Modify Data Entry</h2>
            <form action="" method="POST" class="space-y-4">
                <input type="hidden" name="snoEdit" id="snoEdit">
                <input type="text" id="titleEdit" name="titleEdit" class="w-full bg-slate-800/50 border border-white/10 p-4 rounded-2xl outline-none focus:border-sky-500">
                <textarea id="descriptionEdit" name="descriptionEdit" rows="4" class="w-full bg-slate-800/50 border border-white/10 p-4 rounded-2xl outline-none focus:border-sky-500"></textarea>
                <div class="flex space-x-3 pt-4">
                    <button type="button" onclick="toggleModal('editModal')" class="flex-1 py-4 text-slate-400 font-bold">Cancel</button>
                    <button type="submit" class="flex-1 bg-indigo-500 py-4 rounded-2xl font-bold shadow-lg shadow-indigo-500/20">Update Entry</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Initialize Icons
        lucide.createIcons();

        // Search Functionality
        document.getElementById('searchInput').addEventListener('input', (e) => {
            const val = e.target.value.toLowerCase();
            document.querySelectorAll('#notesGrid > div').forEach(card => {
                const title = card.querySelector('.title-text').innerText.toLowerCase();
                const desc = card.querySelector('.desc-text').innerText.toLowerCase();
                card.style.display = (title.includes(val) || desc.includes(val)) ? 'flex' : 'none';
            });
        });

        // Toggle Modals
        function toggleModal(id) {
            document.getElementById(id).classList.toggle('hidden');
        }

        // Edit Data Filler
        function editNote(sno, title, desc) {
            document.getElementById('snoEdit').value = sno;
            document.getElementById('titleEdit').value = title;
            document.getElementById('descriptionEdit').value = desc;
            toggleModal('editModal');
        }

        // Delete Redirect
        function deleteNote(sno) {
            if(confirm('Are you sure you want to purge this data?')) {
                window.location = `?delete=${sno}`;
            }
        }

        // Auto-hide Toast
        setTimeout(() => {
            const toast = document.getElementById('toast');
            if(toast) toast.style.display = 'none';
        }, 1500);
    </script>
</body>
</html>