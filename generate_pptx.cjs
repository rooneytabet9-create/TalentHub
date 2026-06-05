const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');

// Install required package
try {
  execSync('npm list pptxgenjs', { stdio: 'ignore' });
} catch (e) {
  console.log('Installing pptxgenjs...');
  execSync('npm install pptxgenjs --no-save', { stdio: 'inherit' });
}

const PptxGenJS = require('pptxgenjs');

const pres = new PptxGenJS();

// ─── Theme colors (White / Light mode) ───
const PURPLE      = '6366F1';
const DARK        = 'FFFFFF';   // slide background → white
const DARK2       = 'EEF2FF';   // secondary bg → light indigo
const WHITE       = '1E293B';   // main text → dark navy
const LIGHT_GRAY  = 'F1F5F9';
const ACCENT      = 'A855F7';
const SUCCESS     = '10B981';
const WARN        = 'F59E0B';
const DANGER      = 'EF4444';
const MID_GRAY    = '64748B';   // body text → medium slate
const TEXT_DIM    = '94A3B8';   // dimmed text → light slate

pres.layout = 'LAYOUT_WIDE';  // 13.33 x 7.5 inches

// ─── Helper functions ────────────────────────────────────────────
function addGradientBg(slide) {
  slide.addShape(pres.ShapeType.rect, {
    x: 0, y: 0, w: '100%', h: '100%',
    fill: { type: 'solid', color: DARK },
    line: { color: DARK }
  });
}

function addAccentBar(slide, color = PURPLE) {
  slide.addShape(pres.ShapeType.rect, {
    x: 0, y: 0, w: 0.06, h: '100%',
    fill: { type: 'solid', color: color },
    line: { color: color }
  });
}

function addSectionTag(slide, text, x = 0.4, y = 0.25) {
  slide.addShape(pres.ShapeType.rect, {
    x: x, y: y, w: 1.6, h: 0.32,
    fill: { type: 'solid', color: PURPLE },
    line: { color: PURPLE },
    rectRadius: 0.1,
  });
  slide.addText(text, {
    x: x, y: y, w: 1.6, h: 0.32,
    fontSize: 8, bold: true, color: WHITE,
    align: 'center', valign: 'middle'
  });
}

function addSlideTitle(slide, title, x = 0.4, y = 0.7) {
  slide.addText(title, {
    x: x, y: y, w: 12.5, h: 0.7,
    fontSize: 28, bold: true, color: WHITE,
    fontFace: 'Calibri'
  });
}

function addDivider(slide, y = 1.5) {
  slide.addShape(pres.ShapeType.rect, {
    x: 0.4, y: y, w: 12.5, h: 0.025,
    fill: { type: 'solid', color: 'CBD5E1' },
    line: { color: 'CBD5E1' }
  });
}

function addCard(slide, x, y, w, h, title, body, icon = '') {
  // Card background
  slide.addShape(pres.ShapeType.rect, {
    x, y, w, h,
    fill: { type: 'solid', color: 'F8FAFC' },
    line: { color: 'E2E8F0', pt: 1 },
    rectRadius: 0.12,
    shadow: { type: 'outer', blur: 8, offset: 3, angle: 45, color: '94A3B8', opacity: 0.15 }
  });
  if (icon) {
    slide.addText(icon, { x: x + 0.2, y: y + 0.15, w: 0.5, h: 0.4, fontSize: 18 });
  }
  slide.addText(title, {
    x: x + 0.25, y: y + 0.15, w: w - 0.4, h: 0.45,
    fontSize: 11, bold: true, color: WHITE, fontFace: 'Calibri'
  });
  slide.addText(body, {
    x: x + 0.25, y: y + 0.55, w: w - 0.4, h: h - 0.7,
    fontSize: 9, color: MID_GRAY, fontFace: 'Calibri', breakLine: true
  });
}

function addMetricCard(slide, x, y, w, h, value, label, color = PURPLE) {
  slide.addShape(pres.ShapeType.rect, {
    x, y, w, h,
    fill: { type: 'solid', color: 'F8FAFC' },
    line: { color: color, pt: 1.5 },
    rectRadius: 0.12,
    shadow: { type: 'outer', blur: 6, offset: 2, angle: 45, color: '94A3B8', opacity: 0.12 }
  });
  // top accent line
  slide.addShape(pres.ShapeType.rect, {
    x: x + 0.15, y: y, w: w - 0.3, h: 0.04,
    fill: { type: 'solid', color: color },
    line: { color: color }
  });
  slide.addText(value, {
    x, y: y + 0.2, w, h: 0.55,
    fontSize: 28, bold: true, color: color,
    align: 'center', fontFace: 'Calibri'
  });
  slide.addText(label, {
    x, y: y + 0.7, w, h: 0.4,
    fontSize: 10, color: MID_GRAY,
    align: 'center', fontFace: 'Calibri'
  });
}

