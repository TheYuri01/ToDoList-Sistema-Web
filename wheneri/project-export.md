# Project Export

## Project Structure

```
📁 assets
  📁 css
    📄 app.css
  📁 js
    📄 app.js
📁 includes
  📄 footer.php
  📄 header.php
📁 lib
  📄 profile.php
📄 .htaccess
📄 404.php
📄 config.php
📄 index.php
📄 robots.txt
```

## Files

### .htaccess
Last modified: 2026-11-19T16:42:54.884Z
Size: 0.05 KB

```
DirectoryIndex index.php
ErrorDocument 404 /404.php

```

### 404.php
Last modified: 2026-11-19T16:42:54.914Z
Size: 0.70 KB

```php
<?php
declare(strict_types=1);

require __DIR__ . '/config.php';

http_response_code(404);
$pageTitle = 'Wheneri — Tarefas';
require __DIR__ . '/includes/header.php';
?>
<div class="app-shell min-vh-100 d-flex align-items-center justify-content-center px-4">
    <div class="text-center" style="max-width: 28rem;">
        <h1 class="display-1 fw-bold">404</h1>
        <h2 class="mt-4 h4 fw-semibold">Page not found</h2>
        <p class="mt-2 small text-muted-foreground">The page you're looking for doesn't exist or has been moved.</p>
        <div class="mt-4">
            <a href="index.php" class="btn-accent">Go home</a>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

```

### assets\css\app.css
Last modified: 2026-11-19T16:42:55.013Z
Size: 7.74 KB

