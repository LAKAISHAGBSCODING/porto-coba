<?php require_once __DIR__ . "/data.php"; ?>
<?php $pageTitle = $site["name"] . " — Work"; ?>
<?php $activePage = "work"; ?>
<?php include __DIR__ . "/partials/head.php"; ?>
<?php include __DIR__ . "/partials/navbar.php"; ?>

<main class="mx-auto max-w-6xl px-4 pt-12">
  <div data-aos="fade-up">
    <h1 class="text-3xl font-semibold">Work</h1>
    <p class="mt-3 text-white/60 max-w-2xl">
      School projects and beginner practice works — web, editing, and design.
    </p>
  </div>

  <div class="mt-6 flex flex-wrap gap-2" data-aos="fade-up" data-aos-delay="80">
    <?php $filters = ["All", "Web", "Editing", "Design"]; ?>
    <?php foreach ($filters as $k => $f): ?>
      <button data-filter="<?= $f ?>" class="chip <?= $k===0 ? 'ring-2 ring-blue-400/40' : '' ?>">
        <?= htmlspecialchars($f) ?>
      </button>
    <?php endforeach; ?>
  </div>

  <section class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($projects as $idx => $p): ?>
      <?php
        $payload = [
          "name" => $p["name"],
          "type" => $p["type"],
          "desc" => $p["desc"],
          "year" => $p["year"],
          "stack" => $p["stack"],
          "live" => $p["links"]["live"],
          "repo" => $p["links"]["repo"],
        ];
      ?>
      <article class="glass rounded-3xl p-5 md:p-6 card-hover"
               data-aos="fade-up"
               data-aos-delay="<?= $idx * 40 ?>"
               data-type="<?= htmlspecialchars($p["type"]) ?>">
        <div class="flex items-start justify-between gap-3">
          <div>
            <h2 class="font-semibold"><?= htmlspecialchars($p["name"]) ?></h2>
            <p class="mt-1 text-sm text-white/55"><?= htmlspecialchars($p["type"]) ?> • <?= htmlspecialchars($p["year"]) ?></p>
          </div>
          <?php if (!empty($p["featured"])): ?>
            <span class="text-xs rounded-full border border-blue-400/25 bg-blue-500/10 px-2.5 py-1 text-blue-200">
              Featured
            </span>
          <?php endif; ?>
        </div>

        <p class="mt-3 text-white/65 text-sm leading-relaxed">
          <?= htmlspecialchars($p["desc"]) ?>
        </p>

        <div class="mt-4 flex flex-wrap gap-2">
          <?php foreach ($p["stack"] as $s): ?>
            <span class="chip"><?= htmlspecialchars($s) ?></span>
          <?php endforeach; ?>
        </div>

        <div class="mt-5 flex items-center justify-between gap-3">
          <button class="rounded-2xl border border-white/12 bg-white/5 px-4 py-2 text-sm text-white/80 hover:bg-white/8 hover:text-white transition"
                  data-project='<?= htmlspecialchars(json_encode($payload), ENT_QUOTES, "UTF-8") ?>'>
            Details
          </button>

          <div class="flex gap-2 text-sm">
            <a class="text-white/70 hover:text-white transition" href="<?= htmlspecialchars($p["links"]["live"]) ?>" target="_blank" rel="noreferrer">Live ↗</a>
            <span class="text-white/30">•</span>
            <a class="text-white/70 hover:text-white transition" href="<?= htmlspecialchars($p["links"]["repo"]) ?>" target="_blank" rel="noreferrer">Repo ↗</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </section>
</main>

<div id="modalBackdrop" class="modal-backdrop" aria-hidden="true">
  <div class="modal">
    <div class="flex items-start justify-between gap-3">
      <div>
        <h3 id="modalTitle" class="text-xl font-semibold">Title</h3>
        <p id="modalMeta" class="mt-1 text-sm text-white/55">Type • Year</p>
      </div>
      <button onclick="document.getElementById('modalBackdrop').classList.remove('show')"
              class="rounded-2xl border border-white/12 bg-white/5 px-3 py-2 text-sm text-white/80 hover:bg-white/8 hover:text-white transition">
        Close
      </button>
    </div>

    <p id="modalDesc" class="mt-4 text-white/70 leading-relaxed">Description</p>

    <div class="mt-5">
      <p class="text-sm text-white/55">Stack</p>
      <div id="modalStack" class="mt-2 flex flex-wrap gap-2"></div>
    </div>

    <div class="mt-6 flex flex-wrap gap-2">
      <a id="modalLive" class="rounded-2xl bg-blue-500/90 px-4 py-2 text-sm font-medium text-zinc-950 hover:bg-blue-400 transition"
         href="#" target="_blank" rel="noreferrer">Open Live ↗</a>
      <a id="modalRepo" class="rounded-2xl border border-white/12 bg-white/5 px-4 py-2 text-sm text-white/80 hover:bg-white/8 hover:text-white transition"
         href="#" target="_blank" rel="noreferrer">Open Repo ↗</a>
    </div>
  </div>
</div>

<?php include __DIR__ . "/partials/footer.php"; ?>