// ════════════════════════════════════════════════════════════
// SLIDE 1 — TITLE SLIDE
// ════════════════════════════════════════════════════════════
{
  const slide = pres.addSlide();
  addGradientBg(slide);

  // Decorative circles
  slide.addShape(pres.ShapeType.ellipse, {
    x: 10.5, y: -1.2, w: 4, h: 4,
    fill: { type: 'solid', color: PURPLE },
    line: { color: PURPLE }, transparency: 80
  });
  slide.addShape(pres.ShapeType.ellipse, {
    x: -1.5, y: 5.5, w: 3, h: 3,
    fill: { type: 'solid', color: ACCENT },
    line: { color: ACCENT }, transparency: 85
  });

  // Brand badge
  slide.addShape(pres.ShapeType.rect, {
    x: 0.5, y: 0.4, w: 2.2, h: 0.45,
    fill: { type: 'solid', color: PURPLE },
    line: { color: PURPLE }, rectRadius: 0.08
  });
  slide.addText('🚀  TALENTHUB  RMS', {
    x: 0.5, y: 0.4, w: 2.2, h: 0.45,
    fontSize: 9, bold: true, color: WHITE, align: 'center'
  });

  // Main title
  slide.addText('TalentHub', {
    x: 0.5, y: 1.3, w: 9, h: 1.2,
    fontSize: 64, bold: true, color: WHITE,
    fontFace: 'Calibri',
    shadow: { type: 'outer', blur: 20, offset: 6, angle: 45, color: PURPLE, opacity: 0.5 }
  });

  // Purple accent word
  slide.addText('Recruitment Management System', {
    x: 0.5, y: 2.4, w: 9, h: 0.6,
    fontSize: 22, bold: false, color: PURPLE, fontFace: 'Calibri'
  });

  // Tagline
  slide.addText('Connecter les talents avec les entreprises — Une plateforme unifiée pour recruteurs et freelancers', {
    x: 0.5, y: 3.1, w: 9, h: 0.55,
    fontSize: 13, color: MID_GRAY, fontFace: 'Calibri', italic: true
  });

  // Divider
  slide.addShape(pres.ShapeType.rect, {
    x: 0.5, y: 3.8, w: 4, h: 0.04,
    fill: { type: 'solid', color: PURPLE }, line: { color: PURPLE }
  });

  // Tech stack pills
  const pills = ['Laravel 11', 'PHP 8.2', 'MySQL / SQLite', 'Blade Templates', 'Vite.js'];
  pills.forEach((pill, i) => {
    const px = 0.5 + i * 2.1;
    slide.addShape(pres.ShapeType.rect, {
      x: px, y: 4.1, w: 1.95, h: 0.35,
      fill: { type: 'solid', color: 'EEF2FF' },
      line: { color: PURPLE, pt: 1 }, rectRadius: 0.1
    });
    slide.addText(pill, {
      x: px, y: 4.1, w: 1.95, h: 0.35,
      fontSize: 8, bold: true, color: PURPLE, align: 'center'
    });
  });

  // Bottom info
  slide.addText('Projet Académique — Juin 2026', {
    x: 0.5, y: 6.8, w: 5, h: 0.35,
    fontSize: 10, color: TEXT_DIM
  });
  slide.addText('© TalentHub RMS', {
    x: 8, y: 6.8, w: 4.8, h: 0.35,
    fontSize: 10, color: TEXT_DIM, align: 'right'
  });
}

// ════════════════════════════════════════════════════════════
// SLIDE 2 — SOMMAIRE
// ════════════════════════════════════════════════════════════
{
  const slide = pres.addSlide();
  addGradientBg(slide);
  addAccentBar(slide);
  addSectionTag(slide, '📋  PLAN');
  addSlideTitle(slide, 'Sommaire de la Présentation', 0.4, 0.65);
  addDivider(slide, 1.45);

  const items = [
    { num: '01', title: 'Présentation du Projet', desc: 'Contexte, problématique et objectifs' },
    { num: '02', title: 'Architecture & Stack Technique', desc: 'Laravel, base de données, structure MVC' },
    { num: '03', title: 'Rôles & Fonctionnalités', desc: 'Admin, Entreprise, Freelancer' },
    { num: '04', title: 'Modules Clés', desc: 'Jobs, Candidatures, Interviews, Rapports' },
    { num: '05', title: 'Sécurité & Authentification', desc: 'Middleware, CSRF, hachage bcrypt' },
    { num: '06', title: 'Base de Données', desc: 'Schéma, relations et migrations' },
    { num: '07', title: 'Perspectives & Évolutions', desc: 'Fonctionnalités futures et améliorations' },
  ];

  items.forEach((item, i) => {
    const row = Math.floor(i / 2);
    const col = i % 2;
    const x = 0.4 + col * 6.4;
    const y = 1.65 + row * 1.45;
    const w = 6.1;
    const h = 1.3;

    slide.addShape(pres.ShapeType.rect, {
      x, y, w, h,
      fill: { type: 'solid', color: 'F8FAFC' },
      line: { color: 'E2E8F0', pt: 1 }, rectRadius: 0.12,
      shadow: { type: 'outer', blur: 6, offset: 2, angle: 45, color: '94A3B8', opacity: 0.1 }
    });
    // Number badge
    slide.addShape(pres.ShapeType.rect, {
      x: x + 0.12, y: y + 0.15, w: 0.5, h: 0.5,
      fill: { type: 'solid', color: PURPLE }, line: { color: PURPLE }, rectRadius: 0.08
    });
    slide.addText(item.num, {
      x: x + 0.12, y: y + 0.15, w: 0.5, h: 0.5,
      fontSize: 12, bold: true, color: WHITE, align: 'center', valign: 'middle'
    });
    slide.addText(item.title, {
      x: x + 0.75, y: y + 0.15, w: w - 0.9, h: 0.45,
      fontSize: 12, bold: true, color: WHITE
    });
    slide.addText(item.desc, {
      x: x + 0.75, y: y + 0.58, w: w - 0.9, h: 0.35,
      fontSize: 9, color: MID_GRAY
    });

    // Bottom accent line
    if (i === items.length - 1 && items.length % 2 !== 0) {
      // Last item alone — make it full width
    }
  });
}

