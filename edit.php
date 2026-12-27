<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/blade.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, DurationWeeks, LevelID, ThumbnailFile
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    exit('Record not found.');
}

$errors = [];
$title = $course['Title'];
$description = $course['Description'] ?? '';
$durationWeeks = (int) $course['DurationWeeks'];
$levelId = (int) $course['LevelID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $durationWeeks = filter_var($_POST['duration_weeks'] ?? '', FILTER_VALIDATE_INT);
    $levelId = filter_var($_POST['level_id'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if (mb_strlen($description) > 255) {
        $errors[] = 'Description must be 255 characters or fewer.';
    }
    if ($durationWeeks === false || $durationWeeks < 1) {
        $errors[] = 'Duration must be a whole number of weeks (at least 1).';
    }
    if ($levelId === false || $levelId < 1) {
        $errors[] = 'Please choose a valid course level.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM CourseLevel WHERE LevelID = :id');
        $check->execute(['id' => $levelId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course level.';
        }
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET Title = :title, Description = :description, DurationWeeks = :duration,
                     LevelID = :level, ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description !== '' ? $description : null,
                'duration' => $durationWeeks,
                'level' => $levelId,
                'thumbnail' => $thumbnailFile,
                'id' => $id,
            ]);

            if ($thumbnailFile !== null && !empty($course['ThumbnailFile'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($course['ThumbnailFile']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$levels = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID')->fetchAll();

echo $blade->run('edit', [
    'errors'        => $errors,
    'title'         => $title,
    'description'   => $description,
    'durationWeeks' => $durationWeeks,
    'levelId'       => $levelId,
    'levels'        => $levels,
]);
