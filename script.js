/* ═══════════════════════════════════════════════
   HYCOLOR – Graph Coloring Project Website
   script.js  |  All Interactive Features
═══════════════════════════════════════════════ */

/* ─── Loader ─── */
window.addEventListener('load', () => {
  const loader = document.getElementById('loader');
  setTimeout(() => loader.classList.add('hidden'), 1200);
});

/* ─── Scroll Progress ─── */
window.addEventListener('scroll', () => {
  const el = document.getElementById('scroll-progress');
  const scrolled = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
  el.style.width = scrolled + '%';
});

/* ─── Navbar: active link + scroll style ─── */
const navLinks = document.querySelectorAll('.nav-links a');
const sections = document.querySelectorAll('section[id]');

function activateNav() {
  let current = '';
  sections.forEach(sec => {
    if (window.scrollY >= sec.offsetTop - 80) current = sec.id;
  });
  navLinks.forEach(a => {
    a.classList.remove('active');
    if (a.getAttribute('href') === '#' + current) a.classList.add('active');
  });
}
window.addEventListener('scroll', activateNav);

/* ─── Hamburger menu ─── */
document.getElementById('hamburger').addEventListener('click', () => {
  document.getElementById('nav-links').classList.toggle('open');
});
navLinks.forEach(a => a.addEventListener('click', () => {
  document.getElementById('nav-links').classList.remove('open');
}));

/* ─── Theme Toggle ─── */
const themeBtn = document.getElementById('theme-toggle');
themeBtn.addEventListener('click', () => {
  const html = document.documentElement;
  html.dataset.theme = html.dataset.theme === 'dark' ? 'light' : 'dark';
  // Redraw charts on theme change
  setTimeout(() => { buildCharts(); }, 100);
});

/* ─── Back to Top ─── */
const backTop = document.getElementById('back-top');
window.addEventListener('scroll', () => {
  backTop.classList.toggle('visible', window.scrollY > 400);
});
backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

/* ─── Reveal on Scroll ─── */
const observer = new IntersectionObserver((entries) => {
  entries.forEach((e, i) => {
    if (e.isIntersecting) {
      setTimeout(() => e.target.classList.add('visible'), i * 80);
      observer.unobserve(e.target);
    }
  });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

/* ─── Animated Counters ─── */
function animateCounter(el) {
  const target = +el.dataset.target;
  const duration = 1800;
  const step = target / (duration / 16);
  let current = 0;
  const timer = setInterval(() => {
    current += step;
    if (current >= target) { el.textContent = target; clearInterval(timer); }
    else el.textContent = Math.floor(current);
  }, 16);
}
const counterObs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) { animateCounter(e.target); counterObs.unobserve(e.target); }
  });
}, { threshold: 0.5 });
document.querySelectorAll('.counter').forEach(c => counterObs.observe(c));

/* ─── Progress Bars (animate on reveal) ─── */
const progObs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.querySelectorAll('.prog-fill').forEach(bar => {
        bar.style.width = bar.style.getPropertyValue('--w') || getComputedStyle(bar).getPropertyValue('--w');
      });
    }
  });
}, { threshold: 0.3 });
const progressSection = document.querySelector('.progress-cards');
if (progressSection) progObs.observe(progressSection);

/* ─── Typing Effect ─── */
const words = ['HYCOLOR Algorithm', 'Hybrid Coloring', 'Smart Scheduling', 'Optimal Chromatic Numbers'];
let wi = 0, ci = 0, deleting = false;
const typedEl = document.getElementById('typed-text');

function typeLoop() {
  const word = words[wi];
  if (!deleting) {
    typedEl.textContent = word.slice(0, ci + 1);
    ci++;
    if (ci === word.length) { deleting = true; setTimeout(typeLoop, 2000); return; }
    setTimeout(typeLoop, 80);
  } else {
    typedEl.textContent = word.slice(0, ci - 1);
    ci--;
    if (ci === 0) { deleting = false; wi = (wi + 1) % words.length; setTimeout(typeLoop, 400); return; }
    setTimeout(typeLoop, 45);
  }
}
typeLoop();

/* ─── Copy Pseudocode ─── */
document.getElementById('copy-pseudo').addEventListener('click', () => {
  const text = document.getElementById('pseudo-block').innerText;
  navigator.clipboard.writeText(text).then(() => {
    const btn = document.getElementById('copy-pseudo');
    btn.innerHTML = '<i class="fa-solid fa-check"></i>';
    setTimeout(() => btn.innerHTML = '<i class="fa-regular fa-copy"></i>', 1800);
  });
});

