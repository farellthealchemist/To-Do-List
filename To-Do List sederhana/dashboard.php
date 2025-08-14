<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

if (!isset($_SESSION['notification'])) {
    $_SESSION['notification'] = '';
    $_SESSION['notification_type'] = '';
}

$notification = $_SESSION['notification'];
$notification_type = $_SESSION['notification_type'];

$_SESSION['notification'] = '';
$_SESSION['notification_type'] = '';

if (isset($_POST['add_task'])) {
    $tasklabel = trim($_POST['tasklabel']);
    $deskripsi = trim($_POST['deskripsi']);
    $priority = $_POST['priority'];
    $deadline = $_POST['deadline'];
    
    if (!empty($tasklabel)) {
        if (!empty($deadline) && $deadline < date('Y-m-d')) {
            $_SESSION['notification'] = 'Deadline tidak boleh tanggal yang sudah lewat!';
            $_SESSION['notification_type'] = 'error';
            header('Location: dashboard.php');
            exit;
        }
        
        $tasklabel = $conn->real_escape_string($tasklabel);
        $deskripsi = $conn->real_escape_string($deskripsi);
        $query = "INSERT INTO tasks (tasklabel, deskripsi, priority, deadline, user_id) 
                  VALUES ('$tasklabel', '$deskripsi', '$priority', '$deadline', $user_id)";
        if ($conn->query($query)) {
            $_SESSION['notification'] = 'Tugas berhasil ditambahkan!';
            $_SESSION['notification_type'] = 'success';
        } else {
            $_SESSION['notification'] = 'Gagal menambahkan tugas!';
            $_SESSION['notification_type'] = 'error';
        }
        header('Location: dashboard.php');
        exit;
    }
}

if (isset($_POST['edit_task'])) {
    $taskid = $_POST['taskid'];
    $tasklabel = trim($_POST['tasklabel']);
    $deskripsi = trim($_POST['deskripsi']);
    $priority = $_POST['priority'];
    $deadline = $_POST['deadline'];
    
    if (!empty($tasklabel)) {
        if (!empty($deadline) && $deadline < date('Y-m-d')) {
            $_SESSION['notification'] = 'Deadline tidak boleh tanggal yang sudah lewat!';
            $_SESSION['notification_type'] = 'error';
            header('Location: dashboard.php?edit=' . $taskid);
            exit;
        }
        
        $tasklabel = $conn->real_escape_string($tasklabel);
        $deskripsi = $conn->real_escape_string($deskripsi);
        $update_query = "UPDATE tasks SET tasklabel = '$tasklabel', deskripsi = '$deskripsi', 
                        priority = '$priority', deadline = '$deadline' 
                        WHERE taskid = $taskid AND user_id = $user_id";
        if ($conn->query($update_query)) {
            $_SESSION['notification'] = 'Tugas berhasil diupdate!';
            $_SESSION['notification_type'] = 'success';
        } else {
            $_SESSION['notification'] = 'Gagal mengupdate tugas!';
            $_SESSION['notification_type'] = 'error';
        }
        header('Location: dashboard.php');
        exit;
    }
}

if (isset($_GET['complete_task'])) {
    $taskid = $_GET['complete_task'];
    $update_query = "UPDATE tasks SET taskstatus = 'close' WHERE taskid = $taskid AND user_id = $user_id";
    if ($conn->query($update_query)) {
        $_SESSION['notification'] = 'Tugas berhasil ditandai selesai!';
        $_SESSION['notification_type'] = 'success';
    } else {
        $_SESSION['notification'] = 'Gagal menandai tugas selesai!';
        $_SESSION['notification_type'] = 'error';
    }
    header('Location: dashboard.php');
    exit;
}

if (isset($_GET['delete'])) {
    $taskid = $_GET['delete'];
    $query = "DELETE FROM tasks WHERE taskid = $taskid AND user_id = $user_id";
    if ($conn->query($query)) {
        $_SESSION['notification'] = 'Tugas berhasil dihapus!';
        $_SESSION['notification_type'] = 'success';
    } else {
        $_SESSION['notification'] = 'Gagal menghapus tugas!';
        $_SESSION['notification_type'] = 'error';
    }
    header('Location: dashboard.php');
    exit;
}

$edit_task = null;
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_query = "SELECT * FROM tasks WHERE taskid = $edit_id AND user_id = $user_id";
    $edit_result = $conn->query($edit_query);
    if ($edit_result->num_rows > 0) {
        $edit_task = $edit_result->fetch_assoc();
    }
}

