 <?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "user") {
    header("Location: admin_login.html");
    exit();
}

$username = $_SESSION['username'] ?? "Guest";
$ticketID = "TCKT" . strtoupper(substr(md5($username . time()), 0, 8));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Event Ticket</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #cbddf1ff, #00c6ff);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .ticket-box {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
        text-align: center;
        max-width: 420px;
        width: 90%;
        position: relative;
        border: 2px dashed #ccc;
    }
    .ticket-header {
        background: #92b0d1ff;
        padding: 12px;
        border-radius: 8px;
        color: white;
        margin-bottom: 15px;
    }
    .ticket-header img {
        width: 50px;
        height: 50px;
        display: block;
        margin: 0 auto 5px;
    }
    .ticket-header h2 {
        font-size: 20px;
        margin: 0;
    }
    .ticket-content {
        padding: 15px 10px;
    }
    .ticket-content p {
        font-size: 16px;
        margin: 6px 0;
        color: #333;
    }
    .btn {
        display: inline-block;
        margin-top: 15px;
        padding: 12px 25px;
        font-size: 16px;
        font-weight: bold;
        color: white;
        background: linear-gradient(45deg, #d0dae4ff, #00c6ff);
        border: none;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .btn:hover {
        background: linear-gradient(45deg, #0056b3, #0090cc);
    }
    .footer-text {
        margin-top: 12px;
        font-size: 13px;
        color: #777;
    }
</style>
</head>
<body>

<div class="ticket-box" id="ticket">
    <div class="ticket-header">
        <img src="assets/images/logo.jpg" alt="Event Logo">
        <h2>TechFest 2025</h2>
    </div>
    <div class="ticket-content">
        <p><strong>Name:</strong> <?php echo htmlspecialchars($username); ?></p>
        <p><strong>Ticket ID:</strong> <?php echo $ticketID; ?></p>
        <button class="btn" onclick="downloadTicket()">Download Ticket</button>
        <a href="logout.php" class="btn" style="background:linear-gradient(45deg,#dc3545,#e55353);">Logout</a>
        <p class="footer-text">Please show this ticket at the entrance. Non-transferable.</p>
    </div>
</div>

<script>
function downloadTicket() {
    const ticket = document.getElementById("ticket");
    html2canvas(ticket).then(canvas => {
        const imgData = canvas.toDataURL("image/png");
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({ orientation: "portrait", unit: "pt", format: "a4" });
        pdf.addImage(imgData, 'PNG', 60, 60, 480, 0);
        pdf.save("TechFest_Ticket.pdf");
    });
}
</script>

</body>
</html>
