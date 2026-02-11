<?php if (!isset($activePage)) $activePage = ""; ?>

<nav class="sticky top-0 z-50 border-b border-white/10 bg-zinc-950/55 backdrop-blur-xl">
  <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
    <a href="index.php" class="link-out group inline-flex items-center gap-3">
      <span class="h-2.5 w-2.5 rounded-full bg-blue-400 shadow-[0_0_18px_rgba(96,165,250,0.75)]"></span>
      <span class="font-semibold tracking-tight"><?= htmlspecialchars($site["name"]) ?></span>
    </a>

    <div class="flex items-center gap-1">
      <a class="navlink link-out <?= $activePage==='home' ? 'navlink--active' : '' ?>" href="index.php">Home</a>
      <a class="navlink link-out <?= $activePage==='experience' ? 'navlink--active' : '' ?>" href="experience.php">Experience</a>
      <a class="navlink link-out <?= $activePage==='work' ? 'navlink--active' : '' ?>" href="work.php">Work</a>
      <a class="ml-2 rounded-2xl border border-white/12 bg-white/5 px-3 py-2 text-sm text-white/80 hover:bg-white/8 hover:text-white transition"
         href="#contact">
        Contact
      </a>
    </div>
  </div>
</nav>
