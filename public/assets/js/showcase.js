import { animal, shadow, dissipate, firstPose, preloadSpray } from './creatures.js?v=3';

const hero = document.querySelector('.hero');
const stage = hero.querySelector('.stage');
const scenes = [...hero.querySelectorAll('.scene')];
const pause = hero.querySelector('[data-pause]');
const player = document.querySelector('#player');
const video = player.querySelector('video');
const canvas = stage.querySelector('canvas');
const ctx = canvas.getContext('2d');
const reduced = matchMedia('(prefers-reduced-motion: reduce)');
const { sin, cos, PI } = Math;
const clamp = (x) => Math.min(1, Math.max(0, x));
function ease(t) {
  const a = clamp(t);
  return a * a * (3 - 2 * a);
}
let w, h, unit;
let index = 0,
  elapsed = 0,
  frame,
  lastTime;
let paused = reduced.matches,
  visible = false;
let manual = false;

// All applicators share the same physical anchor at the tip, including
// during a change of angle or stage size.
function place(pack, x, y, length, aspect, angle, originX = 0.5, originY = 1) {
  const width = length * aspect;
  pack.style.width = width + 'px';
  pack.style.height = length + 'px';
  pack.style.transformOrigin = originX * 100 + '% ' + originY * 100 + '%';
  pack.style.transform =
    'translate3d(' +
    (x - width * originX) +
    'px,' +
    (y - length * originY) +
    'px,0) rotate(' +
    angle +
    'rad)';
}

function gel(x, y, r, brown) {
  if (r < 0.4) return;
  shadow(ctx, x + 2, y + r * 0.18, r * 1.5, r * 0.39, 0.49);
  ctx.save();
  ctx.translate(x, y);
  ctx.beginPath();
  ctx.moveTo(-r, 0);
  ctx.bezierCurveTo(-r, -r * 0.63, -0.32 * r, -1.1 * r, 0.49 * r, -1.23 * r);
  ctx.bezierCurveTo(0.27 * r, -r * 0.85, 1.14 * r, -r * 0.6, r, 0);
  ctx.bezierCurveTo(0.58 * r, 0.36 * r, -0.64 * r, 0.32 * r, -r, 0);
  const glaze = ctx.createRadialGradient(-r * 0.27, -r * 0.6, 0, 0, -0.5 * r, r);
  const colors = brown
    ? ['#df9457', '#893d18', '#592009', '#240b01']
    : ['#ffffff88', '#fffce799', '#aba48599', '#594732bb', '#fff9e8'];
  colors.forEach((c, i) => glaze.addColorStop(i / (colors.length - 1), c));
  ctx.fillStyle = glaze;
  ctx.fill();
  ctx.strokeStyle = brown ? '#7a401c' : '#847964b5';
  ctx.lineWidth = 0.85;
  ctx.stroke();
  ctx.strokeStyle = 'white';
  ctx.lineWidth = r * 0.09;
  ctx.beginPath();
  ctx.moveTo(-0.78 * r, -0.23 * r);
  ctx.quadraticCurveTo(-0.58 * r, -0.8 * r, 0.26 * r, -1.03 * r);
  ctx.stroke();
  ctx.fillStyle = 'white';
  ctx.beginPath();
  ctx.ellipse(0.41 * r, -0.12 * r, 0.32 * r, 0.088 * r, -0.24, 0, PI * 2);
  ctx.fill();
  ctx.restore();
}

function encounter(t, x, y, size, side, chalk) {
  // Feed, recoil, lose balance, turn onto the back and then break apart.
  const approach = ease((t + 3.6) / 3.6);
  const eating = chalk ? 0 : 1.55;
  const reaction = t - eating;
  const roll = ease((reaction - 0.28) / 0.63);
  const fall = clamp((reaction - 1.04) / 0.85);
  const dust = clamp((reaction - 1.1) / 0.86);
  const contact = x - side * size * (chalk ? 0.02 : 0.181);
  const start = side > 0 ? -size * 0.16 : w + size * 0.16;
  const distance = start + (contact - start) * approach;
  const chewing = t > 0 && reaction < 0;
  const shift = chewing ? sin(t * 14) * 0.009 : -0.039 * ease(reaction / 0.25);
  const cx = distance + side * size * shift;
  const cy = y - size * 0.012 + size * (fall * fall * 0.66 - 0.086 * sin(roll * PI));
  let pose = Math.floor((t + 10) * 24) % 12;
  if (chewing) pose = 12 + (Math.floor(t * 17) % 12);
  if (reaction > 0.28) pose = 24 + Math.round(roll * 11);
  animal(
    ctx,
    'roach',
    pose,
    cx,
    cy,
    size,
    side,
    ease(approach * 2.3) * (1 - ease(dust * 2)),
    fall > 0,
    side * fall * 0.82
  );
  dissipate(ctx, cx - side * 0.06 * size, y - size * 0.055, size, dust, side);
}

