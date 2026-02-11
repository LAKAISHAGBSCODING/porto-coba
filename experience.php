<?php require_once __DIR__ . "/data.php"; ?>
<?php $pageTitle = $site["name"] . " — Experience"; ?>
<?php $activePage = "experience"; ?>
<?php include __DIR__ . "/partials/head.php"; ?>
<?php include __DIR__ . "/partials/navbar.php"; ?>

<main class="mx-auto max-w-6xl px-4 pt-12">
  <div data-aos="fade-up">
    <h1 class="text-3xl font-semibold">Experience</h1>
    <p class="mt-3 text-white/60 max-w-2xl">
      What I’ve been learning and doing so far.
    </p>
  </div>

  <div class="mt-8 grid gap-4">
    <?php foreach ($experiences as $i => $e): ?>
      <article class="glass rounded-3xl p-6 md:p-8 card-hover" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div>
            <h2 class="text-xl font-semibold"><?= htmlspecialchars($e["title"]) ?></h2>
            <p class="mt-1 text-white/60"><?= htmlspecialchars($e["place"]) ?></p>
          </div>
          <div class="text-sm text-white/55 rounded-full border border-white/12 bg-white/5 px-3 py-1">
            <?= htmlspecialchars($e["period"]) ?>
          </div>
        </div>

        <ul class="mt-4 space-y-2 text-white/65">
          <?php foreach ($e["bullets"] as $b): ?>
            <li class="flex gap-2">
              <span class="mt-2 h-1.5 w-1.5 rounded-full bg-blue-400/80"></span>
              <span><?= htmlspecialchars($b) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>

        <div class="mt-5 flex flex-wrap gap-2">
          <?php foreach ($e["tags"] as $t): ?>
            <span class="chip"><?= htmlspecialchars($t) ?></span>
          <?php endforeach; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</main>

<?php include __DIR__ . "/partials/footer.php"; ?>
