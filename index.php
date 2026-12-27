<?php
  require __DIR__ . '/session_config.php';
  require __DIR__ . '/connect.php';
  require __DIR__ . '/functions.php';
  require __DIR__ . '/blade.php';

  
  $q = trim($_GET['q'] ?? '');
  $levelFilter = filter_var($_GET['level'] ?? '', FILTER_VALIDATE_INT);
  $levelFilter = ($levelFilter !== false && $levelFilter >= 1) ? $levelFilter : null;

  $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
  $page = ($page !== false && $page >= 1) ? $page : 1;
  $perPage = 3; // Shows 3 courses per page so you can easily test pagination

 
  $where = [];
  $params = [];

  if ($q !== '') {
      $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
      $where[] = '(c.Title LIKE :qTitle OR c.Description LIKE :qDesc)';
      $params['qTitle'] = '%' . $escaped . '%';
      $params['qDesc']  = '%' . $escaped . '%';
  }

  if ($levelFilter !== null) {
      $where[] = 'c.LevelID = :level';
      $params['level'] = $levelFilter;
  }

  $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

  // count total matching courses for pagination
  $countSql = "SELECT COUNT(*) FROM Course c $whereSql";
  $countStmt = $pdo->prepare($countSql);
  $countStmt->execute($params);
  $totalRows = (int) $countStmt->fetchColumn();
  $totalPages = max(1, (int) ceil($totalRows / $perPage));
  if ($page > $totalPages) {
      $page = $totalPages;
  }
  $offset = ($page - 1) * $perPage;

  $sql = "SELECT c.CourseID, c.Title, c.Description, c.ImageURL, c.ImageAlt,
                 c.DurationWeeks, c.ThumbnailFile, cl.LevelName
          FROM Course c
          INNER JOIN CourseLevel cl ON c.LevelID = cl.LevelID
          $whereSql
          ORDER BY c.CourseID DESC
          LIMIT :limit OFFSET :offset";

  $stmt = $pdo->prepare($sql);
  foreach ($params as $key => $val) {
      $stmt->bindValue(':' . $key, $val);
  }
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();
  $featuredCourses = $stmt->fetchAll();

  // Fetch all levels for the filter dropdown
  $levels = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID')->fetchAll();

  // Keep Beginner Courses & Course at a Glance working from the database
  $beginnerStmt = $pdo->prepare(
    'SELECT c.CourseID, c.Title, c.Description, c.ImageURL, c.ImageAlt,
            c.DurationWeeks, c.ThumbnailFile, cl.LevelName
     FROM Course c
     INNER JOIN CourseLevel cl ON c.LevelID = cl.LevelID
     WHERE cl.LevelName = :level
     ORDER BY c.CourseID DESC'
  );
  $beginnerStmt->execute(['level' => 'Beginner']);
  $beginnerCourses = $beginnerStmt->fetchAll();

  $allCoursesStmt = $pdo->query('SELECT Title, DurationWeeks FROM Course ORDER BY CourseID DESC');
  $allCourses = $allCoursesStmt->fetchAll();
  $courseSummaries = getCourseSummaries($allCourses);
  $totalWeeks      = getTotalWeeks($allCourses);



  function pageUrl($targetPage, $q, $levelFilter) {
      $query = ['page' => $targetPage];
      if ($q !== '') {
          $query['q'] = $q;
      }
      if ($levelFilter !== null) {
          $query['level'] = $levelFilter;
      }
      return 'index.php?' . http_build_query($query) . '#courses';
  }
echo $blade->run('index', [
    'q'               => $q,
    'levelFilter'     => $levelFilter,
    'levels'          => $levels,
    'featuredCourses' => $featuredCourses,
    'beginnerCourses' => $beginnerCourses,
    'courseSummaries' => $courseSummaries,
    'totalWeeks'      => $totalWeeks,
    'page'            => $page,
    'totalPages'      => $totalPages,
]);
