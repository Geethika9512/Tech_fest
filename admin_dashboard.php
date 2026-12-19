 <?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location:admin_login.html");
    exit();
}
require_once __DIR__ . '/connection.php';

$result = $conn->query("SELECT username, email, university, contact FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; background:#f5f7fa; padding:20px; }
        h2 { text-align:center; }
        #search { width:300px; padding:8px; margin:20px auto; display:block; border:1px solid #ccc; border-radius:4px; }
        table { width:100%; border-collapse: collapse; background:#fff; box-shadow:0 4px 20px rgba(0,0,0,0.1);}
        th,td { padding:12px; border:1px solid #ccc; text-align:left; }
        th { background:#007bff; color:#fff; }
        tr:hover { background:#f1f1f1; }
        .btn {
            display:inline-block; padding:10px 15px; background:#007bff; color:white;
            text-decoration:none; border-radius:5px; margin:10px; cursor:pointer;
        }
        .btn:hover { background:#0056b3; }
    </style>
</head>
<body>
    <h2>Admin Dashboard - User List</h2>
    <input type="text" id="search" placeholder="Search users..." onkeyup="searchTable()">

    <table id="userTable">
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>University</th>
                <th>Contact</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['university']); ?></td>
                <td><?php echo htmlspecialchars($row['contact']); ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <button class="btn" onclick="exportTableToCSV('users.csv')">Export CSV</button>
    <a href="logout.php" class="btn" style="background:#dc3545;">Logout</a>

<script>
function searchTable() {
    let input = document.getElementById("search").value.toLowerCase();
    let rows = document.querySelectorAll("#userTable tbody tr");
    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
    });
}

function exportTableToCSV(filename) {
    let csv = [];
    let rows = document.querySelectorAll("table tr");
    rows.forEach(row => {
        let cols = row.querySelectorAll("td, th");
        let rowData = [];
        cols.forEach(col => rowData.push(col.innerText));
        csv.push(rowData.join(","));
    });
    let csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
    let downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.click();
}
</script>
</body>
</html>
