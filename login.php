<?php 
include 'includes/db.php';
include 'includes/header.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ვეძებთ მომხმარებელს ბაზაში იუზერნეიმით ან ელ-ფოსტით
    $sql = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // ვამოწმებთ ჰეშირებულ პაროლს
        if (password_verify($password, $row['password'])) {
            $message = "<div class='alert alert-success'>
                            <h3>🎉 ავტორიზაცია წარმატებულია!</h3>
                            <p>მოგესალმებით, " . $row['first_name'] . " " . $row['last_name'] . "!</p>
                        </div>";
        } else {
            $message = "<div class='alert alert-danger'>შეცდომა: პაროლი არასწორია.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>შეცდომა: მომხმარებელი მსგავსი მონაცემებით არ მოიძებნა.</div>";
    }
}
?>

<div class="form-wrapper">
    <h2>ავტორიზაცია</h2>
    <p class="form-subtitle">შედი შენს ანგარიშში კონტენტზე წვდომისთვის</p>

    <?php echo $message; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label for="username">მომხმარებლის სახელი ან Email</label>
            <input type="text" id="username" name="username" required placeholder="ჩაწერეთ იუზერნეიმი ან იმეილი">
        </div>

        <div class="form-group">
            <label for="password">პაროლი</label>
            <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>

        <button type="submit">შესვლა</button>
        
        <p class="form-redirect">ჯერ არ გაქვს ანგარიში? <a href="register.php">დარეგისტრირდი</a></p>
    </form>
</div>

<?php include 'includes/footer.php'; ?>