// ════════════════════════════════════════════════════════════
// SLIDE 3 — PRÉSENTATION DU PROJET
// ════════════════════════════════════════════════════════════
{
  const slide = pres.addSlide();
  addGradientBg(slide);
  addAccentBar(slide);
  addSectionTag(slide, '01  CONTEXTE');
  addSlideTitle(slide, 'Présentation du Projet TalentHub');
  addDivider(slide);

  // Left column — problem
  slide.addShape(pres.ShapeType.rect, {
    x: 0.4, y: 1.65, w: 5.9, h: 2.0,
    fill: { type: 'solid', color: 'FFF5F5' },
    line: { color: DANGER, pt: 1.5 }, rectRadius: 0.12
  });
  slide.addText('❌  Problématique', {
    x: 0.6, y: 1.75, w: 5.5, h: 0.4,
    fontSize: 13, bold: true, color: DANGER
  });
  const problems = [
    '• Processus de recrutement fragmenté et manuel',
    '• Difficultés à connecter freelancers & entreprises',
    '• Pas de suivi centralisé des candidatures',
    '• Manque de transparence dans le pipeline RH',
  ];
  slide.addText(problems.join('\n'), {
    x: 0.6, y: 2.18, w: 5.5, h: 1.35,
    fontSize: 10, color: MID_GRAY, breakLine: true, lineSpacingMultiple: 1.5
  });

  // Right column — solution
  slide.addShape(pres.ShapeType.rect, {
    x: 6.6, y: 1.65, w: 6.1, h: 2.0,
    fill: { type: 'solid', color: 'F0FDF4' },
    line: { color: SUCCESS, pt: 1.5 }, rectRadius: 0.12
  });
  slide.addText('✅  Notre Solution', {
    x: 6.8, y: 1.75, w: 5.7, h: 0.4,
    fontSize: 13, bold: true, color: SUCCESS
  });
  const solutions = [
    '• Plateforme SaaS unifiée pour tous les acteurs',
    '• 3 rôles distincts : Admin, Entreprise, Freelancer',
    '• Suivi complet : offres → candidatures → entretiens',
    '• Interface moderne et responsive',
  ];
  slide.addText(solutions.join('\n'), {
    x: 6.8, y: 2.18, w: 5.7, h: 1.35,
    fontSize: 10, color: MID_GRAY, breakLine: true, lineSpacingMultiple: 1.5
  });

  // Objectives
  slide.addText('🎯  Objectifs du Projet', {
    x: 0.4, y: 3.85, w: 12.5, h: 0.4,
    fontSize: 14, bold: true, color: WHITE
  });

  const objectives = [
    { icon: '🔐', text: 'Authentification sécurisée multi-rôles' },
    { icon: '📋', text: 'Gestion complète des offres d\'emploi' },
    { icon: '👥', text: 'Profils développeurs & matching' },
    { icon: '📊', text: 'Tableau de bord analytique' },
    { icon: '🔄', text: 'Pipeline de recrutement end-to-end' },
    { icon: '🏢', text: 'Gestion des entreprises partenaires' },
  ];
  objectives.forEach((obj, i) => {
    const col = i % 3;
    const row = Math.floor(i / 3);
    const x = 0.4 + col * 4.2;
    const y = 4.35 + row * 0.85;
    slide.addShape(pres.ShapeType.rect, {
      x, y, w: 4.0, h: 0.7,
      fill: { type: 'solid', color: 'F8FAFC' },
      line: { color: 'E2E8F0', pt: 1 }, rectRadius: 0.08
    });
    slide.addText(`${obj.icon}  ${obj.text}`, {
      x: x + 0.15, y, w: 3.7, h: 0.7,
      fontSize: 9.5, color: WHITE, valign: 'middle'
    });
  });
}

