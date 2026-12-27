<article class="course">
  @if (!empty($course['ThumbnailFile']))
    <img src="uploads/{{ rawurlencode($course['ThumbnailFile']) }}" alt="{{ $course['ImageAlt'] ?: $course['Title'] }}">
  @elseif (!empty($course['ImageURL']))
    <img src="{{ $course['ImageURL'] }}" alt="{{ $course['ImageAlt'] ?: $course['Title'] }}">
  @else
    <img src="https://picsum.photos" alt="{{ $course['Title'] }}">
  @endif

  <h3>{{ $course['Title'] }}</h3>
  <p>{{ $course['Description'] ?? '' }}</p>
  <div class="tags">
    <span>{{ $course['LevelName'] }}</span>
    <span>{{ formatDuration($course['DurationWeeks']) }}</span>
  </div>

  @if (!empty($showActions))
    <div class="card-actions" style="margin-top: 10px;">
      <a href="edit.php?id={{ (int) $course['CourseID'] }}">Edit</a> |
      <a href="delete.php?id={{ (int) $course['CourseID'] }}">Delete</a>
    </div>
  @endif
</article>
