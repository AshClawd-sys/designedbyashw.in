<?php
$baseDir = __DIR__;
$ignore = ['.', '..', '.git', '.github'];

$projects = array_filter(scandir($baseDir), function ($entry) use ($baseDir, $ignore) {
    if (in_array($entry, $ignore, true)) {
        return false;
    }

    $path = $baseDir . DIRECTORY_SEPARATOR . $entry;
    if (!is_dir($path) || str_starts_with($entry, '.')) {
        return false;
    }

    return true;
});

natcasesort($projects);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>designedbyashw.in — Projects</title>
  <style>
    :root {
      color-scheme: dark;
      --bg: #0b1020;
      --panel: #111832;
      --text: #edf2ff;
      --muted: #aab6e5;
      --accent: #7aa2ff;
      --accent-hover: #9db9ff;
      --border: #22305f;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
      background: radial-gradient(1200px 700px at 10% -20%, #1d2e63 0%, var(--bg) 40%);
      color: var(--text);
      min-height: 100dvh;
    }

    .wrap {
      max-width: 900px;
      margin: 0 auto;
      padding: 3rem 1.25rem;
    }

    h1 {
      margin: 0 0 .5rem;
      font-size: clamp(1.6rem, 3vw, 2.2rem);
    }

    .subtitle {
      margin: 0 0 1.75rem;
      color: var(--muted);
    }

    .list {
      display: grid;
      gap: .75rem;
    }

    .item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: color-mix(in oklab, var(--panel), #fff 1%);
      border: 1px solid var(--border);
      border-radius: .8rem;
      padding: .9rem 1rem;
      text-decoration: none;
      color: var(--text);
      transition: border-color .15s ease, transform .15s ease;
    }

    .item:hover {
      border-color: var(--accent);
      transform: translateY(-1px);
    }

    .name {
      font-weight: 600;
      letter-spacing: 0.01em;
    }

    .arrow {
      color: var(--accent);
      font-size: 1.1rem;
      transition: transform .15s ease;
    }

    .item:hover .arrow { transform: translateX(2px); color: var(--accent-hover); }

    .empty {
      border: 1px dashed var(--border);
      border-radius: .8rem;
      padding: 1rem;
      color: var(--muted);
    }

    footer {
      margin-top: 2rem;
      color: var(--muted);
      font-size: .92rem;
    }
  </style>
</head>
<body>
  <main class="wrap">
    <h1>Projects</h1>
    <p class="subtitle">Auto-generated index of subfolders in <code>designedbyashw.in</code></p>

    <?php if (count($projects) === 0): ?>
      <div class="empty">No project folders found yet. Add a subfolder and it will appear here automatically.</div>
    <?php else: ?>
      <section class="list" aria-label="Project list">
        <?php foreach ($projects as $project): ?>
          <a class="item" href="<?= htmlspecialchars($project, ENT_QUOTES) ?>/">
            <span class="name"><?= htmlspecialchars($project, ENT_QUOTES) ?></span>
            <span class="arrow" aria-hidden="true">→</span>
          </a>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>

    <footer>Updated automatically from folder contents.</footer>
  </main>
</body>
</html>