// ════════════════════════════════════════════════════════════
// SLIDE 4 — ARCHITECTURE TECHNIQUE
// ════════════════════════════════════════════════════════════
{
  const slide = pres.addSlide();
  addGradientBg(slide);
  addAccentBar(slide);
  addSectionTag(slide, '02  ARCHITECTURE');
  addSlideTitle(slide, 'Stack Technique & Architecture MVC');
  addDivider(slide);

  // MVC diagram
  const layers = [
    { label: 'ROUTES', detail: 'web.php\nGuest / Auth Middleware', color: WARN, x: 0.4 },
    { label: 'CONTROLLERS', detail: 'RmsController\nEnterpriseController\nJobController\nAuthController', color: PURPLE, x: 3.7 },
    { label: 'MODELS', detail: 'User · Enterprise\nJob · Application\nDeveloperProfile', color: SUCCESS, x: 7.0 },
    { label: 'VIEWS (Blade)', detail: 'Dashboard · Jobs\nInterviews · Reports\nAdmin · Auth', color: ACCENT, x: 10.3 },
  ];

  layers.forEach((layer, i) => {
    slide.addShape(pres.ShapeType.rect, {
      x: layer.x, y: 1.6, w: 2.9, h: 2.5,
      fill: { type: 'solid', color: 'F8FAFC' },
      line: { color: layer.color, pt: 2 }, rectRadius: 0.12,
      shadow: { type: 'outer', blur: 6, offset: 2, angle: 45, color: '94A3B8', opacity: 0.1 }
    });
    // Top color bar
    slide.addShape(pres.ShapeType.rect, {
      x: layer.x, y: 1.6, w: 2.9, h: 0.08,
      fill: { type: 'solid', color: layer.color }, line: { color: layer.color }
    });
    slide.addText(layer.label, {
      x: layer.x + 0.1, y: 1.7, w: 2.7, h: 0.45,
      fontSize: 10, bold: true, color: layer.color, align: 'center'
    });
    slide.addText(layer.detail, {
      x: layer.x + 0.1, y: 2.2, w: 2.7, h: 1.8,
      fontSize: 9, color: MID_GRAY, align: 'center', breakLine: true, lineSpacingMultiple: 1.6
    });

    // Arrow between layers
    if (i < layers.length - 1) {
      slide.addShape(pres.ShapeType.rect, {
        x: layer.x + 2.9, y: 2.8, w: 0.4, h: 0.04,
        fill: { type: 'solid', color: 'CBD5E1' }, line: { color: 'CBD5E1' }
      });
    }
  });

  // DB section
  slide.addShape(pres.ShapeType.rect, {
    x: 0.4, y: 4.3, w: 12.5, h: 0.04,
    fill: { type: 'solid', color: 'CBD5E1' }, line: { color: 'CBD5E1' }
  });
  slide.addText('🗄️  Base de Données', {
    x: 0.4, y: 4.45, w: 4, h: 0.4,
    fontSize: 13, bold: true, color: WHITE
  });

  const tables = ['users', 'enterprises', 'job_postings', 'developer_profiles', 'applications', 'cache / jobs (queues)'];
  tables.forEach((table, i) => {
    const x = 0.4 + (i % 3) * 4.2;
    const y = 4.95 + Math.floor(i / 3) * 0.55;
    slide.addShape(pres.ShapeType.rect, {
      x, y, w: 4.0, h: 0.42,
      fill: { type: 'solid', color: 'EEF2FF' },
      line: { color: PURPLE, pt: 1 }, rectRadius: 0.06
    });
    slide.addText(`📦  ${table}`, {
      x: x + 0.15, y, w: 3.7, h: 0.42,
      fontSize: 9.5, color: PURPLE, valign: 'middle', bold: true
    });
  });
}

// ════════════════════════════════════════════════════════════
// SLIDE 5 — RÔLES UTILISATEURS
// ════════════════════════════════════════════════════════════
{
  const slide = pres.addSlide();
  addGradientBg(slide);
  addAccentBar(slide);
  addSectionTag(slide, '03  RÔLES');
  addSlideTitle(slide, 'Système de Rôles & Permissions');
  addDivider(slide);

  const roles = [
    {
      icon: '👑',
      title: 'Admin',
      color: WARN,
      perms: ['Gérer les entreprises (CRUD complet)', 'Créer des comptes entreprise', 'Activer / Suspendre des comptes', 'Accès à toutes les statistiques', 'Gestion des utilisateurs'],
      route: '/admin/enterprises'
    },
    {
      icon: '🏢',
      title: 'Entreprise',
      color: PURPLE,
      perms: ['Publier des offres d\'emploi', 'Tableau de bord dédié', 'Gérer les candidatures reçues', 'Filtrer et contacter les candidats', 'Suivre les statuts d\'entretien'],
      route: '/admin/enterprises (dashboard)'
    },
    {
      icon: '💼',
      title: 'Freelancer',
      color: SUCCESS,
      perms: ['Parcourir les offres disponibles', 'Postuler aux offres en un clic', 'Gérer son profil développeur', 'Suivre ses candidatures', 'Voir les offres acceptées / refusées'],
      route: '/dashboard'
    },
  ];

  roles.forEach((role, i) => {
    const x = 0.4 + i * 4.3;
    const y = 1.6;
    const w = 4.15;
    const h = 5.2;

    // Card
    slide.addShape(pres.ShapeType.rect, {
      x, y, w, h,
      fill: { type: 'solid', color: 'F8FAFC' },
      line: { color: role.color, pt: 1.5 }, rectRadius: 0.14,
      shadow: { type: 'outer', blur: 8, offset: 3, angle: 45, color: '94A3B8', opacity: 0.12 }
    });
    // Top bar
    slide.addShape(pres.ShapeType.rect, {
      x, y, w, h: 0.08,
      fill: { type: 'solid', color: role.color }, line: { color: role.color }
    });

    // Icon + Title
    slide.addText(role.icon, {
      x: x + 0.1, y: y + 0.18, w: w - 0.2, h: 0.6,
      fontSize: 28, align: 'center'
    });
    slide.addText(role.title, {
      x: x + 0.1, y: y + 0.82, w: w - 0.2, h: 0.5,
      fontSize: 18, bold: true, color: role.color, align: 'center'
    });

    // Divider
    slide.addShape(pres.ShapeType.rect, {
      x: x + 0.3, y: y + 1.38, w: w - 0.6, h: 0.025,
      fill: { type: 'solid', color: 'CBD5E1' }, line: { color: 'CBD5E1' }
    });

    // Permissions
    role.perms.forEach((perm, j) => {
      slide.addText(`✓  ${perm}`, {
        x: x + 0.25, y: y + 1.55 + j * 0.58, w: w - 0.4, h: 0.5,
        fontSize: 9.5, color: j % 2 === 0 ? WHITE : MID_GRAY,
        lineSpacingMultiple: 1.2
      });
    });

    // Route pill
    slide.addShape(pres.ShapeType.rect, {
      x: x + 0.2, y: y + 4.6, w: w - 0.4, h: 0.35,
      fill: { type: 'solid', color: 'EEF2FF' },
      line: { color: role.color, pt: 1 }, rectRadius: 0.08
    });
    slide.addText(role.route, {
      x: x + 0.2, y: y + 4.6, w: w - 0.4, h: 0.35,
      fontSize: 7.5, color: role.color, align: 'center', valign: 'middle', bold: true
    });
  });
}