```css
/* Tokens claros */
:root {
  --radius: 1rem;
  --background: oklch(0.972 0.006 90);
  --foreground: oklch(0.2 0.005 90);
  --card: oklch(1 0 0);
  --card-foreground: oklch(0.2 0.005 90);
  --popover: oklch(1 0 0);
  --popover-foreground: oklch(0.2 0.005 90);
  --primary: oklch(0.88 0.16 95);
  --primary-foreground: oklch(0.2 0.005 90);
  --secondary: oklch(0.94 0.008 90);
  --secondary-foreground: oklch(0.2 0.005 90);
  --muted: oklch(0.94 0.008 90);
  --muted-foreground: oklch(0.55 0.01 90);
  --accent: oklch(0.95 0.06 95);
  --accent-foreground: oklch(0.2 0.005 90);
  --destructive: oklch(0.63 0.2 25);
  --destructive-foreground: oklch(1 0 0);
  --border: oklch(0.91 0.008 90);
  --input: oklch(0.91 0.008 90);
  --ring: oklch(0.88 0.16 95);
  --ink: oklch(0.22 0.005 90);
  --ink-foreground: oklch(0.97 0.006 90);
  --track: oklch(0.9 0.008 90);
  --shadow-soft: 0 1px 2px oklch(0 0 0 / 4%), 0 6px 20px -8px oklch(0 0 0 / 10%);

  --bs-body-bg: var(--background);
  --bs-body-color: var(--foreground);
  --bs-border-color: var(--border);
  --bs-body-font-family: "Figtree", system-ui, -apple-system, sans-serif;
}

/* Tokens escuros */
.dark {
  --background: oklch(0.235 0 0);
  --foreground: oklch(0.94 0.004 90);
  --card: oklch(0.31 0 0);
  --card-foreground: oklch(0.94 0.004 90);
  --popover: oklch(0.31 0 0);
  --popover-foreground: oklch(0.94 0.004 90);
  --primary: oklch(0.87 0.15 95);
  --primary-foreground: oklch(0.2 0.005 90);
  --secondary: oklch(0.255 0 0);
  --secondary-foreground: oklch(0.94 0.004 90);
  --muted: oklch(0.34 0 0);
  --muted-foreground: oklch(0.74 0.004 90);
  --track: oklch(0.45 0 0);
  --accent: oklch(0.37 0.01 95);
  --accent-foreground: oklch(0.94 0.004 90);
  --destructive: oklch(0.68 0.19 25);
  --destructive-foreground: oklch(0.98 0.005 90);
  --border: oklch(1 0 0 / 10%);
  --input: oklch(1 0 0 / 14%);
  --ring: oklch(0.87 0.15 95);
  --ink: oklch(0.93 0.006 90);
  --ink-foreground: oklch(0.2 0.005 90);
  --shadow-soft: 0 0 0 1px oklch(1 0 0 / 7%);
}

/* Base */
body {
  background-color: var(--background);
  color: var(--foreground);
  font-family: "Figtree", system-ui, -apple-system, sans-serif;
}

/* Superfícies */
.surface {
  background: var(--card);
  color: var(--card-foreground);
  box-shadow: var(--shadow-soft);
}

.card-soft {
  background: var(--card);
  color: var(--card-foreground);
  border-radius: var(--radius);
  box-shadow: var(--shadow-soft);
}

.shadow-soft { box-shadow: var(--shadow-soft); }
.text-accent { color: var(--primary); }
.text-muted-foreground { color: var(--muted-foreground); }
.label-caps { font-size: 0.75rem; letter-spacing: 0.05em; text-transform: uppercase; }

/* Layout */
.app-shell { min-height: 100vh; }

.app-panel {
  background: color-mix(in oklab, var(--secondary) 60%, transparent);
}

.hero-title {
  font-size: 2.25rem;
  font-weight: 800;
  line-height: 0.95;
  margin: 0;
}

@media (min-width: 768px) {
  .hero-title { font-size: 3rem; }
}

/* Botões circulares */
.round-btn {
  width: 3rem;
  height: 3rem;
  border: 0;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.avatar-btn {
  width: 2.75rem;
  height: 2.75rem;
  border: 0;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 1.125rem;
  font-weight: 700;
  color: var(--primary-foreground);
  transition: transform 0.2s;
}

.avatar-btn:hover { transform: scale(1.05); }

/* Menus flutuantes */
.popover-card {
  position: absolute;
  right: 0;
  top: 3.5rem;
  z-index: 20;
  width: 14rem;
}

.picker-menu {
  position: absolute;
  top: calc(100% + 0.5rem);
  width: 16rem;
  z-index: 20;
  padding: 0.375rem;
}

.menu-item {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  width: 100%;
  padding: 0.5rem 0.75rem;
  border: 0;
  border-radius: 0.5rem;
  background: transparent;
  color: inherit;
  font-size: 0.875rem;
  text-align: left;
  text-decoration: none;
  transition: background-color 0.15s;
}

.menu-item:hover,
.menu-item.is-current { background: var(--accent); color: inherit; }
.menu-item-top { align-items: flex-start; }

.swatch {
  width: 2rem;
  height: 2rem;
  border: 0;
  border-radius: 50%;
  transition: box-shadow 0.2s;
}

.swatch.is-selected {
  box-shadow: 0 0 0 2px var(--card), 0 0 0 4px var(--ink);
}

/* Campos */
.plain-input {
  flex: 1 1 auto;
  min-width: 0;
  border: 0;
  outline: 0;
  background: transparent;
  color: inherit;
  font: inherit;
}

.plain-input::placeholder {
  color: var(--muted-foreground);
  opacity: 1;
}

.search-pill { cursor: text; }

.add-btn {
  border: 0;
  border-radius: 50rem;
  padding: 0.375rem 1rem;
  font-size: 0.875rem;
  font-weight: 600;
  white-space: nowrap;
  background: var(--ink);
  color: var(--ink-foreground);
}

.new-task { min-width: 0; }

.btn-accent {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0.5rem 1rem;
  border-radius: 0.375rem;
  background: var(--primary);
  color: var(--primary-foreground);
  font-size: 0.875rem;
  font-weight: 500;
  text-decoration: none;
}

.btn-accent:hover { opacity: 0.9; color: var(--primary-foreground); }

/* Filtros */
.chip {
  border: 0;
  border-radius: 50rem;
  padding: 0.5rem 1.25rem;
  font-size: 0.875rem;
  font-weight: 500;
  background: var(--card);
  color: var(--foreground);
  box-shadow: var(--shadow-soft);
  transition: background-color 0.2s;
}

.chip:hover { background: var(--accent); }

.chip-active,
.chip-active:hover {
  background: var(--primary);
  color: var(--primary-foreground);
}

/* Prioridade */
.picker-btn {
  display: inline-flex;
  align-items: center;
  flex-shrink: 0;
  border: 1px solid var(--border);
  border-radius: 50rem;
  padding: 0.375rem 1rem;
  background: transparent;
  color: inherit;
  font-size: 0.875rem;
  font-weight: 500;
  transition: background-color 0.2s;
}

.picker-btn:hover { background: var(--accent); }

.picker-compact {
  border: 0;
  padding: 0;
  background: transparent;
  color: var(--muted-foreground);
  font-size: 0.75rem;
  transition: color 0.2s;
}

.picker-compact:hover { color: var(--foreground); }

/* Lista de tarefas */
.task-row {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem 1.25rem;
  list-style: none;
}

.task-title {
  margin: 0;
  font-size: 1.125rem;
}

.task-title.is-done {
  color: var(--muted-foreground);
  text-decoration: line-through;
}

.rename-input {
  width: 100%;
  padding: 0;
  border: 0;
  border-bottom: 1px solid var(--border);
  outline: 0;
  background: transparent;
  color: inherit;
  font: inherit;
  font-size: 1.125rem;
}

.meta {
  font-size: 0.75rem;
  color: var(--muted-foreground);
}

.row-actions {
  opacity: 0;
  transition: opacity 0.3s;
}

.task-row:hover .row-actions { opacity: 1; }

.icon-btn {
  padding: 0.5rem;
  border: 0;
  background: transparent;
  color: var(--muted-foreground);
  line-height: 0;
  transition: color 0.2s;
}

.icon-btn:hover { color: var(--foreground); }
.icon-btn-danger:hover { color: var(--destructive); }

.when {
  width: 4rem;
  margin: 0;
  text-align: right;
  font-size: 1.125rem;
  font-weight: 600;
}

.check-btn {
  width: 2rem;
  height: 2rem;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  border: 2px solid color-mix(in oklab, var(--muted-foreground) 50%, transparent);
  border-radius: 50%;
  background: transparent;
  color: color-mix(in oklab, var(--muted-foreground) 70%, transparent);
  transition: all 0.2s;
}

.check-btn.is-checked {
  background: var(--primary);
  border-color: var(--primary);
  color: var(--primary-foreground);
}

.empty-state {
  list-style: none;
  padding: 3rem 0;
  text-align: center;
  color: var(--muted-foreground);
}

/* Quadro */
.board-col { background: var(--secondary); height: 100%; }
.board-drop { min-height: 6rem; }
.board-card { cursor: grab; }

```