function baitScene(scene, id, pack, t) {
  const chalk = id === 'chalk';
  const tube = id.endsWith('-gel');
  const dropper = id === 'drop';
  const brown = id.startsWith('cho');
  const partner = scene.querySelector('.companion');
  const left = w * 0.325,
    right = w * 0.636;
  const y1 = h * 0.837,
    y2 = h * 0.891;
  const first = ease((t - 0.48) / 0.92),
    second = ease((t - 2.02) / 1.22),
    rest = ease((t - 3.9) / 1.48);
  const home = w * (partner ? 0.415 : 0.496);
  const rise = h * (0.742 + 0.009 * sin(t * 1.95));
  const lift = sin(second * PI);
  const x = home + (left - home) * first + (right - left) * second + (home - right) * rest;
  const y = rise + (y1 - rise) * first + (y2 - y1) * second + (rise - y2) * rest - lift * h * 0.146;
  const pressure = ease((t - 1.38) / 0.34) + ease((t - 3.22) / 0.34);
  const angle = 0.245 + 0.024 * sin(t * 1.45) - 0.177 * second * (1 - rest);
  const packHeight = Math.min(h * 0.68, w * 0.651);
  if (partner) {
    const length = packHeight * (tube ? 0.944 : 0.86);
    const px = w * (tube ? 0.724 : 0.743) + w * 0.061 * second * (1 - rest);
    place(partner, px, h * 0.766, length, tube ? 0.156 : 0.283, tube ? 0.09 : -0.066);
    shadow(ctx, px, h * 0.784, length * 0.189, unit * 9, 0.19);
  }
  if (chalk) {
    const draw = ease((t - 1.35) / 2);
    const strokeX = left + (right - left) * draw;
    const stick = scene.querySelector('.stick');
    place(pack, 0.693 * w, 0.745 * h, 0.186 * h, 2.55, -0.04);
    const drawing = t > 1.35 && t < 3.9;
    place(
      stick,
      strokeX - (right - home) * rest,
      drawing ? y1 + (y2 - y1) * draw : y,
      packHeight * 0.75,
      0.256,
      0.18
    );
    if (draw > 0) {
      ctx.lineWidth = unit * 6;
      ctx.strokeStyle = '#4d8b77';
      ctx.lineCap = 'round';
      ctx.beginPath();
      ctx.moveTo(left, y1);
      ctx.lineTo(strokeX, y1 + (y2 - y1) * draw);
      ctx.stroke();
    }
  } else if (dropper) {
    // The supplied dropper is capped. Present the pack behind the gel detail.
    place(pack, w * 0.5, h * 0.754, packHeight, 0.38, 0.04 * sin(t * 1.52));
  } else {
    if (!tube) pack.style.setProperty('--press', pressure * 66 + 'px');
    place(pack, x, y - pressure * unit * 4, packHeight, tube ? 0.283 : 0.157, angle);
  }
  shadow(ctx, x, y + unit * 6, unit * 75, unit * 8, 0.23);
  for (const [posX, posY, delay, dir, scale] of [
    [left, y1, 1.4, 1, 0.319],
    [right, y2, 3.24, -1, 0.355],
  ]) {
    const meal = t - delay - 2.24;
    const taste = clamp(meal / 1.55);
    const radius =
      unit * 21 * ease((t - delay) / 0.37) * (1 - 0.79 * taste) * (1 - ease((meal - 1.59) / 0.4));
    if (!chalk) gel(posX, posY, radius, brown);
    encounter(meal, posX, posY, w * scale, dir, chalk);
  }
}

