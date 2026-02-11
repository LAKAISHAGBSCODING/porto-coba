<?php require_once __DIR__ . "/data.php"; ?>
<?php $pageTitle = $site["name"] . " — Home"; ?>
<?php $activePage = "home"; ?>
<?php include __DIR__ . "/partials/head.php"; ?>
<?php include __DIR__ . "/partials/navbar.php"; ?>

<main class="mx-auto max-w-6xl px-4 pt-14 pb-6">
  <section class="hero-glow" data-aos="fade-up">
    <p class="text-sm text-white/55"><?= htmlspecialchars($site["location"]) ?></p>

    <h1 class="mt-4 text-4xl font-semibold leading-tight md:text-6xl">
      <?= htmlspecialchars($site["name"]) ?>
    </h1>

    <p class="mt-4 text-lg text-white/75">
      <?= htmlspecialchars($site["role"]) ?> • <?= htmlspecialchars($site["school"]) ?>
    </p>

    <p class="mt-5 max-w-2xl text-white/60 leading-relaxed">
      <?= htmlspecialchars($site["tagline"]) ?>
    </p>

    <div class="mt-8 flex flex-wrap gap-3">
      <a href="work.php"
         class="link-out btn-glow rounded-2xl bg-blue-500/90 px-5 py-3 text-sm font-medium text-zinc-950 hover:bg-blue-400 transition">
        View Work
      </a>

      <a href="experience.php"
         class="link-out rounded-2xl border border-white/12 bg-white/5 px-5 py-3 text-sm text-white/80 hover:bg-white/8 hover:text-white transition">
        Experience
      </a>

      <a href="mailto:<?= htmlspecialchars($site["email"]) ?>"
         class="rounded-2xl border border-white/12 bg-white/5 px-5 py-3 text-sm text-white/80 hover:bg-white/8 hover:text-white transition">
        Email
      </a>
    </div>

    <div class="mt-7 flex flex-wrap gap-2">
      <?php foreach ($quickFacts as $q): ?>
        <span class="chip"><?= htmlspecialchars($q) ?></span>
      <?php endforeach; ?>
    </div>

    <div class="my-10 hr-soft"></div>

    <div class="glass rounded-3xl p-6 md:p-8 card-hover" data-aos="fade-up" data-aos-delay="80">
      <p class="text-sm text-white/55">About</p>
      <p class="mt-2 text-white/65 leading-relaxed">
        <?= htmlspecialchars($site["about"]) ?>
      </p>
    </div>
  </section>
</main>

<?php include __DIR__ . "/partials/footer.php"; ?>