### assets\js\app.js
Last modified: 2026-11-19T16:42:55.034Z
Size: 12.01 KB

```javascript
(function () {
  'use strict';

  /* Dados iniciais */
  const DATA = window.WHENERI;
  const THEME_KEY = 'wheneri-theme';
  const PROFILE_KEY = 'wheneri-profile';
  const COLUMNS = [['todo', 'Iniciado'], ['doing', 'Fazendo'], ['done', 'Concluído']];

  /* Utilitários */
  const $ = (id) => document.getElementById(id);
  const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const icon = (name, cls = '') => `<i class="bi bi-${name} ${cls}" aria-hidden="true"></i>`;
  const initialOf = (name) => name.trim().charAt(0).toLocaleUpperCase('pt-BR') || '?';

  /* Estado */
  const state = {
    tasks: DATA.tasks.map((t) => ({ ...t })),
    filter: 'Todas',
    query: '',
    view: 'list',
    accent: DATA.accents[0].v,
    menus: { account: false, palette: false, settings: false },
    openPicker: null,
    editing: null,
    focusRename: false,
    newTitle: '',
    newPriority: 3,
    theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
    profile: { ...DATA.profile },
  };

  try {
    const saved = JSON.parse(localStorage.getItem(PROFILE_KEY) || 'null');
    if (saved) state.profile = saved;
  } catch (_) {}

  /* Regras de exibição */
  const levelOf = (p) => (p >= 4 ? DATA.priorities[0] : p >= 3 ? DATA.priorities[1] : DATA.priorities[2]);
  const tagsList = () => ['Todas', 'Hoje', ...new Set(state.tasks.map((t) => t.tag))];

  const visibleTasks = () => state.tasks.filter((t) =>
    (state.filter === 'Todas' || (state.filter === 'Hoje' ? t.when === 'Hoje' : t.tag === state.filter)) &&
    t.title.toLowerCase().includes(state.query.toLowerCase()));

  /* Componentes */
  function priorityPicker(key, value, compact, align = 'left') {
    const cur = levelOf(value);
    const open = state.openPicker === key;
    const menu = open ? `
      <div class="picker-menu card-soft ${align === 'right' ? 'end-0' : 'start-0'}">
        ${DATA.priorities.map((l) => `
          <button type="button" class="menu-item menu-item-top ${cur.label === l.label ? 'is-current' : ''}"
            data-action="set-priority" data-key="${key}" data-value="${l.v}">
            <span class="flex-fill">
              <span class="d-block fw-semibold small">Prioridade ${esc(l.label)}</span>
              <span class="d-block small text-muted-foreground">${esc(l.desc)}</span>
            </span>
            ${cur.label === l.label ? icon('check2', 'text-accent mt-1') : ''}
          </button>`).join('')}
      </div>` : '';

    return `
      <div class="position-relative d-inline-block">
        <button type="button" class="${compact ? 'picker-compact' : 'picker-btn'}" data-action="toggle-picker"
          data-key="${key}" aria-expanded="${open}" aria-label="Escolher prioridade">
          ${compact ? `Prioridade ${esc(cur.label)}` : 'Prioridade'}
        </button>${menu}
      </div>`;
  }

  function taskRow(t) {
    const done = t.status === 'done';
    const title = state.editing === t.id
      ? `<input type="text" class="rename-input" value="${esc(t.title)}" data-rename="${t.id}" aria-label="Renomear tarefa">`
      : `<p class="task-title text-truncate ${done ? 'is-done' : ''}">${esc(t.title)} ${esc(t.emoji)}</p>`;

    return `
      <li class="task-row card-soft">
        <div class="flex-fill min-w-0">
          ${title}
          <div class="meta d-flex align-items-center gap-2 mt-1">
            ${priorityPicker(`row-${t.id}`, t.priority, true)}
            <span aria-hidden="true">•</span>
            <span>${esc(t.tag)}</span>
          </div>
        </div>
        <div class="row-actions d-flex gap-1">
          <button type="button" class="icon-btn" data-action="edit" data-id="${t.id}" aria-label="Editar">${icon('pencil')}</button>
          <button type="button" class="icon-btn icon-btn-danger" data-action="remove" data-id="${t.id}" aria-label="Excluir">${icon('trash')}</button>
        </div>
        <p class="when">${esc(t.when)}</p>
        <button type="button" class="check-btn ${done ? 'is-checked' : ''}" data-action="toggle" data-id="${t.id}" aria-label="Concluir">
          ${icon('check-lg')}
        </button>
      </li>`;
  }

  function boardCard(t) {
    return `
      <div class="card-soft board-card p-3" draggable="true" data-drag-id="${t.id}">
        <p class="fw-medium mb-0">${esc(t.title)} ${esc(t.emoji)}</p>
        <div class="d-flex align-items-center justify-content-between gap-2 mt-2 small text-muted-foreground">
          ${priorityPicker(`card-${t.id}`, t.priority, true)}
          <span>${esc(t.tag)} · ${esc(t.when)}</span>
        </div>
      </div>`;
  }

  /* Renderização */
  function renderTags() {
    $('tags').innerHTML = tagsList().map((t) => `
      <button type="button" class="chip ${state.filter === t ? 'chip-active' : ''}" data-action="filter" data-value="${esc(t)}">${esc(t)}</button>`).join('');
  }

  function renderItems() {
    const list = $('taskList');
    const board = $('board');
    const visible = visibleTasks();
    list.classList.toggle('d-none', state.view !== 'list');
    board.classList.toggle('d-none', state.view !== 'board');

    if (state.view === 'list') {
      list.innerHTML = visible.length
        ? visible.map(taskRow).join('')
        : '<li class="empty-state">Nada por aqui. Aproveite o descanso 🐦</li>';
      if (state.focusRename) {
        const input = list.querySelector('[data-rename]');
        if (input) input.focus();
        state.focusRename = false;
      }
    } else {
      board.innerHTML = COLUMNS.map(([status, label]) => {
        const cards = visible.filter((t) => t.status === status);
        return `
          <div class="col">
            <div class="board-col rounded-4 p-3" data-drop="${status}">
              <p class="px-2 pb-3 mb-0 small fw-semibold">${label} <span class="text-muted-foreground">${cards.length}</span></p>
              <div class="board-drop d-flex flex-column gap-2">${cards.map(boardCard).join('')}</div>
            </div>
          </div>`;
      }).join('');
    }
  }

  function renderViewToggle() {
    $('viewToggle').innerHTML = icon(state.view === 'list' ? 'layout-three-columns' : 'list-ul');
  }

  function renderNewPicker() {
    $('newPicker').innerHTML = priorityPicker('new', state.newPriority, false, 'right');
  }

  function renderMenus() {
    $('accountMenu').classList.toggle('d-none', !state.menus.account);
    $('accountBtn').setAttribute('aria-expanded', String(state.menus.account));
    $('paletteMenu').classList.toggle('d-none', !state.menus.palette);
    $('settingsMenu').classList.toggle('d-none', !state.menus.settings);

    $('swatches').innerHTML = DATA.accents.map((a) => `
      <button type="button" class="swatch ${state.accent === a.v ? 'is-selected' : ''}" title="${esc(a.name)}"
        aria-label="${esc(a.name)}" data-action="accent" data-value="${esc(a.v)}" style="background: ${esc(a.v)}"></button>`).join('');

    $('themeOptions').innerHTML = [['light', 'Tema claro', 'sun'], ['dark', 'Tema escuro', 'moon']].map(([value, label, ic]) => {
      const selected = state.theme === value;
      return `
        <button type="button" class="menu-item ${selected ? 'is-current' : ''}" aria-pressed="${selected}"
          data-action="theme" data-value="${value}">
          ${icon(ic, 'text-accent')} ${label}
          ${selected ? icon('check-lg', 'ms-auto') : ''}
        </button>`;
    }).join('');
  }

  function renderAccount() {
    const p = state.profile;
    const name = String(p.name || '');
    const btn = $('accountBtn');
    btn.style.background = p.color || DATA.accents[0].v;
    btn.title = `${name} — conectado`;
    btn.setAttribute('aria-label', `Conta de ${name}`);
    $('accountInitial').textContent = initialOf(name);
    $('accountName').textContent = name;
    $('accountEmail').textContent = p.email || '';
  }

  function applyAccent() {
    const app = $('app');
    app.style.setProperty('--primary', state.accent);
    app.style.setProperty('--ring', state.accent);
  }

  function renderAll() {
    renderTags();
    renderItems();
    renderViewToggle();
    renderNewPicker();
    renderMenus();
    renderAccount();
    applyAccent();
  }

  /* Ações */
  function setTheme(next) {
    state.theme = next;
    document.documentElement.classList.toggle('dark', next === 'dark');
    try {
      localStorage.setItem(THEME_KEY, next);
    } catch (_) {}
    renderMenus();
  }

  function addTask() {
    if (!state.newTitle.trim()) return;
    const tag = state.filter === 'Todas' || state.filter === 'Hoje' ? 'Pessoal' : state.filter;
    state.tasks.unshift({
      id: Date.now(), title: state.newTitle, emoji: '✨', tag,
      priority: state.newPriority, when: 'Hoje', status: 'todo',
    });
    state.newTitle = '';
    state.newPriority = 3;
    $('newTitle').value = '';
    renderAll();
  }

  function finishRename(input) {
    if (state.editing === null) return;
    const id = Number(input.dataset.rename);
    state.tasks = state.tasks.map((t) => (t.id === id ? { ...t, title: input.value } : t));
    state.editing = null;
    renderAll();
  }

  /* Eventos */
  document.addEventListener('click', (e) => {
    const el = e.target.closest('[data-action]');
    if (!el) return;
    const id = Number(el.dataset.id);
    const value = el.dataset.value;

    switch (el.dataset.action) {
      case 'toggle-menu': {
        const menu = el.dataset.menu;
        state.menus[menu] = !state.menus[menu];
        renderMenus();
        break;
      }
      case 'toggle-view':
        state.view = state.view === 'list' ? 'board' : 'list';
        renderAll();
        break;
      case 'filter':
        state.filter = value;
        renderAll();
        break;
      case 'accent':
        state.accent = value;
        renderAll();
        break;
      case 'theme':
        setTheme(value);
        break;
      case 'toggle-picker': {
        const key = el.dataset.key;
        state.openPicker = state.openPicker === key ? null : key;
        renderAll();
        break;
      }
      case 'set-priority': {
        const key = el.dataset.key;
        const priority = Number(el.dataset.value);
        if (key === 'new') {
          state.newPriority = priority;
        } else {
          const taskId = Number(key.split('-')[1]);
          state.tasks = state.tasks.map((t) => (t.id === taskId ? { ...t, priority } : t));
        }
        state.openPicker = null;
        renderAll();
        break;
      }
      case 'edit':
        state.editing = id;
        state.focusRename = true;
        renderAll();
        break;
      case 'remove':
        state.tasks = state.tasks.filter((t) => t.id !== id);
        renderAll();
        break;
      case 'toggle':
        state.tasks = state.tasks.map((t) => (t.id === id ? { ...t, status: t.status === 'done' ? 'todo' : 'done' } : t));
        renderAll();
        break;
      default:
        break;
    }
  });

  $('search').addEventListener('input', (e) => {
    state.query = e.target.value;
    renderItems();
  });

  $('newTitle').addEventListener('input', (e) => {
    state.newTitle = e.target.value;
  });

  $('newTitle').addEventListener('keydown', (e) => {
    if (e.key === 'Enter') addTask();
  });

  $('addBtn').addEventListener('click', addTask);

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && e.target.matches && e.target.matches('[data-rename]')) e.target.blur();
  });

  document.addEventListener('focusout', (e) => {
    if (e.target.matches && e.target.matches('[data-rename]')) finishRename(e.target);
  });

  document.addEventListener('dragstart', (e) => {
    const card = e.target.closest('[data-drag-id]');
    if (card) e.dataTransfer.setData('text/plain', card.dataset.dragId);
  });

  document.addEventListener('dragover', (e) => {
    if (e.target.closest('[data-drop]')) e.preventDefault();
  });

  document.addEventListener('drop', (e) => {
    const zone = e.target.closest('[data-drop]');
    if (!zone) return;
    e.preventDefault();
    const id = Number(e.dataTransfer.getData('text/plain'));
    state.tasks = state.tasks.map((t) => (t.id === id ? { ...t, status: zone.dataset.drop } : t));
    renderAll();
  });

  renderAll();
})();

```