// ════════════════════════════════════════════════════════════
// SLIDE 6 — MODULES CLÉS
// ════════════════════════════════════════════════════════════
{
  const slide = pres.addSlide();
  addGradientBg(slide);
  addAccentBar(slide);
  addSectionTag(slide, '04  MODULES');
  addSlideTitle(slide, 'Modules Fonctionnels du Système');
  addDivider(slide);

  const modules = [
    {
      icon: '💼', title: 'Gestion des Offres',
      points: ['Création d\'offres avec titre, département,\nlocalisation et type (CDI, CDD, Stage)',
               'Salaire min/max en FCFA', 'Date limite de candidature', 'Statut : Draft / Published'],
      color: PURPLE
    },
    {
      icon: '👤', title: 'Profil Développeur',
      points: ['Profil complet avec compétences', 'Disponibilité et préférences', 'Historique de candidatures', 'Mise à jour en temps réel'],
      color: SUCCESS
    },
    {
      icon: '📨', title: 'Candidatures',
      points: ['Postuler en un clic depuis le dashboard', 'Vue entreprise : tous les candidats', 'Statuts : Pending → Review → Interview\n→ Accepted / Rejected', 'Alerte SweetAlert2 de confirmation'],
      color: ACCENT
    },
    {
      icon: '🗓️', title: 'Entretiens',
      points: ['Vue filtrée par statut interview', 'Filtres : recherche, date, département', 'Compteurs : pending / interview / accepté', 'Gestion par rôle (Enterprise / Freelancer)'],
      color: WARN
    },
    {
      icon: '📊', title: 'Rapports & Stats',
      points: ['KPIs en temps réel sur le dashboard', 'Jobs disponibles, postulés, refusés', 'Métriques entreprise : open jobs,\napplicants récents', 'Statuts des candidatures agrégés'],
      color: DANGER
    },
    {
      icon: '🏢', title: 'Gestion Entreprises',
      points: ['CRUD complet (Admin uniquement)', 'Upload de logo (JPEG/PNG, max 2MB)', 'Statuts : Active / Inactive / Suspended', 'Création auto du compte utilisateur lié'],
      color: '06B6D4'
    },
  ];

  modules.forEach((mod, i) => {
    const col = i % 3;
    const row = Math.floor(i / 3);
    const x = 0.4 + col * 4.25;
    const y = 1.65 + row * 2.7;
    const w = 4.1;
    const h = 2.55;

    slide.addShape(pres.ShapeType.rect, {
      x, y, w, h,
      fill: { type: 'solid', color: 'F8FAFC' },
      line: { color: mod.color, pt: 1 }, rectRadius: 0.12,
      shadow: { type: 'outer', blur: 6, offset: 2, angle: 45, color: '94A3B8', opacity: 0.1 }
    });
    slide.addShape(pres.ShapeType.rect, {
      x, y, w, h: 0.06,
      fill: { type: 'solid', color: mod.color }, line: { color: mod.color }
    });
    slide.addText(`${mod.icon}  ${mod.title}`, {
      x: x + 0.15, y: y + 0.12, w: w - 0.25, h: 0.45,
      fontSize: 11, bold: true, color: mod.color
    });
    slide.addShape(pres.ShapeType.rect, {
      x: x + 0.15, y: y + 0.6, w: w - 0.3, h: 0.02,
      fill: { type: 'solid', color: 'E2E8F0' }, line: { color: 'E2E8F0' }
    });
    mod.points.forEach((pt, j) => {
      slide.addText(`• ${pt}`, {
        x: x + 0.15, y: y + 0.72 + j * 0.43, w: w - 0.3, h: 0.42,
        fontSize: 8.5, color: j % 2 === 0 ? WHITE : MID_GRAY, breakLine: true
      });
    });
  });
}

