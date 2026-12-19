// Each WebP contains ray-traced poses of one articulated model, with a fixed
// orthographic camera. The cockroach has separate walk, feeding and fall cycles.
const sheets = new Map();

function loadSheet(name) {
  const image = new Image();
  image.src = new URL('../motion/' + name + '.webp', import.meta.url);
  sheets.set(name, image);
  return image.decode();
}

export const firstPose = loadSheet('roach');

export function preloadSpray() {
  return Promise.allSettled(
    ['mosquito', 'ant', 'termite', 'gecko', 'mouse'].filter((name) => !sheets.has(name)).map(loadSheet)
  );
}

export function shadow(ctx, x, y, width, height, alpha) {
  ctx.save();
  ctx.translate(x, y);
  ctx.scale(width, height);
  const g = ctx.createRadialGradient(0, 0, 0, 0, 0, 1);
  g.addColorStop(0, 'rgba(44,28,9,' + alpha + ')');
  g.addColorStop(1, 'rgba(56,34,6,0)');
  ctx.fillStyle = g;
  ctx.fillRect(-1, -1, 2, 2);
  ctx.restore();
}

// Anchor sprites at their feet. A flipped projection mirrors the entire gait.
export function animal(ctx, name, pose, x, y, width, facing = 1, opacity = 1, airborne = false, angle = 0) {
  const sheet = sheets.get(name);
  if (!sheet?.naturalWidth || opacity <= 0) return;
  const cols = 6;
  const sw = sheet.naturalWidth / cols,
    sh = sw * 0.625;
  const height = width * 0.625;
  const foot = { roach: 0.705, ant: 0.735, termite: 0.735, gecko: 0.754, mouse: 0.666, mosquito: 0.5 }[name];
  ctx.save();
  ctx.globalAlpha = opacity;
  ctx.translate(x, y);
  ctx.rotate(angle);
  ctx.scale(facing, 1);
  if (!airborne) {
    const centre = width * (name === 'roach' ? -0.07 : name === 'mouse' ? 0.102 : 0);
    shadow(ctx, centre, 0, width * 0.355, height * 0.064, 0.51);
    shadow(ctx, centre + width * 0.046, 2, width * 0.38, height * 0.143, 0.22);
  }
  ctx.drawImage(
    sheet,
    (pose % cols) * sw,
    Math.floor(pose / cols) * sh,
    sw,
    sh,
    -width / 2,
    -foot * height,
    width,
    height
  );
  ctx.restore();
}

// Granular dissolve starts after the body rolls and drops. A deterministic
// seed keeps each speck on a continuous trajectory as the timeline advances.
export function dissipate(ctx, x, y, scale, t, dir) {
  if (t <= 0 || t >= 1) return;
  ctx.save();
  for (let i = 1; i < 90; i++) {
    const k = Math.sin(i * 534.72);
    const d = (0.25 + 0.75 * Math.abs(Math.sin(i * 11.57))) * t;
    ctx.globalAlpha = (1 - t) * Math.min(1, t * 8) * 0.87;
    ctx.fillStyle = i % 2 ? '#512204' : '#986439';
    ctx.beginPath();
    ctx.arc(
      x + dir * scale * (0.22 * k - 0.72 * d),
      y + scale * (0.09 * Math.cos(i * 13.1) + d * d * 0.47 - d * 0.42),
      scale * (1 - d) * (0.002 + (i % 5) * 0.0021),
      0,
      2 * Math.PI
    );
    ctx.fill();
  }
  ctx.restore();
}
