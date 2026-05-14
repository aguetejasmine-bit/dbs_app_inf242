<?php
require_once('../classes/database.php');
$con = new database();
$booksList = $con->viewBooks();
$authorsList = $con->viewAuthors(); 
$genresList = $con->viewGenres();
$actionStatus = null;
$actionMessage = '';

if(isset($_POST['add_book'])){
    $book_title = $_POST['book_title'];
    $book_isbn = $_POST['book_isbn'];
    $book_publication_year = $_POST['book_publication_year'];
    $book_edition = $_POST['book_edition'];
    $book_publisher = $_POST['book_publisher'];

    try{
        $con->insertbook($book_title, $book_isbn, $book_publication_year, $book_edition, $book_publisher);
        $actionStatus = 'success';
        $actionMessage = 'Book Added Successfully';
    } catch(Exception $e){
        $actionStatus = 'error';
        $actionMessage = 'Error creating Book';
    }
}

if(isset($_POST['add_copy'])){
    try{
        $con->insertBookCopy($_POST['book_id'], $_POST['status']);
        $actionStatus = 'success';
        $actionMessage = 'Copy Added Successfully';
    } catch(Exception $e){
        $actionStatus = 'error';
        $actionMessage = 'Error adding Copy';
    }
}

if(isset($_POST['assign_author'])){
    try {
        $con->insertBookAuthor($_POST['book_id'], $_POST['author_id']);
        $actionStatus = 'success';
        $actionMessage = 'Author Assigned Successfully';
    } catch(Exception $e) {
        $actionStatus = 'error';
        $actionMessage = 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['assign_genre'])){
    try {
        $con->insertBookGenre($_POST['g_book_id'], $_POST['g_genre_id']);
        $actionStatus = 'success';
        $actionMessage = 'Genre Assigned Successfully';
    } catch(Exception $e) {
        $actionStatus = 'error';
        $actionMessage = 'Error: ' . $e->getMessage();
    }
}

if(isset($_POST['update_book'])){
    try {
        $con->updateBook($_POST['book_id'], $_POST['book_title'], $_POST['book_isbn'], $_POST['book_publication_year'], $_POST['book_publisher']);
        header("Location: books.php"); 
        exit();
        
    } catch(Exception $e) {
        $actionStatus = 'error';
        $actionMessage = 'Error updating book';
    }
}

if(isset($_POST['delete_books'])){
    $book_id = $_POST['book_id'];
    $book_title = $_POST['book_title'];

    try {
        $con->deletebooks($book_id);
        $actionStatus = 'success';
        $actionMessage = $book_title . " deleted successfully";
    } catch (Exception $e) {
        $actionStatus = 'error';
        $actionMessage = "Cannot delete this book. It might have copies or transactions.";
    }
}

?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Books — Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../bootstrap-5.3.3-dist/css/bootstrap.css">
  <link rel="stylesheet" href="../sweetalert/dist/sweetalert2.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="admin-dashboard.html">Library Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navBooks">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="navBooks" class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto gap-lg-1">
        <li class="nav-item"><a class="nav-link" href="admin-dashboard.html">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link active" href="books.html">Books</a></li>
        <li class="nav-item"><a class="nav-link" href="borrowers.html">Borrowers</a></li>
        <li class="nav-item"><a class="nav-link" href="checkout.html">Checkout</a></li>
        <li class="nav-item"><a class="nav-link" href="return.html">Return</a></li>
        <li class="nav-item"><a class="nav-link" href="catalog.html">Catalog</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <span class="badge badge-soft">Role: ADMIN</span>
        <a class="btn btn-sm btn-outline-secondary" href="login.html">Logout</a>
      </div>
    </div>
  </div>
</nav>

