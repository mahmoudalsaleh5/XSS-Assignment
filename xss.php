<?php
$host = "localhost";
$username = "root";
$password = "";
$database_name = "testdatabase";

$conn = new mysqli($host, $username, $password, $database_name);

// إدخال التعليق (SQL فقط)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comment = $conn->real_escape_string($_POST['comment']);
    $conn->query("INSERT INTO comments (comment) VALUES ('$comment')");
}

$result = $conn->query("SELECT * FROM comments");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>XSS Protected Page</title>
</head>
<body>

<h2>أدخل تعليقك</h2>
<form method="POST">
    <textarea name="comment" rows="4" cols="50"></textarea><br>
    <button type="submit">إرسال</button>
</form>

<h2>التعليقات</h2>
<?php
while ($row = $result->fetch_assoc()) {
    echo htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8') . "<br>"; // ✅ XSS FIX
}
?>

</body>
</html>