$query = "SELECT * FROM tasks WHERE user_id = $user_id ORDER BY taskid ASC";
$tasks = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - To-Do List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logout-btn {
            background-color: #dc3545;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 14px;
        }
        .logout-btn:hover {
            background-color: #c82333;
        }
        .form-section {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"], textarea, select, input[type="date"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-sizing: border-box;
        }
        textarea {
            height: 60px;
            resize: vertical;
        }
        .form-row {
            display: flex;
            gap: 15px;
        }
        .form-row .form-group {
            flex: 1;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background-color: #218838;
        }
        .tasks-section {
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .task-item {
            border: 1px solid #eee;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 3px;
            background-color: #fafafa;
        }
        .task-item.completed {
            background-color: #d4edda;
            opacity: 0.8;
        }
        .task-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }
        .task-title {
            font-weight: bold;
            font-size: 16px;
        }
        .task-title.completed {
            text-decoration: line-through;
            color: #6c757d;
        }
        .task-actions {
            display: flex;
            gap: 10px;
        }
        .btn-small {
            padding: 5px 10px;
            font-size: 12px;
            text-decoration: none;
            border-radius: 3px;
            color: white;
        }
        .btn-toggle {
            background-color: #17a2b8;
        }
        .btn-toggle:hover {
            background-color: #138496;
        }
        .btn-delete {
            background-color: #dc3545;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }
        .btn-edit {
            background-color: #ffc107;
            color: #212529;
        }
        .btn-edit:hover {
            background-color: #e0a800;
        }
        .task-meta {
            font-size: 13px;
            color: #666;
            margin-top: 8px;
        }
        .priority-high { color: #dc3545; font-weight: bold; }
        .priority-medium { color: #ffc107; font-weight: bold; }
        .priority-low { color: #28a745; font-weight: bold; }
        .no-tasks {
            text-align: center;
            color: #999;
            padding: 40px;
            font-style: italic;
        }
        .notification {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }
        .notification.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .notification.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Notifikasi -->
        <?php if ($notification): ?>
            <div class="notification <?php echo $notification_type; ?>">
                <?php echo $notification; ?>
            </div>
        <?php endif; ?>
        
        <!-- Header -->
        <div class="header">
            <div class="welcome">
                <div>
                    <h2>Selamat Datang, <?php echo $username; ?>!</h2>
                    <p>Ayo Kelola tugas harian Kamu dengan mudah ദ്ദി(˵ •̀ ᴗ - ˵ ) ✧</p>
                </div>
                <a href="logout.php" class="logout-btn" onclick="return confirm('Yakin ingin logout?')">Logout</a>
            </div>
        </div>

        <!-- Form Tambah/Edit Tugas -->
        <div class="form-section">
            <h3><?php echo $edit_task ? 'Edit Tugas' : 'Tambah Tugas Baru'; ?></h3>
            
            <?php if ($edit_task): ?>
                <div style="background-color: #fff3cd; padding: 10px; border-radius: 3px; margin-bottom: 15px; border: 1px solid #ffeaa7;">
                    <strong>Mode Edit:</strong> Anda sedang mengedit tugas "<?php echo $edit_task['tasklabel']; ?>"
                    <a href="dashboard.php" style="float: right; color: #dc3545; text-decoration: none;">❌ Batal</a>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <?php if ($edit_task): ?>
                    <input type="hidden" name="taskid" value="<?php echo $edit_task['taskid']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Nama Tugas *</label>
                    <input type="text" name="tasklabel" value="<?php echo $edit_task ? $edit_task['tasklabel'] : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" placeholder="Deskripsi tugas"><?php echo $edit_task ? $edit_task['deskripsi'] : ''; ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Prioritas</label>
                        <select name="priority">
                            <option value="low" <?php echo ($edit_task && $edit_task['priority'] == 'low') ? 'selected' : ''; ?>>Low</option>
                            <option value="medium" <?php echo ($edit_task && $edit_task['priority'] == 'medium') ? 'selected' : ''; ?>>Medium</option>
                            <option value="high" <?php echo ($edit_task && $edit_task['priority'] == 'high') ? 'selected' : ''; ?>>High</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Deadline</label>
                        <input type="date" name="deadline" value="<?php echo $edit_task ? $edit_task['deadline'] : ''; ?>" min="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>
                
                <button type="submit" name="<?php echo $edit_task ? 'edit_task' : 'add_task'; ?>">
                    <?php echo $edit_task ? '✏️ Update Tugas' : '➕ Tambah Tugas'; ?>
                </button>
            </form>
        </div>

        <!-- Daftar Tugas -->
        <div class="tasks-section">
            <h3>Daftar Tugas</h3>
            
            <?php if ($tasks->num_rows > 0): ?>
                <?php $no = 1; ?>
                <?php while ($task = $tasks->fetch_assoc()): ?>
                    <div class="task-item <?php echo $task['taskstatus'] == 'close' ? 'completed' : ''; ?>">
                        <div class="task-header">
                            <div class="task-title <?php echo $task['taskstatus'] == 'close' ? 'completed' : ''; ?>">
                                <?php echo $no . '. ' . $task['tasklabel']; ?>
                            </div>
                            <div class="task-actions">
                                <?php if ($task['taskstatus'] == 'open'): ?>
                                    <a href="?edit=<?php echo $task['taskid']; ?>" 
                                       class="btn-small btn-edit">
                                        ✏️ Edit
                                    </a>
                                    <a href="?complete_task=<?php echo $task['taskid']; ?>" 
                                       class="btn-small btn-toggle"
                                       onclick="return confirm('Tandai tugas ini sebagai selesai?')">
                                        ✅ Selesai
                                    </a>
                                <?php endif; ?>
                                <a href="?delete=<?php echo $task['taskid']; ?>" 
                                   class="btn-small btn-delete"
                                   onclick="return confirm('Yakin ingin hapus tugas ini?')">
                                    🗑️ Hapus
                                </a>
                            </div>
                        </div>
                        
                        <?php if (!empty($task['deskripsi'])): ?>
                            <div class="task-description">
                                <?php echo $task['deskripsi']; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="task-meta">
                            Status: <strong><?php echo $task['taskstatus'] == 'open' ? 'Belum Selesai' : 'Selesai'; ?></strong> | 
                            Prioritas: <span class="priority-<?php echo $task['priority']; ?>"><?php echo strtoupper($task['priority']); ?></span> |
                            Dibuat: <?php echo date('d/m/Y', strtotime($task['createddt'])); ?>
                            <?php if ($task['deadline']): ?>
                                | Deadline: <?php echo date('d/m/Y', strtotime($task['deadline'])); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php $no++; ?>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-tasks">
                    Belum ada tugas. Silakan tambah tugas baru!
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>