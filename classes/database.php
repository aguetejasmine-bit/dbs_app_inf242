<?php

class database{

    function opencon(): PDO{
        return new PDO("mysql:host=localhost; dbname=aguete_librarysystem", username: "root", password: "");

    }
    function insertUser($email, $password_hash, $is_active, $member_since){
        $con = $this->opencon();
        try{
            $con->beginTransaction();
            $stmt = $con->prepare("INSERT INTO Users(username, user_password_hash, is_active) VALUES(?,?,?) ");
            $stmt->execute([$email, $password_hash, $is_active ]);
            $user_id = $con->lastInsertId();
            $con->commit();
            return $user_id;

        }catch(PDOException $e){
            if($con->inTransaction()){
                $con->rollBack();
            }
            throw $e;
        }     
    }
    function insertBorrower($firstname, $lastname, $email, $phone_number, $member_since, $is_active){
        $con = $this->opencon();
        try{
            $con->beginTransaction();
            $stmt = $con->prepare("INSERT INTO borrowers(borrower_firstname, borrower_lastname, borrower_email, borrower_phone_number, borrower_member_since, is_active) VALUES(?,?,?,?,?,?) ");
            $stmt->execute([$firstname, $lastname, $email, $phone_number, $member_since, $is_active ]);
            $borrower_id = $con->lastInsertId();
            $con->commit();
            return $borrower_id;

        } catch(PDOException $e){
            if($con->inTransaction()){
                $con->rollBack();
            }
            throw $e;
        }
    }

    function insertBorrowerUser($user_id, $borrower_id){
        $con = $this->opencon();
    try{
       $con->beginTransaction();
        $stmt = $con->prepare("INSERT INTO borroweruser(user_id, borrower_id) VALUES(?,?)");
        $stmt->execute([$user_id, $borrower_id ]);
       $borroweruser_id = $con->lastInsertId();
       $con->commit();
       return $borroweruser_id;
       } 
    catch(PDOException $e){
       if($con->inTransaction()){
           $con->rollBack();
       }
       throw $e;
    }
    }

    function insertBorrowerAddress($borrower_id,$ba_house_number,$ba_street,$ba_barangay,$ba_city,$ba_province,$ba_postal_code,$is_primary){
            $con = $this->opencon();
    try{
        $con->beginTransaction();
            $stmt = $con->prepare(query: "INSERT INTO borroweraddress(borrower_id,ba_house_number,ba_street,ba_barangay,ba_city,ba_province, ba_postal_code,is_primary) VALUES(?,?,?,?,?,?,?,?)");
            $stmt->execute(params: [$borrower_id,$ba_house_number,$ba_street,$ba_barangay,$ba_city,$ba_province,$ba_postal_code,$is_primary ]);
        $ba_id = $con->lastInsertId();
        $con->commit();
        return true;
        } 
    catch(PDOException $e){ 
        if($con->inTransaction()){
            $con->rollBack();
        }
        throw $e;
    }
    }