<main class="container py-4">
  <div class="row g-3">
    <div class="col-12 col-lg-4">
      <div class="card p-4">
        <h5 class="mb-1">Add Book</h5>
        <p class="small-muted mb-3">Creates a row in <b>Books</b>.</p>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input class="form-control" name="book_title" required>
          </div>
          <div class="mb-3">
            <label class="form-label">ISBN</label>
            <input class="form-control" name="book_isbn" placeholder="optional">
          </div>
          <div class="mb-3">
            <label class="form-label">Publication Year</label>
            <input class="form-control" name="book_publication_year" type="number" min="1500" max="2100" placeholder="optional">
          </div>
          <div class="mb-3">
            <label class="form-label">Edition</label>
            <input class="form-control" name="book_edition" placeholder="optional">
          </div>
          <div class="mb-3">
            <label class="form-label">Publisher</label>
            <input class="form-control" name="book_publisher" placeholder="optional">
          </div>
          <button name="add_book" class="btn btn-outline-primary w-100" type="submit">Add Book</button>
        </form>
      </div>

      <div class="card p-4">
        <h6>Add Copy</h6>
        <form method="POST">
          <div class="mb-2">
            <select class="form-select" name="book_id" required>
              <option value="">Select book</option>
              <?php foreach($booksList as $b): ?><option value="<?= $b['book_id'] ?>"><?= htmlspecialchars($b['book_title']) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="mb-2">
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status" required>
              <option value="AVAILABLE">AVAILABLE</option>
              <option value="ON_LOAN">ON_LOAN</option>
              <option value="LOST">LOST</option>
              <option value="DAMAGED">DAMAGED</option>
              <option value="REPAIR">REPAIR</option>
            </select>
          </div>
          <button name="add_copy" class="btn btn-outline-primary w-100" type="submit">Add Copy</button>
        </form>
      </div>
    </div>

    <div class="col-12 col-lg-8">
      <div class="card p-4">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-end mb-3">
          <div>
            <h5 class="mb-1">Books List</h5>
            <div class="small-muted">Loaded dynamically from database.</div>
          </div>
          <div class="d-flex gap-2">
            <input class="form-control" style="max-width: 260px;" placeholder="Search title / ISBN...">
            <button class="btn btn-outline-secondary">Search</button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-sm align-middle">
            <thead class="table-light">
              <tr>
                <th>Book ID</th>
                <th>Title</th>
                <th>ISBN</th>
                <th>Year</th>
                <th>Publisher</th>
                <th>Copies</th>
                <th>Available</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
                <?php 
                $allbooks = $con->viewbooks(); // Kunin ang bagong listahan
                foreach ($allbooks as $book) {
                    echo '<tr>';
                    echo '<td>' . $book['book_id'] . '</td>';
                    echo '<td>' . htmlspecialchars($book['book_title']) . '</td>';
                    echo '<td>' . htmlspecialchars($book['book_isbn']) . '</td>';
                    echo '<td>' . $book['book_publication_year'] . '</td>';
                    echo '<td>' . htmlspecialchars($book['book_publisher']) . '</td>';
                    echo '<td class="text-center">' . ($book['Copies'] ?? 0) . '</td>';
                    echo '<td class="text-center"><span class="badge text-bg-success">' . ($book['Available_Copies'] ?? 0) . '</span></td>';
                    echo '<td class="text-end">';
                    echo '<div class="btn-group" role="group">';
                    
                    echo '<button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editBookModal"
                            data-book-id="' . $book['book_id'] . '"
                            data-book-title="' . htmlspecialchars($book['book_title'], ENT_QUOTES) . '"
                            data-book-isbn="' . htmlspecialchars($book['book_isbn'], ENT_QUOTES) . '"
                            data-book-year="' . $book['book_publication_year'] . '"
                            data-book-publisher="' . htmlspecialchars($book['book_publisher'], ENT_QUOTES) . '"
                          >Edit</button>';
                    
                    echo '<button type="button" class="btn btn-sm btn-outline-danger" 
                            data-bs-toggle="modal" 
                            data-bs-target="#deleteBookModal"
                            data-book-id="' . $book['book_id'] . '"
                            data-book-title="' . htmlspecialchars($book['book_title'], ENT_QUOTES) . '"
                          >Delete</button>';
                }
                ?>
            </tbody>
          </table>
        </div>

        <hr class="my-4">

        <div class="row g-3">
          <div class="col-12 col-lg-6">
            <div class="border rounded p-3">
              <h6 class="mb-2">Assign Author to Book</h6>
              <p class="small-muted mb-3">Creates a row in <b>BookAuthors</b>.</p>
              <form method="POST" class="row g-2">
                <div class="col-12 col-md-6">
                  <select class="form-select" name="book_id" required>
                    <option value="">Select book</option>
                    <?php foreach($booksList as $b): ?>
                      <option value="<?= $b['book_id'] ?>"><?= htmlspecialchars($b['book_title']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-12 col-md-6">
                  <select class="form-select" name="author_id" required>
                    <option value="">Select author</option>
                    <?php foreach($authorsList as $a): ?>
                      <option value="<?= $a['author_id'] ?>">
                          <?= htmlspecialchars($a['author_firstname'] . ' ' . $a['author_lastname']) ?> 
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-12">
                  <button name="assign_author" class="btn btn-outline-primary w-100" type="submit">Assign</button>
                </div>
              </form>
              <div class="small-muted mt-2">Unique constraint prevents duplicate (book_id, author_id).</div>
            </div>
          </div>

          <div class="col-12 col-lg-6">
            <div class="border rounded p-3">
              <h6 class="mb-2">Assign Genre to Book</h6>
              <p class="small-muted mb-3">Creates a row in <b>BookGenre</b>.</p>
              <form method="POST" class="row g-2">
                <div class="col-12 col-md-6">
                  <select class="form-select" name="g_book_id" required>
                    <option value="">Select book</option>
                    <?php foreach($booksList as $b): ?>
                      <option value="<?= $b['book_id'] ?>"><?= htmlspecialchars($b['book_title']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-12 col-md-6">
                  <select class="form-select" name="g_genre_id" required>
                    <option value="">Select genre</option>
                    <?php foreach($genresList as $g): ?>
                      <option value="<?= $g['genre_id'] ?>">
                          <?= htmlspecialchars($g['genre_name']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-12">
                  <button name="assign_genre" class="btn btn-outline-primary w-100" type="submit">Assign</button>
                </div>
              </form>
              <div class="small-muted mt-2">Unique constraint prevents duplicate (genre_id, book_id).</div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</main>

<!----Edit Book Modal---->
<div class="modal fade" id="editBookModal" tabindex="-1" aria-labelledby="editBookModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editBookModalLabel">Edit Book Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <input type="hidden" name="book_id" id="edit_book_id">
          
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" name="book_title" id="edit_book_title" required>
          </div>
          <div class="mb-3">
            <label class="form-label">ISBN</label>
            <input type="text" class="form-control" name="book_isbn" id="edit_book_isbn">
          </div>
          <div class="mb-3">
            <label class="form-label">Publication Year</label>
            <input type="number" class="form-control" name="book_publication_year" id="edit_book_year">
          </div>
          <div class="mb-3">
            <label class="form-label">Publisher</label>
            <input type="text" class="form-control" name="book_publisher" id="edit_book_publisher">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="update_book" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!----Delete Book Modal---->
<div class="modal fade" id="deleteBookModal" tabindex="-1" aria-labelledby="deleteBookModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteBookModalLabel">Delete Book</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <p>Are you sure you want to delete <strong id="delete_book_title_display"></strong>?</p>
          <p class="text-danger small">This action cannot be undone.</p>
          
          <input type="hidden" name="book_id" id="delete_book_id">
          <input type="hidden" name="book_title" id="delete_book_title_input">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="delete_books" class="btn btn-danger">Delete Book</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../sweetalert/dist/sweetalert2.js"></script>

<script>
    const deleteModal = document.getElementById('deleteBookModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        
        const id = btn.getAttribute('data-book-id');
        const title = btn.getAttribute('data-book-title');

        document.getElementById('delete_book_id').value = id;
        document.getElementById('delete_book_title_input').value = title; 
        document.getElementById('delete_book_title_display').textContent = title; 
    });
</script>
<script>
  const editModal = document.getElementById('editBookModal');

  editModal.addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;
    if (!btn) return;

    document.getElementById('edit_book_id').value = btn.getAttribute('data-book-id') || '';
    document.getElementById('edit_book_title').value = btn.getAttribute('data-book-title') || '';
    document.getElementById('edit_book_isbn').value = btn.getAttribute('data-book-isbn') || '';
    document.getElementById('edit_book_year').value = btn.getAttribute('data-book-year') || '';
    document.getElementById('edit_book_publisher').value = btn.getAttribute('data-book-publisher') || '';
  });
</script>

<script>
  const actionStatus = <?php echo json_encode($actionStatus) ?>;
  const actionMessage = <?php echo json_encode($actionMessage) ?>;

  if(actionStatus === 'success'){
    Swal.fire({
      icon: 'success',
      title: 'Success',
      text: actionMessage,
      confirmButtonText: 'Ok'
    });
  }

  if(actionStatus === 'error'){
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: actionMessage,
      confirmButtonText: 'Ok'
    });
  }
</script>
</body>
</html>