### config.php
Last modified: 2026-11-19T16:42:54.933Z
Size: 1.82 KB

```php
<?php
declare(strict_types=1);

/* Cores de destaque */
const ACCENTS = [
    ['name' => 'Amarelo', 'v' => 'oklch(0.88 0.16 95)'],
    ['name' => 'Menta', 'v' => 'oklch(0.86 0.12 160)'],
    ['name' => 'Céu', 'v' => 'oklch(0.84 0.1 235)'],
    ['name' => 'Pêssego', 'v' => 'oklch(0.85 0.11 50)'],
    ['name' => 'Lilás', 'v' => 'oklch(0.84 0.09 300)'],
];

/* Níveis de prioridade */
const PRIORITY_LEVELS = [
    ['label' => 'Alta', 'desc' => 'Tarefas com prazos próximos ou urgentes', 'v' => 5],
    ['label' => 'Média', 'desc' => 'Atividades importantes', 'v' => 3],
    ['label' => 'Baixa', 'desc' => 'Podem ser feitas depois, sem urgência', 'v' => 1],
];

/* Tarefas iniciais */
const INITIAL_TASKS = [
    ['id' => 1, 'title' => 'Estudar PHP e PDO', 'emoji' => '📚', 'tag' => 'Estudos', 'priority' => 4, 'when' => 'Hoje', 'status' => 'doing'],
    ['id' => 2, 'title' => 'Entregar proposta do projeto', 'emoji' => '📝', 'tag' => 'Faculdade', 'priority' => 5, 'when' => '2d', 'status' => 'todo'],
    ['id' => 3, 'title' => 'Tomar 2L de água', 'emoji' => '💧', 'tag' => 'Saúde', 'priority' => 2, 'when' => 'Hoje', 'status' => 'done'],
    ['id' => 4, 'title' => 'Caminhar 30 min', 'emoji' => '🚶', 'tag' => 'Saúde', 'priority' => 2, 'when' => 'Hoje', 'status' => 'todo'],
    ['id' => 5, 'title' => 'Ligar para os pais', 'emoji' => '📞', 'tag' => 'Pessoal', 'priority' => 1, 'when' => '6d', 'status' => 'todo'],
    ['id' => 6, 'title' => 'Modelar banco MySQL', 'emoji' => '🗄️', 'tag' => 'Faculdade', 'priority' => 3, 'when' => '3d', 'status' => 'todo'],
];

/* Perfil padrão */
const DEFAULT_PROFILE = [
    'name' => 'Kenzo Hara',
    'email' => 'kenzo@gmail.com',
    'color' => 'oklch(0.88 0.16 95)',
];

/* Escape para HTML */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

```

