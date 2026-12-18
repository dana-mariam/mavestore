// Hero "assemble" animation: the still-life photo is cut into pieces (each product on its own),
// every piece flies in from a different direction in 3D and they meet in the middle.
// The pieces tile the photo exactly, and at the end the original <img> is shown again.
window.maveAssemble = function () {
  const img = document.querySelector('[class*="max-w-[39rem]"] > img');
  const root = document.documentElement;
  const finish = () => root.classList.add('hero-done');
  if (!img || matchMedia('(prefers-reduced-motion: reduce)').matches) return finish();

  // Shapes in % of the photo (x, y). Front-most first: each piece is its shape minus the ones before it.
  const P = (pts) => 'M' + pts.map((p) => p.join(' ')).join(' L') + ' Z';
  const E = (cx, cy, rx, ry) => `M${cx - rx} ${cy} a${rx} ${ry} 0 1 0 ${2 * rx} 0 a${rx} ${ry} 0 1 0 ${-2 * rx} 0 Z`;
  const pieces = [
    { name: 'earring',  d: P([[77, 63], [91, 63], [96, 71], [96, 89], [84, 89], [71, 78], [71, 72], [77, 71]]),
      from: { x: 70, y: -10, z: 260, rx: 0, ry: -40, rz: 70, s: .7 }, delay: 850 },
    { name: 'lipstick', d: P([[59, 50], [70, 50], [70, 63], [77, 63], [77, 76], [58, 76]]),
      from: { x: 55, y: 45, z: 320, rx: -30, ry: -35, rz: -25, s: .8 }, delay: 700 },
    { name: 'compact',  d: E(44, 66, 13.5, 11.5),
      from: { x: -35, y: 55, z: 300, rx: 40, ry: 25, rz: 30, s: .8 }, delay: 600 },
    { name: 'cup',      d: P([[3, 46], [34, 46], [34, 65], [3, 65]]),
      from: { x: -70, y: 5, z: 220, rx: 0, ry: 55, rz: -15, s: .8 }, delay: 450 },
    { name: 'bag',      d: P([[35, 3], [71, 3], [77, 19], [85, 22], [92, 44], [93, 63], [16, 63], [19, 44], [24, 23], [32, 19]]),
      from: { x: 0, y: -45, z: 180, rx: 28, ry: 0, rz: 0, s: .9 }, delay: 250 },
    { name: 'stones',   d: P([[3, 59], [93, 59], [93, 71], [100, 73], [100, 100], [3, 100]]),
      from: { x: 0, y: 35, z: -260, rx: -25, ry: 0, rz: 0, s: .95 }, delay: 0 },
    { name: 'room',     d: P([[0, 0], [100, 0], [100, 100], [0, 100]]),
      from: null, delay: 0 },
  ];

  const svg = (keep, cut) =>
    `url("data:image/svg+xml,${encodeURIComponent(
      `<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100' preserveAspectRatio='none'>` +
      `<defs><mask id='m'><path fill='white' d='${keep}'/>${cut.map((c) => `<path fill='black' d='${c}'/>`).join('')}</mask></defs>` +
      `<rect width='100' height='100' fill='black' mask='url(%23m)'/></svg>`
    ).replace(/%2523/g, '%23')}")`;

  const host = img.parentElement;
  const stage = document.createElement('div');
  stage.className = 'hero-assemble';
  const place = () => {
    stage.style.left = img.offsetLeft + 'px';
    stage.style.top = img.offsetTop + 'px';
    stage.style.width = img.offsetWidth + 'px';
    stage.style.height = img.offsetHeight + 'px';
  };
  place();
  host.appendChild(stage);

  const ease = 'cubic-bezier(0.16, 1, 0.3, 1)';
  const anims = [];
  // soft blurred copy underneath: fills the spots where products will land, so no blank gaps show
  const ghost = document.createElement('div');
  ghost.className = 'hero-piece hero-ghost';
  ghost.style.backgroundImage = `url("${img.currentSrc || img.src}")`;
  stage.appendChild(ghost);
  anims.push(ghost.animate([{ opacity: 0 }, { opacity: 1, offset: .2 }, { opacity: 1 }],
    { duration: 3000, easing: 'ease-in-out', fill: 'both' }));
  pieces.forEach((p, i) => {
    const el = document.createElement('div');
    el.className = 'hero-piece hero-piece--' + p.name;
    el.style.backgroundImage = `url("${img.currentSrc || img.src}")`;
    const m = svg(p.d, pieces.slice(0, i).map((q) => q.d));
    el.style.maskImage = el.style.webkitMaskImage = m;
    el.style.zIndex = String(pieces.length - i);
    stage.appendChild(el);
    const f = p.from;
    const start = f
      ? { transform: `translate3d(${f.x}%, ${f.y}%, ${f.z}px) rotateX(${f.rx}deg) rotateY(${f.ry}deg) rotateZ(${f.rz}deg) scale(${f.s})`, opacity: 0, filter: 'blur(3px)' }
      : { transform: 'none', opacity: 0, filter: 'blur(0)' };
    anims.push(el.animate(
      [start, { opacity: 1, offset: 0.35 }, { transform: 'translate3d(0,0,0) rotateX(0) rotateY(0) rotateZ(0) scale(1)', opacity: 1, filter: 'blur(0)' }],
      { duration: f ? 1900 : 900, delay: p.delay, easing: ease, fill: 'both' }
    ));
  });
  // a slow camera push-in on the whole arrangement
  anims.push(stage.animate([{ transform: 'scale(1.06)' }, { transform: 'scale(1)' }],
    { duration: 3200, easing: 'cubic-bezier(0.22, 1, 0.36, 1)', fill: 'both' }));

  addEventListener('resize', place);
  Promise.all(anims.map((a) => a.finished)).then(() => {
    finish(); // the real photo fades back in over the pieces
    const clear = () => { stage.remove(); removeEventListener('resize', place); };
    requestAnimationFrame(() => requestAnimationFrame(clear)); setTimeout(clear, 300);
  });
};
