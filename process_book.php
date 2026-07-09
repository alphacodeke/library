<?php
$title = isset($_POST['title']) ? $_POST['title'] : '';
$author = isset($_POST['author']) ? $_POST['author'] : '';
$isbn = isset($_POST['isbn']) ? $_POST['isbn'] : '';
$year = isset($_POST['year']) ? $_POST['year'] : '';
$genre = isset($_POST['genre']) ? $_POST['genre'] : '';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("INSERT INTO books (title, author, isbn, year, genre) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssis", $title, $author, $isbn, $year, $genre);

$success = false;
$message = "";

if ($stmt->execute()) {
    $success = true;
    $message = "✅ Book added successfully!";
} else {
    $message = "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Book Data</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 32px;
        }
        .book-title {
            color: #667eea;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .book-author {
            color: #555;
            font-size: 20px;
            margin-bottom: 20px;
        }
        .book-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: left;
        }
        .detail-item {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-item:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: 600;
            color: #555;
            display: inline-block;
            width: 100px;
        }
        .value {
            color: #333;
        }
        .success {
            color: #28a745;
            background: #d4edda;
            padding: 12px;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: 500;
        }
        .error {
            color: #dc3545;
            background: #f8d7da;
            padding: 12px;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: 500;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 25px;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 500;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        .btn-secondary {
            background: #6c757d;
        }
        .btn-secondary:hover {
            background: #5a6268;
            box-shadow: 0 10px 20px rgba(108, 117, 125, 0.3);
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        .badge-fiction { background: #e3f2fd; color: #1976d2; }
        .badge-non-fiction { background: #f3e5f5; color: #7b1fa2; }
        .badge-science-fiction { background: #e8f5e9; color: #2e7d32; }
        .badge-fantasy { background: #fff3e0; color: #e65100; }
        .badge-mystery { background: #fce4ec; color: #c62828; }
        .badge-romance { background: #fce4ec; color: #d81b60; }
        .badge-thriller { background: #efebe9; color: #4e342e; }
        .badge-biography { background: #e8eaf6; color: #283593; }
        .badge-history { background: #efebe9; color: #5d4037; }
        .badge-science { background: #e0f2f1; color: #00695c; }
        .badge-other { background: #eceff1; color: #37474f; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📖 Book Details</h1>
        
        <?php if ($success): ?>
            <div class="success">✅ <?php echo $message; ?></div>
        <?php else: ?>
            <div class="error">❌ <?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="book-title">"<?php echo htmlspecialchars($title); ?>"</div>
        <div class="book-author">by <?php echo htmlspecialchars($author); ?></div>
        
        <div class="book-details">
            <div class="detail-item">
                <span class="label">ISBN:</span>
                <span class="value"><?php echo htmlspecialchars($isbn); ?></span>
            </div>
            <?php if ($year): ?>
            <div class="detail-item">
                <span class="label">Year:</span>
                <span class="value"><?php echo htmlspecialchars($year); ?></span>
            </div>
            <?php endif; ?>
            <?php if ($genre): ?>
            <div class="detail-item">
                <span class="label">Genre:</span>
                <span class="value">
                    <span class="badge badge-<?php echo strtolower(str_replace(' ', '-', $genre)); ?>">
                        <?php echo htmlspecialchars($genre); ?>
                    </span>
                </span>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="btn-group">
            <a href="add_book.php" class="btn">➕ Add Another Book</a>
            <a href="view_books.php" class="btn btn-secondary">📚 View All Books</a>
            <a href="search_books.php" class="btn btn-secondary">🔍 Search Books</a>
        </div>
    </div>
</body>
</html>