// ════════════════════════════════════════════════════════════
// SLIDE 7 — SÉCURITÉ & AUTH
// ════════════════════════════════════════════════════════════
{
  const slide = pres.addSlide();
  addGradientBg(slide);
  addAccentBar(slide);
  addSectionTag(slide, '05  SÉCURITÉ');
  addSlideTitle(slide, 'Authentification & Sécurité');
  addDivider(slide);

  // Auth flow
  slide.addText('🔄  Flux d\'Authentification', {
    x: 0.4, y: 1.6, w: 6, h: 0.4,
    fontSize: 13, bold: true, color: WHITE
  });

  const flow = [
    { label: 'Visiteur', sub: '/login ou /register', color: MID_GRAY },
    { label: 'Validation', sub: 'Email + Password\n(Règles Laravel)', color: WARN },
    { label: 'Session', sub: 'Créée en DB\nAuth middleware actif', color: PURPLE },
    { label: 'Redirection', sub: 'Rôle détecté\n→ bonne vue', color: SUCCESS },
  ];

  flow.forEach((step, i) => {
    const x = 0.4 + i * 3.15;
    slide.addShape(pres.ShapeType.rect, {
      x, y: 2.1, w: 2.9, h: 1.3,
      fill: { type: 'solid', color: 'F8FAFC' },
      line: { color: step.color, pt: 1.5 }, rectRadius: 0.1
    });
    slide.addText(step.label, {
      x: x + 0.1, y: 2.2, w: 2.7, h: 0.4,
      fontSize: 12, bold: true, color: step.color, align: 'center'
    });
    slide.addText(step.sub, {
      x: x + 0.1, y: 2.62, w: 2.7, h: 0.7,
      fontSize: 8.5, color: MID_GRAY, align: 'center', breakLine: true
    });
    if (i < flow.length - 1) {
      slide.addText('→', {
        x: x + 2.9, y: 2.6, w: 0.25, h: 0.3,
        fontSize: 16, color: PURPLE, align: 'center'
      });
    }
  });

  // Security features
  slide.addText('🛡️  Mesures de Sécurité Implémentées', {
    x: 0.4, y: 3.6, w: 8, h: 0.4,
    fontSize: 13, bold: true, color: WHITE
  });

  const secFeatures = [
    { icon: '🔑', title: 'Protection CSRF', desc: 'Token @csrf sur tous les formulaires' },
    { icon: '🔒', title: 'Hachage bcrypt', desc: 'Mots de passe jamais stockés en clair' },
    { icon: '🛂', title: 'Middleware Auth', desc: 'Routes protégées, redirect si non authentifié' },
    { icon: '✅', title: 'Validation Server', desc: 'Toutes les entrées validées côté serveur' },
    { icon: '📧', title: 'Email Unique', desc: 'Contrainte d\'unicité sur les emails' },
    { icon: '📁', title: 'Upload sécurisé', desc: 'Logos validés : image uniquement, 2MB max' },
  ];

  secFeatures.forEach((feat, i) => {
    const col = i % 3;
    const row = Math.floor(i / 3);
    const x = 0.4 + col * 4.2;
    const y = 4.15 + row * 1.05;

    slide.addShape(pres.ShapeType.rect, {
      x, y, w: 4.0, h: 0.9,
      fill: { type: 'solid', color: 'F8FAFC' },
      line: { color: 'E2E8F0', pt: 1 }, rectRadius: 0.08
    });
    slide.addText(feat.icon, { x: x + 0.12, y: y + 0.1, w: 0.5, h: 0.7, fontSize: 18, valign: 'middle' });
    slide.addText(feat.title, {
      x: x + 0.65, y: y + 0.08, w: 3.2, h: 0.38,
      fontSize: 10, bold: true, color: WHITE
    });
    slide.addText(feat.desc, {
      x: x + 0.65, y: y + 0.46, w: 3.2, h: 0.38,
      fontSize: 8.5, color: MID_GRAY
    });
  });
}

// ════════════════════════════════════════════════════════════
// SLIDE 8 — BASE DE DONNÉES
// ════════════════════════════════════════════════════════════
{
  const slide = pres.addSlide();
  addGradientBg(slide);
  addAccentBar(slide);
  addSectionTag(slide, '06  BASE DE DONNÉES');
  addSlideTitle(slide, 'Schéma & Relations de la Base de Données');
  addDivider(slide);

  const tables = [
    {
      name: 'users', color: WARN, x: 0.4, y: 1.65, fields: [
        'id (PK)', 'name', 'email (unique)', 'password (bcrypt)', 'role (admin|enterprise|user)', 'remember_token', 'timestamps'
      ]
    },
    {
      name: 'enterprises', color: PURPLE, x: 4.35, y: 1.65, fields: [
        'id (PK)', 'user_id (FK → users)', 'name / email / phone', 'website / description', 'industry / company_size', 'address / city / country', 'logo / status / timestamps'
      ]
    },
    {
      name: 'job_postings', color: SUCCESS, x: 8.3, y: 1.65, fields: [
        'id (PK)', 'enterprise_id (FK)', 'title / department', 'location / employment_type', 'salary_min / salary_max', 'description / requirements', 'deadline / status / timestamps'
      ]
    },
    {
      name: 'developer_profiles', color: ACCENT, x: 0.4, y: 4.45, fields: [
        'id (PK)', 'user_id (FK → users)', 'bio / skills', 'portfolio_url', 'experience_years', 'timestamps'
      ]
    },
    {
      name: 'applications', color: DANGER, x: 4.35, y: 4.45, fields: [
        'id (PK)', 'job_id (FK → job_postings)', 'developer_profile_id (FK)', 'status (pending|review|interview\n|accepted|rejected)', 'timestamps'
      ]
    },
  ];

  tables.forEach((table) => {
    const w = 3.7;
    const h = 2.55;

    slide.addShape(pres.ShapeType.rect, {
      x: table.x, y: table.y, w, h,
      fill: { type: 'solid', color: 'F8FAFC' },
      line: { color: table.color, pt: 1.5 }, rectRadius: 0.1,
      shadow: { type: 'outer', blur: 6, offset: 2, angle: 45, color: '94A3B8', opacity: 0.1 }
    });
    slide.addShape(pres.ShapeType.rect, {
      x: table.x, y: table.y, w, h: 0.45,
      fill: { type: 'solid', color: table.color },
      line: { color: table.color }, rectRadius: 0.1
    });
    slide.addText(table.name, {
      x: table.x, y: table.y, w, h: 0.45,
      fontSize: 11, bold: true, color: WHITE, align: 'center', valign: 'middle'
    });
    table.fields.forEach((field, j) => {
      slide.addText(field, {
        x: table.x + 0.15, y: table.y + 0.52 + j * 0.3, w: w - 0.25, h: 0.3,
        fontSize: 8, color: j === 0 ? WARN : MID_GRAY, breakLine: true
      });
    });
  });

  // Relations legend
  slide.addShape(pres.ShapeType.rect, {
    x: 8.3, y: 4.45, w: 4.5, h: 2.55,
    fill: { type: 'solid', color: 'EEF2FF' },
    line: { color: 'C7D2FE', pt: 1 }, rectRadius: 0.1
  });
  slide.addText('🔗  Relations', {
    x: 8.4, y: 4.55, w: 4.3, h: 0.4,
    fontSize: 12, bold: true, color: WHITE
  });
  const rels = [
    'User ←→ Enterprise (1:1)',
    'Enterprise ←→ Job (1:N)',
    'User ←→ DeveloperProfile (1:1)',
    'Job ←→ Application (1:N)',
    'DeveloperProfile ←→ Application (1:N)',
  ];
  rels.forEach((rel, j) => {
    slide.addText(`→  ${rel}`, {
      x: 8.4, y: 5.05 + j * 0.37, w: 4.3, h: 0.35,
      fontSize: 9, color: MID_GRAY
    });
  });
}