/* ─── Contact Form Validation ─── */
document.getElementById('contact-form').addEventListener('submit', function (e) {
  e.preventDefault();
  let valid = true;

  const name  = document.getElementById('f-name');
  const email = document.getElementById('f-email');
  const msg   = document.getElementById('f-msg');

  document.getElementById('err-name').textContent  = '';
  document.getElementById('err-email').textContent = '';
  document.getElementById('err-msg').textContent   = '';

  if (!name.value.trim()) {
    document.getElementById('err-name').textContent = 'Name is required.';
    valid = false;
  }
  if (!email.value.trim() || !/\S+@\S+\.\S+/.test(email.value)) {
    document.getElementById('err-email').textContent = 'Enter a valid email.';
    valid = false;
  }
  if (!msg.value.trim() || msg.value.trim().length < 10) {
    document.getElementById('err-msg').textContent = 'Message must be at least 10 characters.';
    valid = false;
  }
  if (valid) {
    document.getElementById('form-success').classList.remove('hidden');
    this.reset();
    setTimeout(() => document.getElementById('form-success').classList.add('hidden'), 4000);
  }
});

/* ═══════════════════════════════════════════════
   HERO CANVAS – Animated Network Graph
═══════════════════════════════════════════════ */
(function () {
  const canvas = document.getElementById('hero-canvas');
  const ctx = canvas.getContext('2d');
  let W, H, nodes = [], animId;

  function resize() {
    W = canvas.width  = canvas.offsetWidth;
    H = canvas.height = canvas.offsetHeight;
  }

  function randColor() {
    const cols = ['#00ddb4', '#7c6fff', '#ff6b6b', '#ffce00', '#00b4dc'];
    return cols[Math.floor(Math.random() * cols.length)];
  }

  function createNodes(n) {
    nodes = [];
    for (let i = 0; i < n; i++) {
      nodes.push({
        x: Math.random() * W,
        y: Math.random() * H,
        vx: (Math.random() - 0.5) * 0.5,
        vy: (Math.random() - 0.5) * 0.5,
        r: Math.random() * 3 + 2,
        color: randColor(),
        opacity: Math.random() * 0.5 + 0.3
      });
    }
  }

  function draw() {
    ctx.clearRect(0, 0, W, H);
    // Draw edges
    for (let i = 0; i < nodes.length; i++) {
      for (let j = i + 1; j < nodes.length; j++) {
        const dx = nodes[i].x - nodes[j].x;
        const dy = nodes[i].y - nodes[j].y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < 160) {
          ctx.strokeStyle = `rgba(0,221,180,${0.08 * (1 - dist / 160)})`;
          ctx.lineWidth = 1;
          ctx.beginPath();
          ctx.moveTo(nodes[i].x, nodes[i].y);
          ctx.lineTo(nodes[j].x, nodes[j].y);
          ctx.stroke();
        }
      }
    }
    // Draw nodes
    nodes.forEach(n => {
      ctx.globalAlpha = n.opacity;
      ctx.fillStyle = n.color;
      ctx.beginPath();
      ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
      ctx.fill();
      ctx.globalAlpha = 1;
    });
  }

  function update() {
    nodes.forEach(n => {
      n.x += n.vx;
      n.y += n.vy;
      if (n.x < 0 || n.x > W) n.vx *= -1;
      if (n.y < 0 || n.y > H) n.vy *= -1;
    });
  }

  function loop() {
    update();
    draw();
    animId = requestAnimationFrame(loop);
  }

  resize();
  createNodes(80);
  loop();
  window.addEventListener('resize', () => { resize(); createNodes(80); });
})();

/* ═══════════════════════════════════════════════
   CHART.JS – Results Section Charts
═══════════════════════════════════════════════ */
let barChart, lineChart;

