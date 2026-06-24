<?php 
include 'includes/db.php';
include 'includes/header.php'; 

// ვიღებთ ID-ს URL-იდან (მაგალითად: ?id=3)
$movie_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// ავტომატურად ვქმნით ცხრილს და ვამატებთ ფილმს, თუ არ არსებობს
$setup_sql = "
CREATE TABLE IF NOT EXISTS `movies` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `genre` VARCHAR(100),
  `year` INT,
  `rating` DECIMAL(3,1),
  `poster` TEXT,
  `description` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";
$conn->query($setup_sql);

// ვამოწმებთ, არის თუ არა უკვე ჩაწერილი Inception
$check_movie = $conn->query("SELECT id FROM movies WHERE id = 3");
if ($check_movie && $check_movie->num_rows == 0) {
    $insert_sql = "INSERT INTO `movies` (`id`, `title`, `genre`, `year`, `rating`, `poster`, `description`) 
    VALUES (3, 'დასაწყისი (Inception)', 'ექშენი / დეტექტივი', 2010, 9.0, 'https://images.unsplash.com/photo-1478760329108-5c3ed9d495a0?q=80&w=600', 'დომ კობი არის ნიჭიერი ქურდი, აბსოლუტური საუკეთესო ექსტრაქციის საშიშ ხელოვნებაში...')";
    $conn->query($insert_sql);
}

// ვეძებთ ფილმს ბაზაში
$sql = "SELECT * FROM movies WHERE id = $movie_id";
$result = $conn->query($sql);

// თუ ფილმი ბაზაში მოიძებნა
if ($result && $result->num_rows > 0) {
    $movie = $result->fetch_assoc();
} else {
    // დემო ვერსიისთვის, თუ ბაზაში ჯერ არ გაქვს ფილმები ჩაყრილი, 
    // ხელით შევქმნათ ობიექტი, რომ id=3-ზე საიტი არ გაფუჭდეს და ვიზუალი დავინახოთ
    if ($movie_id == 3) {
        $movie = [
            'title' => 'დასაწყისი (Inception)',
            'genre' => 'ექშენი / დეტექტივი',
            'year' => '2010',
            'rating' => '9.0',
            'poster' => 'https://images.unsplash.com/photo-1478760329108-5c3ed9d495a0?q=80&w=600',
            'description' => 'დომ კობი არის ნიჭიერი ქურდი, აბსოლუტური საუკეთესო ექსტრაქციის საშიშ ხელოვნებაში: ქვეცნობიერის სიღრმედან ფასდაუდებელი საიდუმლოებების მოპარვა სიზმრის მდგომარეობაში, როდესაც გონება ყველაზე დაუცველია. კობის იშვიათმა შესაძლებლობებმა მას გლობალური ჯაშუშობის სამყაროში სასურველი მოთამაშე გახადა, მაგრამ ამავე დროს საერთაშორისო გაქცეულად აქცია.'
        ];
    } else {
        $movie = null;
    }
}
?>

<div class="movie-details-wrapper">
    <?php if ($movie): ?>
        <div class="movie-details-container">
            <div class="details-poster">
                <img src="<?php echo $movie['poster']; ?>" alt="<?php echo $movie['title']; ?>">
                <div class="details-rating">⭐ <?php echo $movie['rating']; ?>/10</div>
            </div>

            <div class="details-info">
                <h1><?php echo $movie['title']; ?></h1>
                <div class="movie-meta">
                    <span class="meta-year">📅 <?php echo $movie['year']; ?></span>
                    <span class="meta-genre">🎬 <?php echo $movie['genre']; ?></span>
                </div>
                
                <p class="movie-description">
                    <?php echo $movie['description']; ?>
                </p>

                <button class="btn-play">▶ ფილმის ყურება</button>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-danger" style="margin: 40px auto;">
            <h3>⚠️ ფილმი ვერ მოიძებნა!</h3>
            <p>სამწუხაროდ, მოთხოვნილი ფილმი ჩვენს ბაზაში არ არსებობს.</p>
            <a href="index.php" style="color: #ffcc00; text-decoration: none; font-weight: bold; display: inline-block; margin-top: 10px;">🏠 მთავარზე დაბრუნება</a>
        </div>
    <?php endif; ?>
</div>



<?php include 'includes/footer.php'; ?>