// ════════════════════════════════════════════════════════════
// SLIDE 9 — DASHBOARD & UX
// ════════════════════════════════════════════════════════════
{
  const slide = pres.addSlide();
  addGradientBg(slide);
  addAccentBar(slide);
  addSectionTag(slide, '🎨  UX / UI');
  addSlideTitle(slide, 'Interface Utilisateur & Expérience');
  addDivider(slide);

  // KPI cards demo
  slide.addText('📊  Métriques Freelancer (Dashboard)', {
    x: 0.4, y: 1.6, w: 8, h: 0.4,
    fontSize: 13, bold: true, color: WHITE
  });

  const metrics = [
    { val: '24', label: 'Jobs\nDisponibles', color: PURPLE },
    { val: '7', label: 'Candidatures\nPostulées', color: ACCENT },
    { val: '3', label: 'En Attente', color: WARN },
    { val: '2', label: 'Acceptées', color: SUCCESS },
  ];
  metrics.forEach((m, i) => {
    addMetricCard(slide, 0.4 + i * 3.15, 2.1, 2.9, 1.35, m.val, m.label, m.color);
  });

  // Enterprise metrics
  slide.addText('🏢  Métriques Entreprise (Dashboard)', {
    x: 0.4, y: 3.6, w: 8, h: 0.4,
    fontSize: 13, bold: true, color: WHITE
  });

  const entMetrics = [
    { val: '12', label: 'Offres Publiées', color: PURPLE },
    { val: '89', label: 'Candidatures Reçues', color: ACCENT },
    { val: '15', label: 'En Entretien', color: WARN },
    { val: '6', label: 'Recrutés', color: SUCCESS },
  ];
  entMetrics.forEach((m, i) => {
    addMetricCard(slide, 0.4 + i * 3.15, 4.1, 2.9, 1.35, m.val, m.label, m.color);
  });

  // UX features
  slide.addShape(pres.ShapeType.rect, {
    x: 0.4, y: 5.6, w: 12.5, h: 1.55,
    fill: { type: 'solid', color: 'F8FAFC' },
    line: { color: 'E2E8F0', pt: 1 }, rectRadius: 0.1
  });
  const uxFeats = [
    '✨ Animations fluides & transitions CSS',
    '📱 Design responsive (mobile-first)',
    '🔔 Alertes SweetAlert2 pour confirmations',
    '🎨 Palette indigo/violet moderne',
    '🔎 Recherche & filtres avancés',
    '♿ Accessibilité via sémantique HTML5',
  ];
  uxFeats.forEach((feat, i) => {
    const col = i % 3;
    const row = Math.floor(i / 3);
    slide.addText(feat, {
      x: 0.6 + col * 4.15, y: 5.75 + row * 0.55, w: 4.0, h: 0.5,
      fontSize: 9.5, color: MID_GRAY
    });
  });
}

// ════════════════════════════════════════════════════════════
// SLIDE 10 — PERSPECTIVES & CONCLUSION
// ════════════════════════════════════════════════════════════
{
  const slide = pres.addSlide();
  addGradientBg(slide);
  addAccentBar(slide);
  addSectionTag(slide, '07  PERSPECTIVES');
  addSlideTitle(slide, 'Évolutions & Perspectives Futures');
  addDivider(slide);

  const roadmap = [
    {
      phase: 'Phase 2', color: PURPLE, items: [
        '📧 Vérification d\'email',
        '🔑 Réinitialisation de mot de passe',
        '🔗 Auth sociale (LinkedIn OAuth)',
        '📲 Double facteur (2FA)',
      ]
    },
    {
      phase: 'Phase 3', color: ACCENT, items: [
        '💳 Intégration paiement',
        '⭐ Système de notation & avis',
        '🔔 Notifications en temps réel',
        '📬 Messagerie interne',
      ]
    },
    {
      phase: 'Phase 4', color: SUCCESS, items: [
        '🤖 IA matching talent-entreprise',
        '📈 Analytics avancés',
        '🌍 Internationalisation (i18n)',
        '📱 Application mobile',
      ]
    },
  ];

  roadmap.forEach((phase, i) => {
    const x = 0.4 + i * 4.3;
    const y = 1.65;
    const w = 4.15;
    const h = 3.5;

    slide.addShape(pres.ShapeType.rect, {
      x, y, w, h,
      fill: { type: 'solid', color: 'F8FAFC' },
      line: { color: phase.color, pt: 1.5 }, rectRadius: 0.12,
      shadow: { type: 'outer', blur: 8, offset: 3, angle: 45, color: '94A3B8', opacity: 0.12 }
    });
    slide.addShape(pres.ShapeType.rect, {
      x, y, w, h: 0.06,
      fill: { type: 'solid', color: phase.color }, line: { color: phase.color }
    });
    slide.addText(phase.phase, {
      x: x + 0.15, y: y + 0.15, w: w - 0.3, h: 0.45,
      fontSize: 14, bold: true, color: phase.color, align: 'center'
    });
    phase.items.forEach((item, j) => {
      slide.addShape(pres.ShapeType.rect, {
        x: x + 0.2, y: y + 0.75 + j * 0.65, w: w - 0.4, h: 0.55,
        fill: { type: 'solid', color: 'EEF2FF' },
        line: { color: 'C7D2FE', pt: 1 }, rectRadius: 0.07
      });
      slide.addText(item, {
        x: x + 0.3, y: y + 0.75 + j * 0.65, w: w - 0.5, h: 0.55,
        fontSize: 10, color: WHITE, valign: 'middle'
      });
    });
  });

  // Conclusion banner
  slide.addShape(pres.ShapeType.rect, {
    x: 0.4, y: 5.35, w: 12.5, h: 1.8,
    fill: { type: 'solid', color: 'EEF2FF' },
    line: { color: PURPLE, pt: 1.5 }, rectRadius: 0.12
  });
  slide.addShape(pres.ShapeType.rect, {
    x: 0.4, y: 5.35, w: 12.5, h: 0.06,
    fill: { type: 'solid', color: PURPLE }, line: { color: PURPLE }
  });
  slide.addText('🏆  Bilan du Projet', {
    x: 0.6, y: 5.45, w: 6, h: 0.4,
    fontSize: 13, bold: true, color: PURPLE
  });
  const achievements = [
    '✅ Système d\'authentification complet avec 3 rôles',
    '✅ Pipeline de recrutement end-to-end opérationnel',
    '✅ Interface moderne et responsive (Blade + CSS)',
    '✅ Base de données relationnelle bien structurée',
    '✅ 10 migrations, 5 modèles, 6+ controllers',
  ];
  achievements.forEach((ach, i) => {
    const col = i % 3;
    const row = Math.floor(i / 3);
    slide.addText(ach, {
      x: 0.6 + col * 4.2, y: 5.95 + row * 0.5, w: 4.0, h: 0.45,
      fontSize: 9, color: WHITE
    });
  });
}

