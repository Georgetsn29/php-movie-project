<?php 
include 'includes/db.php';
include 'includes/header.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password']; // ახლა უკვე ფორმიდანაც შემოვა
    $username = $_POST['username'];
    $country = $_POST['country'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];
    $reg_date = date('Y-m-d');

    $errors = [];

    // 1. ელ. ფოსტის ვალიდაცია
    if (!preg_match('/^[^@]+@[^@\.]+\.[a-zA-Z]{2,}$/', $email)) {
        $errors[] = "ელ.ფოსტის ფორმატი არასწორია.";
    }

    // 2. პაროლის დამთხვევა
    if ($password !== $confirm_password) {
        $errors[] = "პაროლები არ ემთხვევა ერთმანეთს.";
    }

    // 3. პაროლის სიმძლავრის შემოწმება
    $strength = "სუსტი";
    if (preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]+$/', $password)) {
        $strength = "ძლიერი";
    } elseif (preg_match('/^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z\d]+$/', $password)) {
        $strength = "საშუალო";
    } elseif (preg_match('/^[a-zA-Z]+$/', $password)) {
        $strength = "სუსტი";
    } else {
        $errors[] = "პაროლი უნდა შეიცავდეს მხოლოდ ინგლისურ ასოებს და/ან რიცხვებს.";
    }

    // თუ შეცდომები არ არის, ვწერთ ბაზაში
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (first_name, last_name, email, password, reg_date, username, country, city, phone) 
                VALUES ('$first_name', '$last_name', '$email', '$hashed_password', '$reg_date', '$username', '$country', '$city', '$phone')";

        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert alert-success'>
                            <h3>🎉 რეგისტრაცია წარმატებით დასრულდა!</h3>
                            <p><strong>პაროლის სიმძლავრე:</strong> $strength</p>
                            <div class='reg-details'>
                                <p><strong>მომხმარებელი:</strong> $username</p>
                                <p><strong>ელ-ფოსტა:</strong> $email</p>
                            </div>
                        </div>";
        } else {
            $message = "<div class='alert alert-danger'>შეცდომა ბაზაში ჩაწერისას: " . $conn->error . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>" . implode("<br>", $errors) . "</div>";
    }
}
?>

<div class="form-wrapper">
    <h2>რეგისტრაცია</h2>
    <p class="form-subtitle">შექმენი ანგარიში და აღმოაჩინე ათასობით ფილმი</p>

    <?php echo $message; ?>

    <form action="" method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="first_name">სახელი</label>
                <input type="text" id="first_name" name="first_name" required placeholder="გიორგი">
            </div>
            <div class="form-group">
                <label for="last_name">გვარი</label>
                <input type="text" id="last_name" name="last_name" required placeholder="ტესტური">
            </div>
        </div>

        <div class="form-group">
            <label for="email">ელ-ფოსტა</label>
            <input type="email" id="email" name="email" required placeholder="example@gmail.com">
        </div>

        <div class="form-group">
            <label for="username">მომხმარებლის სახელი</label>
            <input type="text" id="username" name="username" required placeholder="user123">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="password">პაროლი</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>
            <div class="form-group">
                <label for="confirm_password">გაიმეორეთ პაროლი</label>
                <input type="password" id="confirm_password" name="confirm_password" required placeholder="••••••••">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="country">ქვეყანა</label>
                <input type="text" id="country" name="country" placeholder="საქართველო">
            </div>
            <div class="form-group">
                <label for="city">ქალაქი</label>
                <input type="text" id="city" name="city" placeholder="თბილისი">
            </div>
        </div>

        <div class="form-group">
            <label for="phone">ტელეფონი</label>
            <input type="text" id="phone" name="phone" placeholder="+995 5xx xx xx xx">
        </div>

        <button type="submit">რეგისტრაცია</button>
        
        <p class="form-redirect">უკვე გაქვს ანგარიში? <a href="login.php">შედი ავტორიზაციაზე</a></p>
    </form>
</div>