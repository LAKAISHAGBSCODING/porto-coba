<footer id="contact" class="mt-16 border-t border-white/10">
  <div class="mx-auto max-w-6xl px-4 py-10">
    <div class="grid gap-6 md:grid-cols-2 md:items-center">
      <div>
        <p class="text-sm text-white/50">Contact</p>
        <a class="mt-2 inline-flex items-center gap-2 text-lg font-medium hover:underline"
           href="mailto:<?= htmlspecialchars($site["email"]) ?>">
          <?= htmlspecialchars($site["email"]) ?>
          <span class="text-white/40">↗</span>
        </a>
        <p class="mt-2 text-sm text-white/50"><?= htmlspecialchars($site["location"]) ?></p>
      </div>

      <div class="md:justify-self-end">
        <div class="flex flex-wrap gap-2">
          <?php foreach ($site["socials"] as $s): ?>
            <a class="chip" href="<?= htmlspecialchars($s["url"]) ?>" target="_blank" rel="noreferrer">
              <?= htmlspecialchars($s["label"]) ?> <span class="text-white/40">↗</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="mt-8 text-sm text-white/40">
      © <?= date("Y") ?> <?= htmlspecialchars($site["name"]) ?> — Built with PHP (no database).
    </div>
  </div>
</footer>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