// ════════════════════════════════════════════════════════════
// SLIDE 11 — SLIDE FINALE
// ════════════════════════════════════════════════════════════
{
  const slide = pres.addSlide();
  addGradientBg(slide);

  // Decorative elements
  slide.addShape(pres.ShapeType.ellipse, {
    x: 9.5, y: -0.8, w: 5, h: 5,
    fill: { type: 'solid', color: PURPLE },
    line: { color: PURPLE }, transparency: 85
  });
  slide.addShape(pres.ShapeType.ellipse, {
    x: -2, y: 4, w: 4, h: 4,
    fill: { type: 'solid', color: ACCENT },
    line: { color: ACCENT }, transparency: 88
  });

  // Badge
  slide.addShape(pres.ShapeType.rect, {
    x: 5.15, y: 1.0, w: 3.0, h: 0.5,
    fill: { type: 'solid', color: PURPLE },
    line: { color: PURPLE }, rectRadius: 0.1
  });
  slide.addText('🎤  Q & A', {
    x: 5.15, y: 1.0, w: 3.0, h: 0.5,
    fontSize: 11, bold: true, color: WHITE, align: 'center'
  });

  slide.addText('Merci pour votre attention !', {
    x: 1.5, y: 1.75, w: 10.3, h: 1.0,
    fontSize: 40, bold: true, color: WHITE,
    align: 'center', fontFace: 'Calibri'
  });

  slide.addText('TalentHub RMS — Connecter les talents avec les opportunités', {
    x: 1.5, y: 2.85, w: 10.3, h: 0.55,
    fontSize: 14, color: PURPLE,
    align: 'center', fontFace: 'Calibri', italic: true
  });

  // Info cards
  const infoCards = [
    { icon: '🌐', label: 'Framework', val: 'Laravel 11' },
    { icon: '🗄️', label: 'Base de données', val: 'MySQL / SQLite' },
    { icon: '🎨', label: 'Frontend', val: 'Blade + Vite' },
    { icon: '🔐', label: 'Auth', val: 'Laravel Auth' },
  ];

  infoCards.forEach((card, i) => {
    const x = 1.5 + i * 2.6;
    slide.addShape(pres.ShapeType.rect, {
      x, y: 3.65, w: 2.4, h: 1.1,
      fill: { type: 'solid', color: 'F8FAFC' },
      line: { color: PURPLE, pt: 1 }, rectRadius: 0.1,
      shadow: { type: 'outer', blur: 6, offset: 2, angle: 45, color: '94A3B8', opacity: 0.12 }
    });
    slide.addText(card.icon, {
      x, y: 3.72, w: 2.4, h: 0.45, fontSize: 20, align: 'center'
    });
    slide.addText(card.label, {
      x, y: 4.15, w: 2.4, h: 0.25,
      fontSize: 7, color: MID_GRAY, align: 'center'
    });
    slide.addText(card.val, {
      x, y: 4.38, w: 2.4, h: 0.3,
      fontSize: 9, bold: true, color: WHITE, align: 'center'
    });
  });

  slide.addText('Projet développé avec ❤️  — Juin 2026', {
    x: 1.5, y: 6.8, w: 10.3, h: 0.35,
    fontSize: 10, color: TEXT_DIM, align: 'center'
  });
}

// ─── Export ──────────────────────────────────────────────────
const outputPath = path.join(__dirname, 'TalentHub_Presentation.pptx');
pres.writeFile({ fileName: outputPath })
  .then(() => console.log(`\n✅ Présentation créée : ${outputPath}\n`))
  .catch(err => console.error('Erreur:', err));