### includes\footer.php
Last modified: 2026-11-19T16:42:55.058Z
Size: 0.02 KB

```php
</body>
</html>

```

### includes\header.php
Last modified: 2026-11-19T16:42:55.070Z
Size: 1.37 KB

```php
<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Wheneri — Tarefas';
$pageDescription = $pageDescription ?? 'Gerencie suas tarefas diárias.';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">

    <script>try{if(localStorage.getItem("wheneri-theme")==="dark")document.documentElement.classList.add("dark")}catch(e){}</script>
</head>
<body>

```

### index.php
Last modified: 2026-11-19T16:42:54.950Z
Size: 4.65 KB

```php
<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/lib/profile.php';

$pageTitle = 'Wheneri — Suas tarefas organizadas';
$pageDescription = 'Gerenciador de tarefas diárias minimalista.';

$appData = [
    'tasks' => INITIAL_TASKS,
    'accents' => ACCENTS,
    'priorities' => PRIORITY_LEVELS,
    'profile' => DEFAULT_PROFILE,
];

require __DIR__ . '/includes/header.php';
?>
<div class="app-shell container-fluid p-3 p-lg-4" id="app">
    <main class="app-panel border rounded-4 shadow-soft px-4 py-4 px-md-5 pt-md-5 pb-md-4">

        <header class="d-flex flex-wrap align-items-stretch justify-content-between gap-4">
            <div>
                <h1 class="hero-title">Suas tarefas,<br>uma lista simples</h1>
                <p class="mt-3 mb-0 fw-semibold text-accent">Organização e Produtividade</p>
            </div>

            <div class="d-flex flex-column align-items-end">
                <div class="position-relative">
                    <button type="button" id="accountBtn" class="avatar-btn shadow-soft"
                        style="background: <?= e(DEFAULT_PROFILE['color']) ?>"
                        data-action="toggle-menu" data-menu="account" aria-expanded="false"
                        aria-label="Conta de <?= e(DEFAULT_PROFILE['name']) ?>"
                        title="<?= e(DEFAULT_PROFILE['name']) ?> — conectado">
                        <span id="accountInitial"><?= e(initial_of(DEFAULT_PROFILE['name'])) ?></span>
                    </button>
                    <div id="accountMenu" class="popover-card card-soft p-2 d-none">
                        <p class="px-3 pt-1 mb-0 small fw-semibold" id="accountName"><?= e(DEFAULT_PROFILE['name']) ?></p>
                        <p class="px-3 pb-2 mb-0 small text-muted-foreground" id="accountEmail"><?= e(DEFAULT_PROFILE['email']) ?></p>
                        <a href="login.php" class="menu-item"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair</a>
                    </div>
                </div>
            </div>
        </header>

        <div class="d-flex align-items-center gap-3 mt-5">
            <label class="search-pill surface rounded-pill d-flex flex-fill align-items-center gap-3 px-4 py-3 mb-0">
                <i class="bi bi-search fs-5 text-muted-foreground" aria-hidden="true"></i>
                <input id="search" type="text" class="plain-input" placeholder="Buscar" autocomplete="off">
            </label>

            <button type="button" id="viewToggle" class="round-btn surface" data-action="toggle-view" aria-label="Alternar visualização"></button>

            <div class="position-relative">
                <button type="button" class="round-btn surface" data-action="toggle-menu" data-menu="palette" aria-label="Personalizar cores">
                    <i class="bi bi-palette" aria-hidden="true"></i>
                </button>
                <div id="paletteMenu" class="popover-card card-soft p-3 d-none">
                    <p class="small fw-semibold mb-3">Cor de destaque</p>
                    <div class="d-flex gap-2" id="swatches"></div>
                </div>
            </div>

            <div class="position-relative">
                <button type="button" class="round-btn surface" data-action="toggle-menu" data-menu="settings" aria-label="Configurações" aria-expanded="false">
                    <i class="bi bi-gear" aria-hidden="true"></i>
                </button>
                <div id="settingsMenu" class="popover-card card-soft p-2 d-none">
                    <p class="px-2 pb-1 pt-1 mb-0 small fw-semibold">Configurações</p>
                    <p class="px-2 pb-1 mb-0 label-caps text-muted-foreground">Tema</p>
                    <div id="themeOptions"></div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4" id="tags"></div>

        <div class="new-task card-soft d-flex align-items-center gap-3 px-4 py-3 mt-5">
            <i class="bi bi-plus fs-4 text-muted-foreground" aria-hidden="true"></i>
            <input id="newTitle" type="text" class="plain-input" placeholder="Nova tarefa...">
            <div id="newPicker"></div>
            <button type="button" id="addBtn" class="add-btn">Adicionar</button>
        </div>

        <ul id="taskList" class="list-unstyled d-flex flex-column gap-3 mt-4 mb-0"></ul>
        <div id="board" class="row row-cols-1 row-cols-md-3 g-3 mt-4 d-none"></div>
    </main>
</div>

<script>window.WHENERI = <?= json_encode($appData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script src="assets/js/app.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>

```