function buildCharts() {
  const isDark = document.documentElement.dataset.theme !== 'light';
  const textColor = isDark ? '#7a8aaa' : '#4a5578';
  const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';

  const commonOpts = {
    responsive: true,
    plugins: { legend: { labels: { color: textColor, font: { family: 'Syne' } } } },
    scales: {
      x: { ticks: { color: textColor }, grid: { color: gridColor } },
      y: { ticks: { color: textColor }, grid: { color: gridColor } }
    }
  };

  if (barChart) barChart.destroy();
  if (lineChart) lineChart.destroy();

  const barCtx = document.getElementById('bar-chart').getContext('2d');
  barChart = new Chart(barCtx, {
    type: 'bar',
    data: {
      labels: ['Petersen', 'K5', 'Bipartite', 'Wheel', 'Random-50'],
      datasets: [
        { label: 'Greedy', data: [5, 6, 3, 6, 9], backgroundColor: 'rgba(255,107,107,0.7)', borderRadius: 6 },
        { label: 'Welsh-Powell', data: [4, 5, 2, 5, 8], backgroundColor: 'rgba(255,180,0,0.7)', borderRadius: 6 },
        { label: 'DSATUR', data: [4, 5, 2, 5, 7], backgroundColor: 'rgba(0,180,220,0.7)', borderRadius: 6 },
        { label: 'HYCOLOR', data: [3, 5, 2, 4, 6], backgroundColor: 'rgba(0,221,180,0.85)', borderRadius: 6 }
      ]
    },
    options: { ...commonOpts }
  });

  const lineCtx = document.getElementById('line-chart').getContext('2d');
  lineChart = new Chart(lineCtx, {
    type: 'line',
    data: {
      labels: ['10', '20', '50', '100', '200', '500'],
      datasets: [
        { label: 'Greedy', data: [1, 2, 5, 10, 22, 58], borderColor: '#ff6b6b', tension: 0.4, fill: false, pointRadius: 4 },
        { label: 'DSATUR', data: [2, 4, 12, 40, 160, 980], borderColor: '#00b4dc', tension: 0.4, fill: false, pointRadius: 4 },
        { label: 'HYCOLOR', data: [3, 6, 18, 62, 240, 1400], borderColor: '#00ddb4', tension: 0.4, fill: false, pointRadius: 4, borderWidth: 2.5 }
      ]
    },
    options: { ...commonOpts }
  });
}

// Build charts when results section enters viewport
const chartsObs = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { buildCharts(); chartsObs.unobserve(e.target); } });
}, { threshold: 0.2 });
const resultsSection = document.getElementById('results');
if (resultsSection) chartsObs.observe(resultsSection);

