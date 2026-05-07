<?php
session_start();

$genres = ["Fiction", "Non-Fiction", "Science", "History", "Biography", "Technology"];

if (empty($_SESSION['books'])) {
    $first_book = [
        "id" => 1, 
        "title" => "PHP Book", 
        "author" => "Ahmed Alashi", 
        "genre" => "Technology", 
        "year" => 2024, 
        "pages" => 100
    ];
    $_SESSION['books'] = [$first_book];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
   
    $t = $_POST['title'];
    $a = $_POST['author'];
    $g = $_POST['genre'];
    $y = $_POST['year'];
    $p = $_POST['pages'];

    $max = 0;
    foreach ($_SESSION['books'] as $b) {
        if ($b['id'] > $max) {
            $max = $b['id'];
        }
    }
    $newId = $max + 1;

    $new_book = [
        "id" => $newId,
        "title" => $t,
        "author" => $a,
        "genre" => $g,
        "year" => $y,
        "pages" => $p
    ];


    $_SESSION['books'][] = $new_book;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

    <h2 class="text-center mb-4">Book Library</h2>

    <div class="row">
        <div class="col-4">
            <form method="POST" class="border p-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control mb-2" required>
                
                <label>Author</label>
                <input type="text" name="author" class="form-control mb-2" required>
                
                <label>Genre</label>
                <select name="genre" class="form-select mb-2">
                    <?php foreach ($genres as $g) { ?>
                        <option value="<?php echo $g; ?>"><?php echo $g; ?></option>
                    <?php } ?>
                </select>
                
                <label>Year</label>
                <input type="number" name="year" class="form-control mb-2" required>
                
                <label>Pages</label>
                <input type="number" name="pages" class="form-control mb-2" required>
                
                <input type="submit" value="Add New Book" class="btn btn-primary w-100">
            </form>
        </div>

        <div class="col-8">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Genre</th>
                        <th>Year</th>
                        <th>Pages</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['books'] as $book) { ?>
                    <tr>
                        <td><?php echo $book['id']; ?></td>
                        <td><?php echo htmlspecialchars($book['title']); ?></td> <td><?php echo htmlspecialchars($book['author']); ?></td>
                        <td><?php echo $book['genre']; ?></td>
                        <td><?php echo $book['year']; ?></td>
                        <td><?php echo $book['pages']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>