### lib\profile.php
Last modified: 2026-11-19T16:42:55.097Z
Size: 0.84 KB

```php
<?php
declare(strict_types=1);

/* Domínios de e-mail aceitos */
const ALLOWED_DOMAINS = [
    'gmail.com', 'outlook.com', 'outlook.com.br', 'hotmail.com', 'hotmail.com.br', 'icloud.com',
    'live.com', 'yahoo.com', 'yahoo.com.br', 'proton.me', 'protonmail.com', 'bol.com.br', 'uol.com.br',
];

/* Validação de e-mail */
function is_valid_email(string $email): bool
{
    if (preg_match('/^[a-z0-9._%+-]+@([a-z0-9.-]+)$/i', trim($email), $m) !== 1) {
        return false;
    }
    return in_array(strtolower($m[1]), ALLOWED_DOMAINS, true);
}

/* Validação de senha */
function is_valid_password(string $password): bool
{
    return mb_strlen($password, 'UTF-8') >= 6;
}

/* Inicial do nome */
function initial_of(string $name): string
{
    $first = mb_substr(trim($name), 0, 1, 'UTF-8');
    return $first !== '' ? mb_strtoupper($first, 'UTF-8') : '?';
}

```

### robots.txt
Last modified: 2026-11-19T16:42:54.970Z
Size: 0.16 KB

```
User-agent: Googlebot
Allow: /

User-agent: Bingbot
Allow: /

User-agent: Twitterbot
Allow: /

User-agent: facebookexternalhit
Allow: /

User-agent: *
Allow: /

```