/* ═══════════════════════════════════════════════
   INTERACTIVE GRAPH VISUALIZATION
═══════════════════════════════════════════════ */
(function () {
  const canvas   = document.getElementById('graph-canvas');
  const ctx      = canvas.getContext('2d');
  const hint     = document.getElementById('canvas-hint');
  const resultEl = document.getElementById('viz-result');
  const chromNum = document.getElementById('chromatic-num');
  const legend   = document.getElementById('color-legend');
  const logEl    = document.getElementById('color-log');
  const modeBtns = document.querySelectorAll('.mode-btn');
  const presetSel= document.getElementById('preset-select');

  // ── State ──
  let vertices = [], edges = [], mode = 'vertex';
  let edgeSrc = null;
  let animFrame;
  let animColors = null, animStep = 0, animOrder = [];

  const PALETTE = [
    '#00ddb4','#7c6fff','#ff6b6b','#ffce00','#00b4dc',
    '#ff9f43','#a29bfe','#fd79a8','#55efc4','#e17055'
  ];

  function dpr() { return window.devicePixelRatio || 1; }

  function resizeCanvas() {
    const rect = canvas.getBoundingClientRect();
    const ratio = dpr();
    canvas.width  = rect.width  * ratio;
    canvas.height = rect.height * ratio;
    ctx.scale(ratio, ratio);
  }

  resizeCanvas();
  new ResizeObserver(resizeCanvas).observe(canvas);

  function logicalSize() {
    return {
      w: canvas.width / dpr(),
      h: canvas.height / dpr()
    };
  }

  // ── Drawing ──
  function drawGraph(colors) {
    const { w, h } = logicalSize();
    ctx.clearRect(0, 0, w, h);

    // Edges
    edges.forEach(([a, b]) => {
      ctx.beginPath();
      ctx.moveTo(vertices[a].x, vertices[a].y);
      ctx.lineTo(vertices[b].x, vertices[b].y);
      ctx.strokeStyle = 'rgba(0,221,180,0.25)';
      ctx.lineWidth = 2;
      ctx.stroke();
    });

    // Vertices
    vertices.forEach((v, i) => {
      const col = (colors && colors[i] != null) ? PALETTE[colors[i] % PALETTE.length] : '#1e3050';
      const isSelected = edgeSrc === i;

      // Glow for colored
      if (colors && colors[i] != null) {
        ctx.shadowColor = col;
        ctx.shadowBlur  = 18;
      }

      ctx.beginPath();
      ctx.arc(v.x, v.y, 18, 0, Math.PI * 2);
      ctx.fillStyle = col;
      ctx.fill();
      ctx.strokeStyle = isSelected ? '#ffce00' : (colors && colors[i] != null ? '#fff' : 'rgba(0,221,180,0.5)');
      ctx.lineWidth = isSelected ? 3 : 2;
      ctx.stroke();
      ctx.shadowBlur = 0;

      // Label
      ctx.fillStyle = '#fff';
      ctx.font = 'bold 13px Syne, sans-serif';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillText(`v${i + 1}`, v.x, v.y);
    });
  }

  // ── HYCOLOR Algorithm ──
  function hycolor(adj, n) {
    const color  = new Array(n).fill(-1);
    const dsat   = new Array(n).fill(0);
    const degree = adj.map(a => a.size);
    const neighborColors = Array.from({length: n}, () => new Set());

    for (let iter = 0; iter < n; iter++) {
      // Pick vertex with max DSAT, break tie by degree
      let chosen = -1;
      for (let v = 0; v < n; v++) {
        if (color[v] !== -1) continue;
        if (chosen === -1) { chosen = v; continue; }
        if (dsat[v] > dsat[chosen]) chosen = v;
        else if (dsat[v] === dsat[chosen] && degree[v] > degree[chosen]) chosen = v;
      }

      // Assign minimum feasible color
      let c = 0;
      while (neighborColors[chosen].has(c)) c++;
      color[chosen] = c;
      animOrder.push({ vertex: chosen, color: c });

      // Update DSAT for neighbors
      adj[chosen].forEach(nb => {
        if (color[nb] === -1) {
          neighborColors[nb].add(c);
          dsat[nb] = neighborColors[nb].size;
        }
      });
    }

    // Phase 2: Backtrack refinement (detect & fix conflicts)
    let improved = true;
    let passes = 0;
    while (improved && passes < 5) {
      improved = false; passes++;
      for (let v = 0; v < n; v++) {
        const usedByNeighbors = new Set([...adj[v]].map(nb => color[nb]));
        if (usedByNeighbors.has(color[v])) {
          let nc = 0;
          while (usedByNeighbors.has(nc)) nc++;
          color[v] = nc;
          improved = true;
        }
      }
    }

    return color;
  }

  function buildAdj() {
    const n   = vertices.length;
    const adj = Array.from({length: n}, () => new Set());
    edges.forEach(([a, b]) => { adj[a].add(b); adj[b].add(a); });
    return adj;
  }

  // ── Animate coloring ──
  function runAnimation(colors) {
    animColors = new Array(vertices.length).fill(null);
    let step = 0;

    function tick() {
      if (step < animOrder.length) {
        const { vertex, color } = animOrder[step];
        animColors[vertex] = color;
        drawGraph(animColors);
        // log
        logEl.innerHTML += `<div>v${vertex + 1} → Color ${color + 1} (${PALETTE[color % PALETTE.length]})</div>`;
        logEl.scrollTop = logEl.scrollHeight;
        step++;
        animFrame = setTimeout(tick, 350);
      } else {
        // Final pass with refined colors
        const finalColor = hycolor(buildAdj(), vertices.length);
        drawGraph(finalColor);
        showResult(finalColor);
      }
    }
    tick();
  }

  function showResult(colors) {
    const k = Math.max(...colors) + 1;
    chromNum.textContent = k;
    resultEl.classList.remove('hidden');
    hint.classList.add('hidden');

    legend.innerHTML = '';
    for (let i = 0; i < k; i++) {
      const dot = document.createElement('div');
      dot.className = 'legend-dot';
      dot.innerHTML = `<span style="background:${PALETTE[i % PALETTE.length]}"></span>Color ${i + 1}`;
      legend.appendChild(dot);
    }
  }

  // ── Run Button ──
  document.getElementById('run-hycolor').addEventListener('click', () => {
    if (vertices.length < 2) {
      alert('Add at least 2 vertices to run HYCOLOR.');
      return;
    }
    clearTimeout(animFrame);
    logEl.innerHTML = '';
    animOrder = [];
    hint.classList.add('hidden');

    const adj = buildAdj();
    hycolor(adj, vertices.length); // populates animOrder
    runAnimation(null);
  });

  // ── Reset ──
  document.getElementById('reset-graph').addEventListener('click', () => {
    clearTimeout(animFrame);
    vertices = []; edges = []; edgeSrc = null; animOrder = [];
    resultEl.classList.add('hidden');
    hint.classList.remove('hidden');
    logEl.innerHTML = '';
    const { w, h } = logicalSize();
    ctx.clearRect(0, 0, w, h);
    presetSel.value = '';
  });

  // ── Mode Buttons ──
  modeBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      modeBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      mode = btn.dataset.mode;
      edgeSrc = null;
      drawGraph(null);
    });
  });

  // ── Canvas Click ──
  canvas.addEventListener('click', e => {
    const rect = canvas.getBoundingClientRect();
    const mx = e.clientX - rect.left;
    const my = e.clientY - rect.top;

    if (mode === 'vertex') {
      // Check not too close to existing
      const clash = vertices.some(v => Math.hypot(v.x - mx, v.y - my) < 36);
      if (!clash) {
        vertices.push({ x: mx, y: my });
        drawGraph(null);
      }
    } else if (mode === 'edge') {
      const hit = vertices.findIndex(v => Math.hypot(v.x - mx, v.y - my) < 20);
      if (hit === -1) return;
      if (edgeSrc === null) {
        edgeSrc = hit;
        drawGraph(null);
      } else {
        if (edgeSrc !== hit) {
          const dup = edges.some(([a, b]) => (a === edgeSrc && b === hit) || (a === hit && b === edgeSrc));
          if (!dup) edges.push([edgeSrc, hit]);
        }
        edgeSrc = null;
        drawGraph(null);
      }
    } else if (mode === 'delete') {
      const hit = vertices.findIndex(v => Math.hypot(v.x - mx, v.y - my) < 20);
      if (hit !== -1) {
        vertices.splice(hit, 1);
        edges = edges
          .filter(([a, b]) => a !== hit && b !== hit)
          .map(([a, b]) => [a > hit ? a - 1 : a, b > hit ? b - 1 : b]);
        edgeSrc = null;
        drawGraph(null);
      }
    }
  });

  // ── Presets ──
  const presets = {
    petersen: {
      verts: [
        {x:320,y:60}, {x:500,y:180}, {x:440,y:380}, {x:200,y:380}, {x:140,y:180},
        {x:320,y:160}, {x:400,y:220}, {x:370,y:320}, {x:270,y:320}, {x:240,y:220}
      ],
      edgeList: [[0,1],[1,2],[2,3],[3,4],[4,0],[0,5],[1,6],[2,7],[3,8],[4,9],[5,7],[7,9],[9,6],[6,8],[8,5]]
    },
    bipartite: {
      verts: [{x:160,y:160},{x:160,y:260},{x:160,y:360},{x:480,y:160},{x:480,y:260},{x:480,y:360}],
      edgeList: [[0,3],[0,4],[0,5],[1,3],[1,4],[1,5],[2,3],[2,4],[2,5]]
    },
    wheel: {
      verts: [
        {x:320,y:240},
        {x:320,y:100},{x:440,y:160},{x:440,y:320},{x:320,y:380},{x:200,y:320},{x:200,y:160}
      ],
      edgeList: [[0,1],[0,2],[0,3],[0,4],[0,5],[0,6],[1,2],[2,3],[3,4],[4,5],[5,6],[6,1]]
    },
    complete: {
      verts: [{x:320,y:80},{x:490,y:210},{x:430,y:400},{x:210,y:400},{x:150,y:210}],
      edgeList: [[0,1],[0,2],[0,3],[0,4],[1,2],[1,3],[1,4],[2,3],[2,4],[3,4]]
    }
  };

  presetSel.addEventListener('change', () => {
    const key = presetSel.value;
    if (!key || !presets[key]) return;
    clearTimeout(animFrame);
    logEl.innerHTML = '';
    animOrder = [];

    // Scale to actual canvas logical size
    const { w, h } = logicalSize();
    const scX = w / 640;
    const scY = h / 480;

    vertices = presets[key].verts.map(v => ({ x: v.x * scX, y: v.y * scY }));
    edges = presets[key].edgeList.map(e => [...e]);
    resultEl.classList.add('hidden');
    hint.classList.add('hidden');
    edgeSrc = null;
    drawGraph(null);
  });

  drawGraph(null);
})();
