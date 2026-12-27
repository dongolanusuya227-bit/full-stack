@extends('layout')

@section('title', 'ANUSUYAS LEARNING PLATFORM')

@section('content')
<div class="page-layout">
  <main>
    <section id="about">
      <h2>Welcome to Anusuyas learning platform everyone</h2>
      <p>Anusuyas learning platform is a simple platform where students can find courses, tutorials, and study materials about web development basics that is made for students who are just entering web development platform and those who was very basic knowledge about web development that is found in both audio and video forms in one place.</p>
      <figure>
        <img src="https://picsum.photos/id/24/600/400" alt="An open book on a table">
        <figcaption>Fig 1: Anusuyas little learning platform</figcaption>
      </figure>
    </section>

    <section id="courses">
      <h2>Featured Courses</h2>

      <form method="get" action="index.php#courses" style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 1.2rem; align-items: center;">
        <input type="text" name="q" placeholder="Search courses..." value="{{ $q }}" style="padding: 6px 10px; flex: 1; min-width: 180px;">

        <select name="level" style="padding: 6px 10px;">
          <option value="">All Levels</option>
          @foreach ($levels as $lvl)
            <option value="{{ (int) $lvl['LevelID'] }}" {{ (int) $lvl['LevelID'] === $levelFilter ? 'selected' : '' }}>
              {{ $lvl['LevelName'] }}
            </option>
          @endforeach
        </select>

        <button type="submit" style="padding: 6px 14px;">Search</button>
        @if ($q !== '' || $levelFilter !== null)
          <a href="index.php#courses">Clear</a>
        @endif
      </form>

      @if ($featuredCourses)
        <div class="course-grid">
          @forelse ($featuredCourses as $course)
            @include('partials.course-card', ['course' => $course, 'showActions' => true])
          @empty
            <p>No courses match your search.</p>
          @endforelse
        </div>
      @else
        <p>No courses match your search.</p>
      @endif

      @if ($totalPages > 1)
        <nav aria-label="Course pages" style="margin-top: 1.5rem; display: flex; gap: 12px; align-items: center;">
          @if ($page > 1)
            <a href="{{ pageUrl($page - 1, $q, $levelFilter) }}">&laquo; Previous</a>
          @endif

          <span>Page {{ $page }} of {{ $totalPages }}</span>

          @if ($page < $totalPages)
            <a href="{{ pageUrl($page + 1, $q, $levelFilter) }}">Next &raquo;</a>
          @endif
        </nav>
      @endif
    </section>

    <section id="beginner">
      <h2>Beginner Courses</h2>
      @if ($beginnerCourses)
        <div class="course-grid">
          @forelse ($beginnerCourses as $course)
            @include('partials.course-card', ['course' => $course, 'showActions' => false])
          @empty
            <p>No beginner courses found.</p>
          @endforelse
        </div>
      @else
        <p>No beginner courses found.</p>
      @endif
    </section>

    <section id="glance">
      <h2>Course at a glance</h2>
      <ul>
        @foreach ($courseSummaries as $summary)
          <li>{{ $summary }}</li>
        @endforeach
      </ul>
      <p><strong>Total study time: {{ formatDuration($totalWeeks) }}</strong></p>
    </section>

    <section id="watch-listen">
      <h2>Watch &amp; Listen</h2>
      <article>
        <h3>short web development related video for new learners</h3>
        <video controls width="100%">
          <source src="Roadmap.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>
      </article>
      <article>
        <h3>short web development related audio for new learners.</h3>
        <audio controls>
          <source src="web development as a beginner.mp3" type="audio/mpeg">
          Your browser does not support the audio tag.
        </audio>
      </article>
    </section>
  </main>

  <aside>
    <h2>Announcements</h2>
    <ul>
      <li>welcome to my learning platform</li>
      <li>Here u can watch mp3 and mp4 audio videos related to web develpment too!!!</li>
      <li>Workshop deadline: december 3rd</li>
    </ul>

    <h2>Useful Links</h2>
    <ul>
      <li><a href="https://mozilla.org" target="_blank">MDN Web Docs</a></li>
      <li><a href="https://w3schools.com" target="_blank">W3Schools</a></li>
      <li><a href="https://github.com" target="_blank">GitHub</a></li>
    </ul>
  </aside>
</div>
@endsection
