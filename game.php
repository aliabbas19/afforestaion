<?php
session_start();
require_once 'db.php'; // يحتوي على الاتصال بقاعدة البيانات

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// استرجاع عدد قطرات الماء الخاصة بالمستخدم
$stmt = $conn->prepare("SELECT water_drops FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_water_drops = $stmt->fetchColumn();

// التحقق من زيادة القطرات يوميًا (بشكل مبسط)
$last_login = $_SESSION['last_login'] ?? null;
$today = date('Y-m-d');
if ($last_login !== $today) {
    $conn->prepare("UPDATE users SET water_drops = water_drops + 10 WHERE id = ?")->execute([$user_id]);
    $_SESSION['last_login'] = $today;
    $user_water_drops += 10;
}

// استرجاع المنشورات
$posts_stmt = $conn->query("
    SELECT game_posts.*, users.full_name, users.avatar_path,
        (SELECT COUNT(*) FROM game_likes WHERE game_likes.post_id = game_posts.id) AS like_count,
        (SELECT COUNT(*) FROM game_comments WHERE game_comments.post_id = game_posts.id) AS comment_count
    FROM game_posts
    JOIN users ON users.id = game_posts.user_id
    ORDER BY game_posts.created_at DESC
");
$posts = $posts_stmt->fetchAll(PDO::FETCH_ASSOC);

// استرجاع أعلى 3 منشورات هذا الأسبوع
$top_stmt = $conn->query("
    SELECT game_posts.id, users.full_name, users.avatar_path,
           COUNT(game_likes.id) * 10 AS total_drops
    FROM game_posts
    JOIN users ON users.id = game_posts.user_id
    LEFT JOIN game_likes ON game_likes.post_id = game_posts.id
    WHERE game_posts.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY game_posts.id
    ORDER BY total_drops DESC
    LIMIT 3
");
$top_posts = $top_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>يلا نزرع</title>
    <link rel="stylesheet" href="css/style.css"> <!-- Link to the CSS file -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=nature_people" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=nature_people" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Allan:wght@400;700&family=Charmonman:wght@400;700&family=Fuggles&family=Pacifico&display=swap" rel="stylesheet">
 

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link id="theme-style" rel="stylesheet" href="css/light.css"> <!-- Default to light mode -->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Allan:wght@400;700&family=Amiri:ital,wght@0,400;0,700;1,400;1,700&family=Aref+Ruqaa:wght@400;700&family=Charmonman:wght@400;700&family=Fuggles&family=Lalezar&family=Pacifico&display=swap" rel="stylesheet">
    <style>
        .user-water-drop { font-weight: bold; margin-bottom: 15px; }
        .comment { margin: 5px 0; border-bottom: 1px solid #ccc; }
        .comment-input-area { margin-top: 10px; }
        .top-water-drop-content { display: flex; align-items: center; }
        .top-water-drop-content img { width: 30px; height: 30px; border-radius: 50%; margin-left: 5px; }
    </style>
</head>

<body>

<header class="headerr" dir='rtl' lang='ar'>
    <div class="logo-and-name">
        <div class="logo">
            <a href="homepage.php"><img src="photos/trees.png" alt="يلا نزرع Logo"></a>
        </div>
        <div>
            <a href="homepage.php" class="site-name">يلا نزرع</a>
        </div>
    </div>

    <div class="bar">
        <nav class="navbar">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="#">مُساهمة المجتمع</a>
                    <ul class="dropdown">
                        <li><a href="donations.php">التّبرعات</a></li>
                        <li><a href="volunteers.php">التّطوّع</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="#">المُجتمع</a>
                    <ul class="dropdown">
                        <li><a href="game.php">اللّعبة</a></li>
                        <li><a href="#about-us">مَن نحن !؟</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="#">حملات التّشجير</a>
                    <ul class="dropdown">
                        <li><a href="mapy.html">الخريطة</a></li>
                        <li><a href="currentcampaign.php">الحملات الحاليّة</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>

    <div class="auth-buttons">
        <div class="search-container">
            <input type="text" class="search-box" placeholder="ابحث هنا...">
            <button class="search-button"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>

        <?php if (isset($_SESSION['user_id'])): ?>
            <form method="POST" action="logout.php">
                <button class="sign-up-button-bar" type="submit">تسجيل الخروج</button>
            </form>
        <?php else: ?>
            <a href="login.php"><button class="sign-up-button-bar">تسجيل الدخول</button></a>
        <?php endif; ?>
    </div>

    <div class="stting-icon" id="setting-icon">
        <i class="fa-solid fa-ellipsis-vertical setting-icon" style="color: black; font-size: 44px;"></i>
    </div>
</header>

<div id="sidebar" class="sidebar" dir='rtl' lang='ar'>
    <ul>
        <div class="useraccount">
            <i class="fa-solid fa-user-gear" style="color: black; font-size: 24px; cursor: pointer;">
                <a href="profile.php" class="ps">الحساب</a>
            </i>
        </div>
        <hr>
        <li><a href="#">الإشعارات</a></li>
    </ul>

    <div class="mode-icons">
        <i id="dark-mode-icon" class="fa-regular fa-moon" style="color: black; font-size: 24px; cursor: pointer;" title="الوضع الليلي"></i>
        <i id="light-mode-icon" class="fa-solid fa-sun-plant-wilt" style="color: black; font-size: 24px; cursor: pointer; display: none;" title="الوضع الفاتح"></i>
    </div>
</div>
    <section class="game-page-section" dir='rtl' lang='ar'>
        <div class="center">

        <form action="upload_post.php" method="POST" enctype="multipart/form-data" class="post-game-form">
            <label for="choose-game-image" class="choose-game-image-label">
                <i class="fas fa-upload"></i> اختر صورة:
            </label>
            <input type="file" id="choose-game-image" name="image" required style="display:none;">
            <div class="description-with-button">  <!-- Container for input + button -->
                <input type="text" name="description" placeholder="وصف الصورة..." required>
                <button type="submit" class="post-game-button" title="نشر">
                    <i class="fas fa-paper-plane"></i><span class="visually-hidden">نشر</span>
                </button>
            </div>
        </form>

            <div class="games-box">
                <?php foreach ($posts as $post): ?>
                    <div class="game-box" id="post-<?= $post['id'] ?>">
                        <div class="game-content">
                            <img src="<?= $post['image_path'] ?>" class="game-image" alt="post">
                            <p class="game-description"><?= htmlspecialchars($post['description']) ?></p>
                        </div>
                        <div class="game-like">
                            <button type="button" class="likes" onclick="likePost(<?= $post['id'] ?>)">
                                <i class="fa-solid fa-droplet"></i> <span class="like-count"><?= $post['like_count'] * 10 ?></span>
                            </button>
                        </div>

                        <div class="like-message" style="margin-top: 8px; color: #6dbe47;"></div>

                        <div class="game-comment-form">
                            <form action="add_comment.php" method="POST">
                                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                                <input type="text" name="comment" placeholder="أضف تعليقك..." required>
                                <button type="submit" class="post-game-button" title="نشر">
                                    <i class="fas fa-paper-plane"></i><span class="visually-hidden">نشر</span>
                                </button>
                            </form>
                        </div>
                        <div class="game-comments">
                            <strong>التعليقات (<?= $post['comment_count'] ?>)</strong><br>
                            <?php
                            $comment_stmt = $conn->prepare("
                                SELECT comment, users.full_name FROM game_comments
                                JOIN users ON users.id = game_comments.user_id
                                WHERE post_id = ?
                                ORDER BY commented_at DESC
                            ");
                            $comment_stmt->execute([$post['id']]);
                            foreach ($comment_stmt->fetchAll() as $comment): ?>
                                <div class="comment"><?= htmlspecialchars($comment['full_name']) ?>: <?= htmlspecialchars($comment['comment']) ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="right-side">

        <div class="user-water-drop">
                قطرات الماء: <?= $user_water_drops ?><i class="fa-solid fa-droplet" class="ae"></i>
        </div>

            <div class="topwaterdropbox">
                    <h3>أعلى نقاط المياه هذا الأسبوع</h3>
                    <?php foreach ($top_posts as $top): ?>
                        <div class="top-water-drop">
                            <div class="top-water-drop-content">
                                <img src="<?= $top['avatar_path'] ?>" alt="user">
                                <a href="#post-<?= $top['id'] ?>"><?= htmlspecialchars($top['full_name']) ?></a>
                            </div>
                            <span><?= $top['total_drops'] ?> قطرات</span><i class="fa-solid fa-droplet" class="ae"></i>
                        </div>
                    <?php endforeach; ?>
            </div>
        </div>
    </section>

    <script>
        async function likePost(postId) {
            const postBox = document.getElementById(`post-${postId}`);
            const likeCountEl = postBox.querySelector('.like-count');
            const messageEl = postBox.querySelector('.like-message');
            const likeBtn = postBox.querySelector('.likes');

            likeBtn.disabled = true; // disable button to prevent double click
            messageEl.textContent = ''; // clear previous message

            try {
                const response = await fetch('like_post.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `post_id=${postId}`
                });

                const data = await response.json();

                if (data.success) {
                    // Update like count
                    likeCountEl.textContent = data.new_likes;

                    // Update user water drops display globally
                    const waterDropsEl = document.querySelector('.user-water-drop');
                    if (waterDropsEl && data.user_drops !== undefined) {
                        waterDropsEl.textContent = `قطرات الماء: ${data.user_drops}`;
                    }

                    // Show success message (green color)
                    messageEl.style.color = 'green';
                    messageEl.textContent = 'تم تسجيل إعجابك بنجاح!';
                } else {
                    // Show error message (red color)
                    messageEl.style.color = '#6dbe47';
                    messageEl.textContent = data.message;
                }

            } catch (error) {
                console.error('Error:', error);
                messageEl.style.color = 'red';
                messageEl.textContent = 'حدث خطأ في الاتصال بالخادم.';
            } finally {
                likeBtn.disabled = false;
            }
        }

</script>


    <section class="about-us-section" id="about-us" dir="rtl" lang="ar">
            <h2>عنّا</h2>
        
            <div class="about-content">
                <div class="about-item">
                    <h3>مهمّتنا</h3>
                    <p>مهمتنا هي جعل العالم مكانًا أكثر اخضرارًا من خلال الممارسات المستدامة والمشاركة المجتمعية.</p>
                </div>
        
                <div class="about-item">
                    <h3>تعرّف أكثر على فريقنا</h3>
                    <p>فريقنا ملتزم بتعزيز المبادرات الخضراء وتشجيع المشاركة المجتمعية.</p>
                </div>
        
                <div class="about-item">
                    <h3>ابقَ على اطلاع بأخبارنا</h3>
                    <p>اتصل بنا لأي استفسارات أو للبقاء على اطلاع بأحدث أخبارنا.</p>
                </div>
        
                <div class="about-item">
                    <h3>تابعنا عبر وسائل التواصل الاجتماعي</h3>
                    <ul>
                        <li><a href="https://www.facebook.com" target="_blank">فيسبوك</a></li>
                        <li><a href="https://twitter.com" target="_blank">تويتر</a></li>
                        <li><a href="https://www.linkedin.com" target="_blank">لينكد إن</a></li>
                        <li><a href="https://www.instagram.com" target="_blank">إنستغرام</a></li>
                    </ul>
                </div>
        
                <div class="about-item">
                    <h3>الدمج</h3>
                    <ul>
                        <li><a href="#">المنتج</a></li>
                        <li><a href="#">التطوّع</a></li>
                        <li><a href="#">التسعير</a></li>
                    </ul>
                </div>
        
                <div class="about-item">
                    <h3>الشؤون القانونية</h3>
                    <ul>
                        <li><a href="#">سياسة الخصوصية</a></li>
                        <li><a href="#">شروط الخدمة</a></li>
                    </ul>
                </div>
            </div>
        </section>

    <footer>
        <p>&copy; 2025 يلا نزرع</p>
    </footer>

    <script src="js/scriptdarklightmode.js"></script>
    <script src="js/scriptsidebar.js"></script>
    <script src="js/scripthomepagescroll.js"></script>

    </body>
</html>