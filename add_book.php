<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$title = $author = $isbn = $year = $genre = "";
$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $year = $_POST['year'];
    $genre = $_POST['genre'];
    
    if (empty($title) || empty($author) || empty($isbn)) {
        $message = "Title, Author, and ISBN are required!";
        $message_type = "error";
    } else {
        $stmt = $conn->prepare("INSERT INTO books (title, author, isbn, year, genre) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $title, $author, $isbn, $year, $genre);
        
        if ($stmt->execute()) {
            $message = "✅ Book added successfully!";
            $message_type = "success";
            $title = $author = $isbn = $year = $genre = "";
        } else {
            $message = "❌ Error: " . $stmt->error;
            $message_type = "error";
        }
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book - Library System</title>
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
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
            font-size: 14px;
        }
        label .required {
            color: #e74c3c;
        }
        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            background: #fafafa;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        .btn-submit:active {
            transform: translateY(0);
        }
        .message {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .nav-links {
            margin-top: 25px;
            text-align: center;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .nav-links a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            margin: 0 15px;
            transition: color 0.3s;
        }
        .nav-links a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        @media (max-width: 500px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .container {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Add New Book</h1>
        <p class="subtitle">Fill in the details to add a book to the library</p>
        
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="process_book.php">
            <div class="form-group">
                <label for="title">Book Title <span class="required">*</span></label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required placeholder="Enter book title">
            </div>
            
            <div class="form-group">
                <label for="author">Author <span class="required">*</span></label>
                <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($author); ?>" required placeholder="Enter author name">
            </div>
            
            <div class="form-group">
                <label for="isbn">ISBN <span class="required">*</span></label>
                <input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($isbn); ?>" required placeholder="Enter ISBN number">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="year">Publication Year</label>
                    <input type="number" id="year" name="year" value="<?php echo htmlspecialchars($year); ?>" placeholder="YYYY" min="1000" max="<?php echo date('Y'); ?>">
                </div>
                
                <div class="form-group">
                    <label for="genre">Genre</label>
                    <select id="genre" name="genre">
                        <option value="">Select Genre</option>
                        <option value="Fiction" <?php echo ($genre == 'Fiction') ? 'selected' : ''; ?>>Fiction</option>
                        <option value="Non-Fiction" <?php echo ($genre == 'Non-Fiction') ? 'selected' : ''; ?>>Non-Fiction</option>
                        <option value="Science Fiction" <?php echo ($genre == 'Science Fiction') ? 'selected' : ''; ?>>Science Fiction</option>
                        <option value="Fantasy" <?php echo ($genre == 'Fantasy') ? 'selected' : ''; ?>>Fantasy</option>
                        <option value="Mystery" <?php echo ($genre == 'Mystery') ? 'selected' : ''; ?>>Mystery</option>
                        <option value="Romance" <?php echo ($genre == 'Romance') ? 'selected' : ''; ?>>Romance</option>
                        <option value="Thriller" <?php echo ($genre == 'Thriller') ? 'selected' : ''; ?>>Thriller</option>
                        <option value="Biography" <?php echo ($genre == 'Biography') ? 'selected' : ''; ?>>Biography</option>
                        <option value="History" <?php echo ($genre == 'History') ? 'selected' : ''; ?>>History</option>
                        <option value="Science" <?php echo ($genre == 'Science') ? 'selected' : ''; ?>>Science</option>
                        <option value="Other" <?php echo ($genre == 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
            </div>
            
            <button type="submit" class="btn-submit">➕ Add Book</button>
        </form>
        
        <div class="nav-links">
            <a href="view_books.php">📖 View All Books</a>
            <a href="search_books.php">🔍 Search Books</a>
            <a href="../form.html">🏠 Home</a>
        </div>
    </div>
</body>
</html>

