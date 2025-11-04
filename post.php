<?php
session_start();

include 'config.php';
include 'header.php';

$message = "";
$toastClass = "";
$user_id = $_SESSION['user_id'] ?? null;

// Handle form submissions (only if logged in)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user_id) {

    // CREATE
    if (isset($_POST['create_post'])) {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if ($title === '' || $content === '') {
            $message = "Title and content are required.";
            $toastClass = "bg-warning";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO posts (user_id, title, content) VALUES (:user_id, :title, :content)");
                $stmt->execute([':user_id' => $user_id, ':title' => $title, ':content' => $content]);
                $message = "Post created successfully.";
                $toastClass = "bg-success";
            } catch (PDOException $e) {
                $message = "Error creating post: " . htmlspecialchars($e->getMessage());
                $toastClass = "bg-danger";
            }
        }
    }

    // UPDATE
    if (isset($_POST['update_id'])) {
        $update_id = intval($_POST['update_id']);
        $update_title = trim($_POST['title'] ?? '');
        $update_content = trim($_POST['content'] ?? '');

        if ($update_title === '' || $update_content === '') {
            $message = "Title and content are required for update.";
            $toastClass = "bg-warning";
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE posts SET title = :title, content = :content WHERE id = :id AND user_id = :user_id");
                $stmt->execute([
                    ':title' => $update_title,
                    ':content' => $update_content,
                    ':id' => $update_id,
                    ':user_id' => $user_id
                ]);
                if ($stmt->rowCount() > 0) {
                    $message = "Post updated successfully.";
                    $toastClass = "bg-success";
                } else {
                    $message = "You can only update your own posts.";
                    $toastClass = "bg-warning";
                }
            } catch (PDOException $e) {
                $message = "Update error: " . htmlspecialchars($e->getMessage());
                $toastClass = "bg-danger";
            }
        }
    }

    // DELETE
    if (isset($_POST['delete_id'])) {
        $delete_id = intval($_POST['delete_id']);
        try {
            $stmt = $pdo->prepare("DELETE FROM posts WHERE id = :id AND user_id = :user_id");
            $stmt->execute([':id' => $delete_id, ':user_id' => $user_id]);
            if ($stmt->rowCount() > 0) {
                $message = "Post deleted successfully.";
                $toastClass = "bg-success";
            } else {
                $message = "You can only delete your own posts.";
                $toastClass = "bg-warning";
            }
        } catch (PDOException $e) {
            $message = "Delete error: " . htmlspecialchars($e->getMessage());
            $toastClass = "bg-danger";
        }
    }
}

// EDIT POST (only owner)
$edit_post = null;
if (isset($_GET['edit']) && $user_id) {
    $edit_id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id AND user_id = :user_id LIMIT 1");
    $stmt->execute([':id' => $edit_id, ':user_id' => $user_id]);
    $edit_post = $stmt->fetch(PDO::FETCH_ASSOC);
}

// FETCH ALL POSTS (everyone can see)
try {
    $stmt = $pdo->prepare("
        SELECT posts.id, posts.user_id, posts.title, posts.content, posts.created_at, posts.updated_at, users.name
        FROM posts
        LEFT JOIN users ON posts.user_id = users.id
        ORDER BY posts.created_at DESC
    ");
    $stmt->execute();
    $your_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $your_posts = [];
    $message = "Error fetching posts: " . htmlspecialchars($e->getMessage());
    $toastClass = "bg-danger";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Posts</title>
    <link rel="stylesheet" href="style/post.css">
</head>
<body>
<div class="form-container">
    <h1><?php echo $edit_post ? "Edit Post" : "Create Post"; ?></h1>

    <?php if ($message): ?>
        <div class="toast <?php echo $toastClass; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($user_id): ?>
        <form method="POST" action="post.php">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($edit_post['title'] ?? ''); ?>" required>

            <label for="content">Content</label>
            <textarea id="content" name="content" required><?php echo htmlspecialchars($edit_post['content'] ?? ''); ?></textarea>

            <?php if ($edit_post): ?>
                <input type="hidden" name="update_id" value="<?php echo $edit_post['id']; ?>">
                <button type="submit">Update Post</button>
                <a href="post.php" class="cancel-btn">Cancel</a>
            <?php else: ?>
                <button type="submit" name="create_post">Create Post</button>
            <?php endif; ?>
        </form>
    <?php else: ?>
        <p><a href="login.php">Log in</a> to create or edit posts.</p>
    <?php endif; ?>

    <hr>

    <h2>All Posts</h2>
    <?php if (count($your_posts) > 0): ?>
        <ul>
            <?php foreach ($your_posts as $p): ?>
                <li>
                    <strong><?php echo htmlspecialchars($p['title']); ?></strong><br>
                    <?php echo nl2br(htmlspecialchars($p['content'])); ?><br>
                    <small>By <?php echo htmlspecialchars($p['name'] ?? 'Unknown'); ?> on <?php echo htmlspecialchars($p['created_at']); ?></small><br>

                    <?php if ($user_id && $p['user_id'] == $user_id): ?>
                        <form method="POST" action="post.php" style="display:inline-block;">
                            <input type="hidden" name="delete_id" value="<?php echo $p['id']; ?>">
                            <button type="submit" onclick="return confirm('Delete this post?');">Delete</button>
                        </form>
                        <a href="post.php?edit=<?php echo $p['id']; ?>">Edit</a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No posts yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