const targets = [
  ['mosquito', 0.214, 0.312, 0.229],
  ['roach', 0.26, 0.84, 0.279],
  ['ant', 0.199, 0.87, 0.192],
  ['termite', 0.3, 0.82, 0.209],
  ['gecko', 0.219, 0.86, 0.388],
  ['mouse', 0.202, 0.895, 0.378],
];
function mist(age, x, y, dx, dy) {
  if (age < 0 || age > 1.19) return;
  ctx.save();
  ctx.translate(x, y);
  ctx.rotate(Math.atan2(dy, dx));
  const reach = Math.hypot(dx, dy) * 1.13;
  const length = reach * ease(age / 0.35);
  const haze = ctx.createLinearGradient(0, 0, length, 0);
  haze.addColorStop(0, '#fffffff7');
  haze.addColorStop(0.65, '#f8ffffa0');
  haze.addColorStop(1, '#faffff00');
  ctx.fillStyle = haze;
  ctx.globalAlpha = 1 - ease((age - 0.3) / 0.45);
  ctx.beginPath();
  ctx.moveTo(0, 0);
  ctx.lineTo(length, -length * 0.18);
  ctx.lineTo(length, length * 0.2);
  ctx.fill();
  ctx.fillStyle = '#fff';
  for (let n = 0; n < 250; n++) {
    const d = age - (n % 75) / 184;
    if (d <= 0 || d > 0.74) continue;
    const r = reach * (1 - (1 - d * 1.39) ** 3) * (0.83 + 0.29 * sin(n * 66.89));
    ctx.globalAlpha = (1 - d / 0.74) * 0.94;
    ctx.beginPath();
    ctx.arc(
      r,
      r * cos(n * 54) * sin(n * 3.123) * 0.22 + d * d * unit * 18,
      (1 + (n % 4) * 0.61) * unit,
      0,
      PI * 2
    );
    ctx.fill();
  }
  ctx.restore();
}

function sprayScene(pack, t) {
  const beat = 2.46;
  const i = Math.min(targets.length - 1, Math.floor(t / beat));
  const [name, px, py, size] = targets[i];
  const local = t - i * beat;
  const fire = local - 1.22;
  const aim = ease((local - 0.22) / 0.83) * (1 - ease((local - 1.8) / 0.64));
  const airborne = name === 'mosquito';
  const tx = px * w,
    ty = py * h;
  const ox = w * (0.511 - 0.048 * aim);
  const oy = h * (0.132 + 0.19 * aim);
  const col = airborne ? ty : ty - unit * 10;
  const pitch = Math.atan2(oy - col, ox - tx) * aim + 0.11 * (1 - aim);
  const length = Math.min(0.7 * h, 0.642 * w) * (1 - 0.28 * aim);
  place(pack, ox, oy, length, 0.425, 0.015 * sin(t * 5) + pitch, 0, 0.05);
  shadow(ctx, ox + length * 0.27, h * 0.854, length * 0.32, unit * 14, 0.22 * (1 - aim));
  const flee = ease((fire - 0.4) / 0.68);
  const reach = ease(local / 1.32);
  const x = tx - (1 - reach) * w * 0.39 - flee * w * 0.53;
  const y =
    ty +
    (airborne ? h * (0.058 * sin(t * 6) + 0.018 * cos(t * 13) - 0.286 * flee) : h * 0.008 * sin(local * 6));
  const speed = airborne ? 45 : 24;
  const turn = clamp((fire - 0.21) / 0.26);
  const pose =
    turn > 0 && turn < 1
      ? (name === 'roach' ? 36 : 12) + Math.floor(turn * 6)
      : Math.floor((local + flee * 0.59) * speed) % 12;
  const face = turn < 1 ? 1 : -1;
  animal(
    ctx,
    name,
    pose,
    x,
    y,
    w * size,
    face,
    ease((x / w + 0.025) / 0.164),
    airborne,
    airborne ? 0.1 * sin(t * 9) : 0
  );
  mist(fire, ox, oy, tx - ox, col - oy);
}

function render() {
  if (!w || !h || !ctx) return;
  const scene = scenes[index];
  const id = scene.dataset.id;
  const pack = scene.querySelector('.display-pack');
  const spray = id === 'spray';
  const duration = spray ? 15.3 : id === 'chalk' ? 8 : id.startsWith('trans-') ? 11 : 9.65;
  if (elapsed >= duration) {
    if (manual) elapsed = 0;
    else return select(index + 1);
  }
  const t = paused && elapsed === 0 ? (spray ? 1.1 : 5.53) : elapsed;
  ctx.clearRect(0, 0, w, h);
  if (spray) sprayScene(pack, t);
  else baitScene(scene, id, pack, t);
}