    function insertbook($book_title,$book_isbn,$book_publication_year,$book_edition,$book_publisher){
        $con = $this->opencon();
    try{
        $con->beginTransaction();
        $stmt = $con->prepare("INSERT INTO books(book_title,book_isbn,book_publication_year,book_edition,book_publisher) 
        VALUES(?,?,?,?,? )");
        $stmt->execute( [$book_title,$book_isbn,$book_publication_year,$book_edition,$book_publisher]);
        $book_id = $con->lastInsertId();
        $con->commit();
        return true;
        } 
    catch(PDOException $e){ 
        if($con->inTransaction()){
            $con->rollBack();
        }
        throw $e;
    }
    }
              
    function viewborrowers(){
        $con = $this->opencon();
        return $con->query("SELECT * FROM borrowers")->fetchAll();
    }

    function viewbooks() {
    $con = $this->opencon();
    return $con->query("SELECT 
            books.book_id, 
            books.book_title, 
            books.book_isbn, 
            books.book_publication_year, 
            books.book_publisher,
            COUNT(bookcopy.copy_id) AS Copies,
            SUM(bookcopy.status = 'AVAILABLE') AS Available_Copies
        FROM books
        LEFT JOIN bookcopy ON books.book_id = bookcopy.book_id
        GROUP BY books.book_id")->fetchAll(PDO::FETCH_ASSOC);
    }

    function viewAuthors() {
    $con = $this->opencon();
    return $con->query("SELECT * FROM authors")->fetchAll(PDO::FETCH_ASSOC);
    }

    function viewGenres() {
    $con = $this->opencon();
    return $con->query("SELECT * FROM genre ORDER BY genre_id ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    function insertBookCopy($book_id, $status) {
        $con = $this->opencon();
        $stmt = $con->prepare("INSERT INTO bookcopy(book_id, status) 
        VALUES(?, ?)");
        return $stmt->execute([$book_id, $status]);
    }

    function insertBookAuthor($book_id, $author_id) {
    $con = $this->opencon();
    $check = $con->prepare("SELECT * FROM bookauthors WHERE book_id = ? AND author_id = ?");
    $check->execute([$book_id, $author_id]);

    if ($check->rowCount() > 0) {
        throw new Exception("This author is already assigned to this book.");
    }
    $stmt = $con->prepare("INSERT INTO bookauthors(book_id, author_id) VALUES(?, ?)");
    return $stmt->execute([$book_id, $author_id]);
    }

    function insertBookGenre($book_id, $genre_id) {
    $con = $this->opencon();
    $check = $con->prepare("SELECT * FROM bookgenre WHERE book_id = ? AND genre_id = ?");
    $check->execute([$book_id, $genre_id]);
    
    if ($check->rowCount() > 0) {
        throw new Exception("This genre is already assigned to this book.");
    }

    $stmt = $con->prepare("INSERT INTO bookgenre(book_id, genre_id) VALUES(?, ?)");
    return $stmt->execute([$book_id, $genre_id]);
}

    function updateBook($book_id, $title, $isbn, $year, $publisher) {
        $con = $this->opencon();

        try {
            $con->beginTransaction();
            $stmt = $con->prepare("
                UPDATE Books
                SET book_title = ?,
                    book_isbn = ?,
                    book_publication_year = ?,
                    book_publisher = ?
                WHERE book_id = ?
            ");
            $stmt->execute([$title, $isbn, $year, $publisher, $book_id]);
            $con->commit();
            return true; 
        } catch (PDOException $e) {
            if ($con->inTransaction()) {
                $con->rollBack();
            }
            throw $e;
        }
    }

    function viewloans() {
        $con = $this->opencon();
        return $con->query("SELECT 
        loan.loan_id,
        borrowers.borrower_firstname,
        borrowers.borrower_lastname,
        loan.loan_status,
        DATE(loan.loan_date) AS loan_date,
        users.username
    FROM 
        loan
    INNER JOIN borrowers ON loan.borrower_id = borrowers.borrower_id
    INNER JOIN users ON loan.user_id = users.user_id
    ORDER BY loan.loan_id, loan.loan_date DESC")->fetchAll();
    }

    function countBook() {
    $con = $this->opencon();
    return $con->query("SELECT COUNT(*) AS total_books FROM Books")->fetchColumn();
    }

    function countAuthors(){
    $con = $this->opencon();
    return $con->query("SELECT COUNT(*) AS total_authors FROM Authors")->fetchColumn();
    }

    function countGenres(){
    $con = $this->opencon();
    return $con->query("SELECT COUNT(*) AS total_genres FROM Genre")->fetchColumn();
    }

    function countAvailBook() {
    $con = $this->opencon();
    return $con->query("SELECT SUM(status = 'AVAILABLE') AS Total_Books FROM BookCopy")->fetchColumn();
    }

    function insertAuthor($firstname, $lastname, $birthYear, $nationality){
        $con = $this->opencon();
    try{
        $con->beginTransaction();
        $stmt = $con->prepare("INSERT INTO authors(author_firstname, author_lastname, author_birth_year, author_nationality) 
        VALUES(?,?,?,?)");
        $stmt->execute( [$firstname, $lastname, $birthYear, $nationality]);
        $authors_id = $con->lastInsertId();
        $con->commit();
        return true;
        } 
    catch(PDOException $e){ 
        if($con->inTransaction()){
            $con->rollBack();
        }
        throw $e;
    }    
    }

    function insertGenre($genreName){
        $con = $this->opencon();
    try{
        $con->beginTransaction();
        $stmt = $con->prepare("INSERT INTO genre(genre_name) 
        VALUES(?)");
        $stmt->execute( [$genreName]);
        $genre_id = $con->lastInsertId();
        $con->commit();
        return true;
        } 
    catch(PDOException $e){ 
        if($con->inTransaction()){
            $con->rollBack();
        }
        throw $e;
    }    
    }

    function deletebooks($book_id) {
    $con = $this->opencon();
        try {
            $con->beginTransaction();
            $stmtCopies = $con->prepare("DELETE FROM BookCopy WHERE book_id = ?");
            $stmtCopies->execute([$book_id]);

            $stmt1 = $con->prepare("DELETE FROM bookauthors WHERE book_id = ?");
            $stmt1->execute([$book_id]);

            $stmt2 = $con->prepare("DELETE FROM bookgenre WHERE book_id = ?");
            $stmt2->execute([$book_id]);

            $stmt3 = $con->prepare("DELETE FROM books WHERE book_id = ?");
            $stmt3->execute([$book_id]);

            $con->commit();
            return true;
        } catch (PDOException $e) {
            if ($con->inTransaction()) {
                $con->rollBack();
            }
            throw $e;
        }
    }

    function deleteAuthor($author_id) {
        $con = $this->opencon();
        try {
            $con->beginTransaction();

            $stmt1 = $con->prepare("DELETE FROM bookauthors WHERE author_id = ?");
            $stmt1->execute([$author_id]);

            $stmt2 = $con->prepare("DELETE FROM authors WHERE author_id = ?");
            $stmt2->execute([$author_id]);

            $con->commit();
            return true;
        } catch (PDOException $e) {
            if ($con->inTransaction()) $con->rollBack();
            throw $e;
        }
    }

    function deleteGenre($genre_id) {
        $con = $this->opencon();
        try {
            $con->beginTransaction();
            $stmt1 = $con->prepare("DELETE FROM bookgenre WHERE genre_id = ?");
            $stmt1->execute([$genre_id]);

            $stmt2 = $con->prepare("DELETE FROM genre WHERE genre_id = ?");
            $stmt2->execute([$genre_id]);

            $con->commit();
            return true;
        } catch (PDOException $e) {
            if ($con->inTransaction()) $con->rollBack();
            throw $e;
        }
    }

    function getActiveBorrowers(){
        $con = $this->opencon();
        return $con->query("SELECT borrower_id, 
        CONCAT(borrower_firstname, ' ', borrower_lastname) AS borrower_name 
        FROM borrowers 
        WHERE is_active = 1 
        ORDER BY borrower_name")->fetchAll();
    }

    function getAvailableCopies(){
        $con = $this->opencon();
        return $con->query("SELECT
            bookcopy.copy_id,
            books.book_id,
            books.book_title,
            bookcopy.STATUS
        FROM
            bookcopy
        JOIN books ON bookcopy.book_id = books.book_id
        WHERE bookcopy.STATUS = 'AVAILABLE'
        ORDER BY books.book_title, bookcopy.copy_id")->fetchAll();
    }

    function createLoanWithItems($borrower_id, 
        $processed_by_user_id, 
        $copy_ids, 
        $li_duedate, 
        $condition_out){
        $con = $this->opencon();

        try {
            $con->beginTransaction();

            $insertLoanStmt = $con->prepare("INSERT INTO Loan (borrower_id, processed_by_user_id, loan_status, loan_date)
            VALUES (?, ?, 'OPEN', NOW()) ");

        $insertLoanStmt->execute([$borrower_id, $processed_by_user_id]);
        $loan_id = $con->lastInsertId();

        $checkCopyStmt = $con->prepare("SELECT status FROM BookCopy WHERE copy_id = ?");

        $activeLoanStmt = $con->prepare("
            SELECT COUNT(*) as active_count FROM LoanItem
            JOIN Loan ON LoanItem.loan_id = Loan.loan_id
            WHERE LoanItem.copy_id = ?
            AND LoanItem.li_returned_at IS NULL
            AND Loan.loan_status = 'OPEN'
        ");

        $insertLoanItemStmt = $con->prepare("INSERT INTO LoanItem (loan_id, copy_id, li_duedate, condition_out) 
        VALUES (?,?,?,?)
        ");

        $updateCopyStmt = $con->prepare("UPDATE BookCopy SET status = 'ON_LOAN' WHERE copy_id = ?");

        foreach ($copy_ids as $copy_id) {
            $checkCopyStmt->execute([$copy_id]);
            $copyStatus = $checkCopyStmt->fetch();

            if (!$copyStatus) {
                throw new Exception("Copy ID $copy_id does not exist.");
            }

            if ($copyStatus['status'] !== 'AVAILABLE') {
                throw new Exception("Copy ID $copy_id is not available.");
            }

            $activeLoanStmt->execute([$copy_id]);
            $activeLoan = $activeLoanStmt->fetch();

            if ($activeLoan['active_count'] > 0) {
                throw new Exception("Copy already on active loan.");
            }

            $insertLoanItemStmt->execute([$loan_id, $copy_id, $li_duedate, $condition_out]);
            $updateCopyStmt->execute([$copy_id]);
        }

        $con->commit();
        return $loan_id;

        } catch (Exception $e) {
            if ($con->inTransaction()) {
                $con->rollBack();
            }
            throw $e;
        }
    }
}


    
         
 ?>