function select(next, chosen = false) {
  manual = chosen;
  index = (next + scenes.length) % scenes.length;
  const id = scenes[index].dataset.id;
  hero.dataset.scene = id;
  scenes.forEach((scene, i) => (scene.hidden = i !== index));
  hero.querySelectorAll('.pitch').forEach((el) => (el.hidden = el.dataset.for !== id));
  hero
    .querySelectorAll('.controls button')
    .forEach((button) => button.setAttribute('aria-pressed', button.dataset.select === id));
  elapsed = 0;
  render();
}

function tick(now) {
  if (lastTime && now - lastTime < 1000 / 60 - 1) {
    frame = requestAnimationFrame(tick);
    return;
  }
  elapsed += lastTime ? Math.min(0.08, (now - lastTime) / 1000) : 0;
  lastTime = now;
  render();
  frame = requestAnimationFrame(tick);
}
function schedule() {
  cancelAnimationFrame(frame);
  lastTime = null;
  if (!paused && visible && !document.hidden && !document.querySelector('dialog[open]')) {
    frame = requestAnimationFrame(tick);
  }
}

function setPaused(value) {
  paused = value;
  hero.classList.toggle('paused', value);
  pause.setAttribute('aria-label', value ? 'Play animation' : 'Pause animation');
  render();
  schedule();
}
pause.addEventListener('click', () => setPaused(!paused));
hero.querySelector('[data-replay]').addEventListener('click', () => {
  elapsed = 0;
  manual = true;
  setPaused(false);
});
hero.querySelectorAll('[data-select]').forEach((button) =>
  button.addEventListener('click', () => {
    select(
      scenes.findIndex((scene) => scene.dataset.id === button.dataset.select),
      true
    );
  })
);
hero.addEventListener('focusin', (event) => {
  if (event.target.matches('.scene :focus-visible,.pitch :focus-visible')) setPaused(true);
});
firstPose
  .then(render)
  .catch(() => {})
  .finally(() => preloadSpray().then(render));
let touch;
stage.addEventListener('touchstart', (e) => (touch = e.touches[0]), { passive: true });
stage.addEventListener('touchend', (e) => {
  if (!touch) return;
  const delta = touch.clientX - e.changedTouches[0].clientX;
  if (Math.abs(delta) > 48 && Math.abs(touch.clientY - e.changedTouches[0].clientY) < 45)
    select(index + Math.sign(delta), true);
  touch = null;
});
new ResizeObserver(() => {
  const ratio = Math.min(devicePixelRatio, 2);
  w = stage.clientWidth;
  h = stage.clientHeight;
  unit = Math.min(w / 735, h / 610);
  canvas.width = w * ratio;
  canvas.height = h * ratio;
  ctx?.setTransform(ratio, 0, 0, ratio, 0, 0);
  render();
}).observe(stage);
new IntersectionObserver(([entry]) => {
  visible = entry.isIntersecting;
  schedule();
}).observe(hero);
document.addEventListener('visibilitychange', schedule);
reduced.addEventListener('change', () => setPaused(reduced.matches));
const changes = new MutationObserver(schedule);
document
  .querySelectorAll('dialog')
  .forEach((dialog) => changes.observe(dialog, { attributes: true, attributeFilter: ['open'] }));
setPaused(paused);

let selectedReel;
let language = 'en';
const languages = player.querySelectorAll('[data-language]');
function play(lang) {
  language = lang;
  languages.forEach((option) => option.setAttribute('aria-pressed', option.dataset.language === lang));
  video.src = selectedReel.href.replace(/-en\.mp4$/, '-' + lang + '.mp4');
  video.lang = lang;
  video.play().catch(() => {}); // Native controls remain available if autoplay is blocked.
}
languages.forEach((option) => option.addEventListener('click', () => play(option.dataset.language)));
document.querySelectorAll('[data-demo]').forEach((link) =>
  link.addEventListener('click', (event) => {
    if (!link.dataset.demo) return;
    event.preventDefault();
    selectedReel = document.querySelector(`.reel[data-demo="${link.dataset.demo}"]`);
    player.querySelector('[data-quote]').dataset.quote = selectedReel.dataset.for;
    player.showModal();
    play(language);
  })
);
player.addEventListener('close', () => {
  video.pause();
  video.removeAttribute('src');
  video.load();
});
