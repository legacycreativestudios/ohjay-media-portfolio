<?php
/**
 * Ohjay Media - Admin Portal (Reels & Portfolio Manager)
 */

declare(strict_types=1);

require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/../api/auth.php';

$isLoggedIn = is_admin_authenticated();
$currentUsername = $_SESSION['admin_username'] ?? 'admin';
$csrfToken = $_SESSION['csrf_token'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ohjay Media — Studio Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/admin/admin.css">
  <link rel="icon" type="image/png" href="/favicon.png">
</head>
<body>

<?php if (!$isLoggedIn): ?>
  <!-- ========================================== -->
  <!-- CLEAN DE-CARDED LOGIN SCREEN               -->
  <!-- ========================================== -->
  <div class="login-screen">
    <div class="login-content">
      <a href="/" target="_blank" title="Return to Public Site">
        <img src="/logo.png" alt="Ohjay Media" class="login-logo">
      </a>
      
      <span class="brand-badge" style="margin-bottom: 16px;">
        <span class="dot"></span> Studio Access
      </span>
      
      <h1 class="login-title">
        Behind the <span class="highlight">Studio</span>
      </h1>
      <p class="login-subtitle">
        Sign in to manage reels, upload videos, and review client inquiries.
      </p>

      <div id="loginAlert" class="alert-box alert-error"></div>

      <form id="loginForm" class="login-form" onsubmit="handleLogin(event)">
        <div class="form-group">
          <label for="usernameInput">Username</label>
          <input 
            type="text" 
            id="usernameInput" 
            class="form-control" 
            placeholder="admin" 
            required 
            autocomplete="username"
          >
        </div>
        
        <div class="form-group">
          <label for="passwordInput">Password</label>
          <input 
            type="password" 
            id="passwordInput" 
            class="form-control" 
            placeholder="••••••••••••" 
            required 
            autocomplete="current-password"
          >
        </div>

        <button type="submit" id="loginBtn" class="login-btn">
          Sign In to Studio
        </button>
      </form>
    </div>
  </div>

<?php else: ?>
  <!-- ========================================== -->
  <!-- DASHBOARD / REELS MANAGER                  -->
  <!-- ========================================== -->
  <div class="admin-container">
    
    <!-- Studio Hero Card -->
    <div class="admin-hero-card">
      <div class="hero-main">
        <div class="hero-brand-line">
          <a href="/" target="_blank" title="View Public Site">
            <img src="/logo.png" alt="Ohjay Media" class="hero-logo">
          </a>
          <span class="brand-badge">
            <span class="dot"></span> Studio CMS
          </span>
        </div>
        <h1 class="hero-title">Portfolio Dashboard</h1>
        <p class="hero-subtitle">
          Manage byte-range portfolio reels, video uploads, and incoming client inquiries.
        </p>
      </div>

      <div class="hero-actions">
        <a href="/" target="_blank" class="btn btn-secondary btn-sm" title="View Public Site">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6"/><path d="10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>
          <span>Live Site</span>
        </a>
        <button type="button" onclick="openPasswordModal()" class="btn btn-secondary btn-sm">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg>
          <span>Password</span>
        </button>
        <button type="button" onclick="handleLogout()" class="btn btn-danger btn-sm">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
          <span>Sign Out</span>
        </button>
      </div>
    </div>

    <!-- Decarded Quick Stats (2 Columns on Mobile, 3 on Desktop) -->
    <div class="stats-row">
      <div class="stat-item">
        <div class="stat-icon-wrap">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 3v18"/><path d="M3 7.5h4"/><path d="M3 12h18"/><path d="M3 16.5h4"/><path d="M17 3v18"/><path d="M17 7.5h4"/><path d="M17 16.5h4"/></svg>
        </div>
        <div class="stat-content">
          <span class="stat-label">Total Reels</span>
          <span class="stat-number" id="statTotalReels">0</span>
        </div>
      </div>

      <div class="stat-item">
        <div class="stat-icon-wrap">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
        </div>
        <div class="stat-content">
          <span class="stat-label">Local Stream Videos</span>
          <span class="stat-number" id="statLocalVideos">0</span>
        </div>
      </div>

      <div class="stat-item">
        <div class="stat-icon-wrap">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
        </div>
        <div class="stat-content">
          <span class="stat-label">Client Inquiries</span>
          <span class="stat-number" id="statInquiries">0</span>
        </div>
      </div>
    </div>

    <!-- Full Width Navigation Tabs -->
    <div class="tabs-wrapper">
      <div class="tabs-list">
        <button type="button" class="tab-btn active" onclick="switchTab('reels')" id="tabBtnReels">Reels & Portfolio</button>
        <button type="button" class="tab-btn" onclick="switchTab('inquiries')" id="tabBtnInquiries">Inquiries (<span id="inquiryCountBadge">0</span>)</button>
      </div>
    </div>

    <!-- TAB 1: REELS LIST -->
    <div id="tabReels">
      <div id="reelsLoading" style="text-align: center; padding: 60px; color: var(--text-muted);">
        Loading portfolio reels...
      </div>
      <div class="reels-grid" id="reelsGrid" style="display: none;"></div>
    </div>

    <!-- TAB 2: INQUIRIES LIST -->
    <div id="tabInquiries" style="display: none;">
      <div class="messages-table-wrapper">
        <table class="messages-table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Client</th>
              <th>Service</th>
              <th>Message</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="messagesTbody">
            <tr>
              <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 30px;">Loading messages...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Floating Center-Bottom Add Reel Button -->
    <button type="button" onclick="openReelModal()" class="fab-add-reel" aria-label="Add New Reel">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
      <span>Add New Reel</span>
    </button>

  </div>

  <!-- ========================================== -->
  <!-- ADD / EDIT REEL MODAL                      -->
  <!-- ========================================== -->
  <div class="modal-backdrop" id="reelModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3 id="modalTitle">Add New Reel</h3>
        <button type="button" class="modal-close" onclick="closeReelModal()">&times;</button>
      </div>
      <form id="reelForm" onsubmit="handleSaveReel(event)">
        <input type="hidden" id="reelId" value="">
        <input type="hidden" id="reelVideoFile" value="">
        <input type="hidden" id="reelPosterFile" value="">

        <div class="modal-body">
          <div id="reelModalAlert" class="alert-box alert-error"></div>

          <div class="form-group">
            <label for="reelTitleInput">Reel Title *</label>
            <input type="text" id="reelTitleInput" class="form-control" placeholder="e.g. Neon Nights Campaign" required>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="reelCategoryInput">Category</label>
              <select id="reelCategoryInput" class="form-control">
                <option value="Brand Film">Brand Film</option>
                <option value="Event Coverage">Event Coverage</option>
                <option value="TV/Radio Anchor">TV/Radio Anchor</option>
                <option value="Product Commercial">Product Commercial</option>
                <option value="Music Video">Music Video</option>
                <option value="Documentary">Documentary</option>
                <option value="Creative Direction">Creative Direction</option>
              </select>
            </div>
            <div class="form-group">
              <label for="reelYearInput">Year</label>
              <input type="text" id="reelYearInput" class="form-control" value="<?= date('Y') ?>">
            </div>
          </div>

          <!-- Video Upload Area -->
          <div class="form-group">
            <label>Video File (MP4, WebM, MOV)</label>
            <div class="upload-dropzone" id="videoDropzone" onclick="document.getElementById('videoFileInput').click()">
              <div class="upload-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m16 13 5.223 3.482a.5.5 0 0 0 .777-.416V7.934a.5.5 0 0 0-.777-.416L16 11"/><rect width="14" height="12" x="2" y="6" rx="2"/></svg>
              </div>
              <p id="videoDropText"><strong>Click to select</strong> or drag & drop video file</p>
              <div class="subtext">Automatically grabs thumbnail from video frame (supports up to 500MB)</div>
              <input type="file" id="videoFileInput" accept="video/mp4,video/webm,video/quicktime" style="display: none;" onchange="handleVideoSelected(event)">
              <div class="progress-bar-container" id="videoProgress">
                <div class="progress-bar-fill" id="videoProgressFill"></div>
              </div>
            </div>
            
            <div style="margin-top: 8px;">
              <input type="text" id="reelSrcInput" class="form-control" style="font-size: 12px;" placeholder="Or paste video URL (e.g. https://.../video.mp4)">
            </div>

            <!-- Video Preview Player with Snapshot Capture -->
            <div class="video-preview-box" id="modalVideoPreviewBox">
              <video id="modalVideoPlayer" controls playsinline></video>
            </div>
            <button type="button" id="captureFrameBtn" class="frame-capture-btn" style="display: none;" onclick="captureCurrentVideoFrame()">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>
              <span>Capture Current Video Frame as Thumbnail</span>
            </button>
          </div>

          <!-- Poster Image Thumbnail Area -->
          <div class="form-group">
            <div style="display: flex; align-items: center; justify-content: space-between;">
              <label style="margin-bottom: 0;">Poster Thumbnail</label>
              <span id="autoPosterStatus" class="auto-poster-badge" style="display: none;">✓ Auto-grabbed from video</span>
            </div>
            
            <div class="upload-dropzone" id="posterDropzone" style="margin-top: 6px;" onclick="document.getElementById('posterFileInput').click()">
              <div class="upload-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
              </div>
              <p id="posterDropText"><strong>Auto-generated from video</strong> or click to replace with custom image</p>
              <div class="subtext">Supports .jpg, .png, .webp (up to 15MB)</div>
              <input type="file" id="posterFileInput" accept="image/jpeg,image/png,image/webp" style="display: none;" onchange="handlePosterSelected(event)">
              <div class="progress-bar-container" id="posterProgress">
                <div class="progress-bar-fill" id="posterProgressFill"></div>
              </div>
            </div>
            
            <div style="margin-top: 8px;">
              <input type="text" id="reelPosterInput" class="form-control" style="font-size: 12px;" placeholder="Or paste image URL (e.g. https://images.unsplash.com/...)">
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closeReelModal()">Cancel</button>
          <button type="submit" id="saveReelBtn" class="btn btn-primary">Save Reel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Offscreen canvas for thumbnail extraction -->
  <canvas id="thumbCanvas" style="display: none;"></canvas>

  <!-- ========================================== -->
  <!-- VIDEO PLAYER PREVIEW POPUP                 -->
  <!-- ========================================== -->
  <div class="modal-backdrop" id="playerModal">
    <div class="modal-content" style="max-width: 480px; background: #000; padding: 0; overflow: hidden; aspect-ratio: 9/16;">
      <div style="position: absolute; top: 12px; right: 12px; z-index: 50;">
        <button type="button" class="modal-close" style="background: rgba(0,0,0,0.6); border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;" onclick="closePlayerModal()">&times;</button>
      </div>
      <video id="fullVideoPlayer" controls autoplay playsinline style="width: 100%; height: 100%; object-fit: contain;"></video>
    </div>
  </div>

  <!-- ========================================== -->
  <!-- CHANGE PASSWORD MODAL                      -->
  <!-- ========================================== -->
  <div class="modal-backdrop" id="passwordModal">
    <div class="modal-content" style="max-width: 420px;">
      <div class="modal-header">
        <h3>Change Admin Password</h3>
        <button type="button" class="modal-close" onclick="closePasswordModal()">&times;</button>
      </div>
      <form id="passwordForm" onsubmit="handleChangePassword(event)">
        <div class="modal-body">
          <div id="passwordAlert" class="alert-box alert-error"></div>
          <div class="form-group">
            <label for="currentPassInput">Current Password</label>
            <input type="password" id="currentPassInput" class="form-control" required>
          </div>
          <div class="form-group">
            <label for="newPassInput">New Password</label>
            <input type="password" id="newPassInput" class="form-control" minlength="8" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closePasswordModal()">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Password</button>
        </div>
      </form>
    </div>
  </div>

<?php endif; ?>

<!-- ========================================== -->
<!-- CLIENT JAVASCRIPT LOGIC                    -->
<!-- ========================================== -->
<script>
let reelsData = [];
let messagesData = [];

// Handle Login
async function handleLogin(e) {
  e.preventDefault();
  const alertBox = document.getElementById('loginAlert');
  const btn = document.getElementById('loginBtn');
  const username = document.getElementById('usernameInput').value.trim();
  const password = document.getElementById('passwordInput').value;

  alertBox.style.display = 'none';
  btn.disabled = true;
  btn.innerText = 'Signing in...';

  try {
    const res = await fetch('/api/auth.php?action=login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ username, password })
    });
    const data = await res.json();

    if (res.ok && data.success) {
      window.location.reload();
    } else {
      alertBox.innerText = data.error || 'Invalid username or password';
      alertBox.style.display = 'block';
    }
  } catch (err) {
    alertBox.innerText = 'Network error while signing in. Please check backend connection.';
    alertBox.style.display = 'block';
  } finally {
    btn.disabled = false;
    btn.innerText = 'Sign In to Studio';
  }
}

// Handle Logout
async function handleLogout() {
  if (!confirm('Are you sure you want to sign out?')) return;
  try {
    await fetch('/api/auth.php?action=logout');
    window.location.reload();
  } catch (e) {
    window.location.reload();
  }
}

// Load Reels & Inquiries on load
<?php if ($isLoggedIn): ?>
document.addEventListener('DOMContentLoaded', () => {
  loadReels();
  loadInquiries();
  setupDragAndDrop();
});

async function loadReels() {
  const loading = document.getElementById('reelsLoading');
  const grid = document.getElementById('reelsGrid');
  try {
    const res = await fetch('/api/admin.php?action=list');
    const data = await res.json();
    if (data.success && Array.isArray(data.reels)) {
      reelsData = data.reels;
      renderReelsGrid();
      updateStats();
    }
  } catch (err) {
    loading.innerText = 'Failed to load reels. Please try again.';
  }
}

function updateStats() {
  document.getElementById('statTotalReels').innerText = reelsData.length;
  const localCount = reelsData.filter(r => !!r.videoFile).length;
  document.getElementById('statLocalVideos').innerText = localCount;
}

function renderReelsGrid() {
  const loading = document.getElementById('reelsLoading');
  const grid = document.getElementById('reelsGrid');
  loading.style.display = 'none';
  grid.style.display = 'grid';
  grid.innerHTML = '';

  if (reelsData.length === 0) {
    grid.innerHTML = `
      <div style="grid-column: 1/-1; text-align: center; padding: 60px; background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color);">
        <button type="button" onclick="openReelModal()" class="btn btn-primary">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
          <span>Add Your First Reel</span>
        </button>
      </div>
    `;
    return;
  }

  reelsData.forEach((reel, index) => {
    const card = document.createElement('div');
    card.className = 'reel-admin-card';

    const posterSrc = reel.poster || (reel.posterFile ? `/storage/posters/${reel.posterFile}` : '');
    const videoUrl = reel.src || (reel.videoFile ? `/api/stream.php?video=${reel.videoFile}` : '');

    card.innerHTML = `
      <div class="reel-media-preview">
        ${posterSrc ? `<img src="${posterSrc}" alt="${escapeHtml(reel.title)}">` : '<div style="color: var(--text-dim); font-size: 12px;">No poster</div>'}
        <div class="reel-badge-top">${escapeHtml(reel.category)}</div>
        <div class="reel-badge-order">#${index + 1}</div>
        ${videoUrl ? `
          <div class="reel-play-overlay" onclick="openPlayerModal('${escapeHtml(videoUrl)}')">
            <div class="play-bubble">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 3 20 12 6 21 6 3"/></svg>
            </div>
          </div>
        ` : ''}
      </div>
      <div class="reel-body">
        <div>
          <div class="reel-body-title" title="${escapeHtml(reel.title)}">${escapeHtml(reel.title)}</div>
          <div class="reel-meta-row">
            <span>${reel.year || '2026'}</span>
            <span>${reel.videoFile ? 'Local Stream' : 'Remote CDN'}</span>
          </div>
        </div>
        <div class="reel-actions">
          <button type="button" class="btn btn-secondary btn-sm" style="flex: 1;" onclick="editReel('${reel.id}')" title="Edit">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
            <span>Edit</span>
          </button>
          <button type="button" class="btn btn-secondary btn-sm" onclick="moveReel(${index}, -1)" ${index === 0 ? 'disabled' : ''} title="Move Up">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
          </button>
          <button type="button" class="btn btn-secondary btn-sm" onclick="moveReel(${index}, 1)" ${index === reelsData.length - 1 ? 'disabled' : ''} title="Move Down">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <button type="button" class="btn btn-danger btn-sm" onclick="deleteReel('${reel.id}', '${escapeHtml(reel.title)}')" title="Delete">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
          </button>
        </div>
      </div>
    `;
    grid.appendChild(card);
  });
}

// Reordering
async function moveReel(index, direction) {
  const targetIndex = index + direction;
  if (targetIndex < 0 || targetIndex >= reelsData.length) return;

  const temp = reelsData[index];
  reelsData[index] = reelsData[targetIndex];
  reelsData[targetIndex] = temp;

  renderReelsGrid();

  const orderedIds = reelsData.map(r => r.id);
  try {
    await fetch('/api/admin.php?action=reorder', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ ids: orderedIds })
    });
  } catch (err) {
    console.error('Failed to save order:', err);
  }
}

// Delete Reel
async function deleteReel(id, title) {
  if (!confirm(`Are you sure you want to delete "${title}"?`)) return;
  try {
    const res = await fetch('/api/admin.php?action=delete', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id, deleteFiles: true })
    });
    if (res.ok) {
      reelsData = reelsData.filter(r => r.id !== id);
      renderReelsGrid();
      updateStats();
    }
  } catch (err) {
    alert('Error deleting reel.');
  }
}

// Edit Reel
function editReel(id) {
  const reel = reelsData.find(r => r.id === id);
  if (!reel) return;
  openReelModal(reel);
}

// Reset Reel Modal & Upload Fields
function resetReelModal() {
  const form = document.getElementById('reelForm');
  if (form) form.reset();

  document.getElementById('reelId').value = '';
  document.getElementById('reelTitleInput').value = '';
  document.getElementById('reelCategoryInput').value = 'Brand Film';
  document.getElementById('reelYearInput').value = new Date().getFullYear();
  document.getElementById('reelSrcInput').value = '';
  document.getElementById('reelPosterInput').value = '';
  document.getElementById('reelVideoFile').value = '';
  document.getElementById('reelPosterFile').value = '';

  const videoFileInput = document.getElementById('videoFileInput');
  if (videoFileInput) videoFileInput.value = '';
  const posterFileInput = document.getElementById('posterFileInput');
  if (posterFileInput) posterFileInput.value = '';

  const videoProgress = document.getElementById('videoProgress');
  const videoProgressFill = document.getElementById('videoProgressFill');
  if (videoProgress) videoProgress.style.display = 'none';
  if (videoProgressFill) videoProgressFill.style.width = '0%';

  const posterProgress = document.getElementById('posterProgress');
  const posterProgressFill = document.getElementById('posterProgressFill');
  if (posterProgress) posterProgress.style.display = 'none';
  if (posterProgressFill) posterProgressFill.style.width = '0%';

  const videoDropText = document.getElementById('videoDropText');
  if (videoDropText) videoDropText.innerHTML = '<strong>Click to select</strong> or drag & drop video file';

  const posterDropText = document.getElementById('posterDropText');
  if (posterDropText) posterDropText.innerHTML = '<strong>Auto-generated from video</strong> or click to replace with custom image';

  const autoPosterStatus = document.getElementById('autoPosterStatus');
  if (autoPosterStatus) {
    autoPosterStatus.style.display = 'none';
    autoPosterStatus.innerText = '✓ Auto-grabbed from video';
  }

  const previewBox = document.getElementById('modalVideoPreviewBox');
  const videoPlayer = document.getElementById('modalVideoPlayer');
  const captureBtn = document.getElementById('captureFrameBtn');
  if (videoPlayer) {
    videoPlayer.pause();
    videoPlayer.src = '';
  }
  if (previewBox) previewBox.style.display = 'none';
  if (captureBtn) captureBtn.style.display = 'none';

  const alertBox = document.getElementById('reelModalAlert');
  if (alertBox) {
    alertBox.style.display = 'none';
    alertBox.innerText = '';
  }

  const saveBtn = document.getElementById('saveReelBtn');
  if (saveBtn) {
    saveBtn.disabled = false;
    saveBtn.innerText = 'Save Reel';
  }
}

// Open Reel Modal (Add / Edit)
function openReelModal(reel = null) {
  const modal = document.getElementById('reelModal');
  
  // Cleanly reset all fields, dropzones, and previews
  resetReelModal();

  if (reel) {
    document.getElementById('modalTitle').innerText = 'Edit Reel';
    document.getElementById('reelId').value = reel.id || '';
    document.getElementById('reelTitleInput').value = reel.title || '';
    document.getElementById('reelCategoryInput').value = reel.category || 'Brand Film';
    document.getElementById('reelYearInput').value = reel.year || new Date().getFullYear();
    document.getElementById('reelSrcInput').value = reel.src || '';
    document.getElementById('reelPosterInput').value = reel.poster || '';
    document.getElementById('reelVideoFile').value = reel.videoFile || '';
    document.getElementById('reelPosterFile').value = reel.posterFile || '';

    if (reel.videoFile) {
      document.getElementById('videoDropText').innerHTML = `Current video: <strong>${escapeHtml(reel.videoFile)}</strong> (click or drop to replace)`;
    }
    if (reel.posterFile) {
      document.getElementById('posterDropText').innerHTML = `Current poster: <strong>${escapeHtml(reel.posterFile)}</strong> (click or drop to replace)`;
    }

    // Video preview
    if (reel.src || reel.videoFile) {
      const videoPlayer = document.getElementById('modalVideoPlayer');
      videoPlayer.src = reel.src || `/api/stream.php?video=${encodeURIComponent(reel.videoFile)}`;
      document.getElementById('modalVideoPreviewBox').style.display = 'block';
      document.getElementById('captureFrameBtn').style.display = 'flex';
    }
  } else {
    document.getElementById('modalTitle').innerText = 'Add New Reel';
  }

  modal.classList.add('open');
}

function closeReelModal() {
  const modal = document.getElementById('reelModal');
  resetReelModal();
  modal.classList.remove('open');
}

// Save Reel (Create / Update)
async function handleSaveReel(e) {
  e.preventDefault();
  const alertBox = document.getElementById('reelModalAlert');
  const saveBtn = document.getElementById('saveReelBtn');
  alertBox.style.display = 'none';

  const id = document.getElementById('reelId').value;
  const payload = {
    title: document.getElementById('reelTitleInput').value.trim(),
    category: document.getElementById('reelCategoryInput').value,
    year: document.getElementById('reelYearInput').value.trim(),
    src: document.getElementById('reelSrcInput').value.trim(),
    poster: document.getElementById('reelPosterInput').value.trim(),
    videoFile: document.getElementById('reelVideoFile').value || null,
    posterFile: document.getElementById('reelPosterFile').value || null,
  };

  saveBtn.disabled = true;
  saveBtn.innerText = 'Saving...';

  try {
    const action = id ? 'update' : 'create';
    if (id) payload.id = id;

    const res = await fetch(`/api/admin.php?action=${action}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();

    if (res.ok && data.success) {
      closeReelModal();
      loadReels();
    } else {
      alertBox.innerText = data.error || 'Failed to save reel';
      alertBox.style.display = 'block';
    }
  } catch (err) {
    alertBox.innerText = 'Network error while saving reel.';
    alertBox.style.display = 'block';
  } finally {
    saveBtn.disabled = false;
    saveBtn.innerText = 'Save Reel';
  }
}

// Handle Drag & Drop / File Uploads
function setupDragAndDrop() {
  const videoZone = document.getElementById('videoDropzone');
  const posterZone = document.getElementById('posterDropzone');

  ['dragenter', 'dragover'].forEach(eventName => {
    videoZone?.addEventListener(eventName, (e) => { e.preventDefault(); videoZone.classList.add('dragover'); });
    posterZone?.addEventListener(eventName, (e) => { e.preventDefault(); posterZone.classList.add('dragover'); });
  });

  ['dragleave', 'drop'].forEach(eventName => {
    videoZone?.addEventListener(eventName, (e) => { e.preventDefault(); videoZone.classList.remove('dragover'); });
    posterZone?.addEventListener(eventName, (e) => { e.preventDefault(); posterZone.classList.remove('dragover'); });
  });

  videoZone?.addEventListener('drop', (e) => {
    const files = e.dataTransfer.files;
    if (files.length) processVideoFile(files[0]);
  });

  posterZone?.addEventListener('drop', (e) => {
    const files = e.dataTransfer.files;
    if (files.length) uploadFile(files[0], 'poster');
  });
}

function handleVideoSelected(e) {
  const file = e.target.files[0];
  if (file) processVideoFile(file);
}

function handlePosterSelected(e) {
  const file = e.target.files[0];
  if (file) uploadFile(file, 'poster');
}

// Process Video Upload + Automatic Thumbnail Frame Extraction
function processVideoFile(file) {
  uploadFile(file, 'video', () => {
    extractVideoThumbnail(file);
  });
}

// Automatic Video Thumbnail Extractor using HTML5 Canvas
function extractVideoThumbnail(videoFileOrUrl) {
  const posterDropText = document.getElementById('posterDropText');
  posterDropText.innerHTML = `Extracting thumbnail frame from video...`;

  const tempVideo = document.createElement('video');
  tempVideo.preload = 'metadata';
  tempVideo.muted = true;
  tempVideo.playsInline = true;

  if (typeof videoFileOrUrl === 'string') {
    tempVideo.src = videoFileOrUrl;
  } else {
    tempVideo.src = URL.createObjectURL(videoFileOrUrl);
  }

  tempVideo.onloadedmetadata = () => {
    const seekTime = Math.min(1.0, tempVideo.duration > 0 ? tempVideo.duration * 0.2 : 0.5);
    tempVideo.currentTime = seekTime;
  };

  tempVideo.onseeked = () => {
    const canvas = document.getElementById('thumbCanvas');
    canvas.width = tempVideo.videoWidth || 720;
    canvas.height = tempVideo.videoHeight || 1280;

    const ctx = canvas.getContext('2d');
    ctx.drawImage(tempVideo, 0, 0, canvas.width, canvas.height);

    canvas.toBlob((blob) => {
      if (!blob) return;
      const thumbFile = new File([blob], 'auto_thumb_' + Date.now() + '.jpg', { type: 'image/jpeg' });
      
      uploadFile(thumbFile, 'poster', () => {
        document.getElementById('autoPosterStatus').style.display = 'inline-flex';
      });
    }, 'image/jpeg', 0.88);
  };
}

// Capture frame from active player in modal
function captureCurrentVideoFrame() {
  const player = document.getElementById('modalVideoPlayer');
  if (!player || player.videoWidth === 0) return;

  const canvas = document.getElementById('thumbCanvas');
  canvas.width = player.videoWidth;
  canvas.height = player.videoHeight;

  const ctx = canvas.getContext('2d');
  ctx.drawImage(player, 0, 0, canvas.width, canvas.height);

  canvas.toBlob((blob) => {
    if (!blob) return;
    const thumbFile = new File([blob], 'snapshot_' + Math.round(player.currentTime) + 's.jpg', { type: 'image/jpeg' });
    uploadFile(thumbFile, 'poster', () => {
      document.getElementById('autoPosterStatus').style.display = 'inline-flex';
      document.getElementById('autoPosterStatus').innerText = `✓ Captured at ${player.currentTime.toFixed(1)}s`;
    });
  }, 'image/jpeg', 0.9);
}

function uploadFile(file, type, onSuccess = null) {
  const formData = new FormData();
  formData.append(type, file);

  const progressBox = document.getElementById(type === 'video' ? 'videoProgress' : 'posterProgress');
  const progressFill = document.getElementById(type === 'video' ? 'videoProgressFill' : 'posterProgressFill');
  const dropText = document.getElementById(type === 'video' ? 'videoDropText' : 'posterDropText');

  progressBox.style.display = 'block';
  progressFill.style.width = '0%';
  dropText.innerHTML = `Uploading <strong>${escapeHtml(file.name)}</strong>...`;

  const xhr = new XMLHttpRequest();
  xhr.open('POST', '/api/upload.php', true);

  xhr.upload.onprogress = (e) => {
    if (e.lengthComputable) {
      const pct = Math.round((e.loaded / e.total) * 100);
      progressFill.style.width = pct + '%';
    }
  };

  xhr.onload = () => {
    if (xhr.status === 200) {
      const res = JSON.parse(xhr.responseText);
      if (res.success) {
        dropText.innerHTML = `✓ Uploaded: <strong>${escapeHtml(res.fileName)}</strong>`;
        if (type === 'video') {
          document.getElementById('reelVideoFile').value = res.fileName;
          document.getElementById('reelSrcInput').value = res.streamUrl;
          
          const videoPlayer = document.getElementById('modalVideoPlayer');
          videoPlayer.src = res.streamUrl;
          document.getElementById('modalVideoPreviewBox').style.display = 'block';
          document.getElementById('captureFrameBtn').style.display = 'flex';
        } else {
          document.getElementById('reelPosterFile').value = res.fileName;
          document.getElementById('reelPosterInput').value = res.url;
        }

        if (typeof onSuccess === 'function') {
          onSuccess(res);
        }
      }
    } else {
      let errorMsg = 'Upload failed.';
      try {
        const res = JSON.parse(xhr.responseText);
        if (res.error) errorMsg = res.error;
      } catch (e) {
        if (xhr.status === 403) {
          errorMsg = 'Upload blocked by server (403 Forbidden). Check server upload limits or ModSecurity.';
        } else if (xhr.status === 413) {
          errorMsg = 'File exceeds maximum upload size allowed by the server (413 Payload Too Large).';
        } else {
          errorMsg = `Server error (${xhr.status}). Please try again.`;
        }
      }
      alert('Upload failed: ' + errorMsg);
      dropText.innerHTML = `❌ Upload failed: ${escapeHtml(errorMsg)}`;
      progressBox.style.display = 'none';
    }
  };

  xhr.onerror = () => {
    alert('Network error during upload.');
    dropText.innerHTML = `❌ Upload error.`;
    progressBox.style.display = 'none';
  };

  xhr.send(formData);
}

// Inquiries / Messages
async function loadInquiries() {
  try {
    const res = await fetch('/api/admin.php?action=messages');
    const data = await res.json();
    if (data.success && Array.isArray(data.messages)) {
      messagesData = data.messages;
      document.getElementById('statInquiries').innerText = messagesData.length;
      document.getElementById('inquiryCountBadge').innerText = messagesData.length;
      renderMessagesTable();
    }
  } catch (err) {
    console.error('Failed to load inquiries', err);
  }
}

function renderMessagesTable() {
  const tbody = document.getElementById('messagesTbody');
  tbody.innerHTML = '';

  if (messagesData.length === 0) {
    tbody.innerHTML = `<tr><td colspan="5" style="text-align: center; color: var(--text-muted); padding: 30px;">No messages received yet.</td></tr>`;
    return;
  }

  messagesData.forEach(msg => {
    const tr = document.createElement('tr');
    const dateFormatted = new Date(msg.created_at || Date.now()).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    tr.innerHTML = `
      <td style="white-space: nowrap; color: var(--text-muted);">${dateFormatted}</td>
      <td><strong>${escapeHtml(msg.name)}</strong><br><a href="mailto:${escapeHtml(msg.email)}" style="color: var(--primary); font-size: 12px;">${escapeHtml(msg.email)}</a></td>
      <td><span class="brand-badge" style="font-size: 10px;"><span class="dot"></span> ${escapeHtml(msg.service || 'General')}</span></td>
      <td style="max-width: 320px; word-break: break-word;">${escapeHtml(msg.message)}</td>
      <td>
        <button type="button" onclick="deleteMessage('${msg.id}')" class="btn btn-danger btn-sm" title="Delete message">
          <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
        </button>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

async function deleteMessage(id) {
  if (!confirm('Delete this message?')) return;
  try {
    const res = await fetch('/api/admin.php?action=delete_message', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id })
    });
    if (res.ok) {
      messagesData = messagesData.filter(m => m.id !== id);
      renderMessagesTable();
      document.getElementById('statInquiries').innerText = messagesData.length;
      document.getElementById('inquiryCountBadge').innerText = messagesData.length;
    }
  } catch (e) {
    alert('Error deleting message');
  }
}

// Switch Tabs
function switchTab(tab) {
  document.getElementById('tabReels').style.display = tab === 'reels' ? 'block' : 'none';
  document.getElementById('tabInquiries').style.display = tab === 'inquiries' ? 'block' : 'none';
  document.getElementById('tabBtnReels').classList.toggle('active', tab === 'reels');
  document.getElementById('tabBtnInquiries').classList.toggle('active', tab === 'inquiries');
}

// Full Player Popup
function openPlayerModal(src) {
  const modal = document.getElementById('playerModal');
  const player = document.getElementById('fullVideoPlayer');
  player.src = src;
  player.play();
  modal.classList.add('open');
}

function closePlayerModal() {
  const modal = document.getElementById('playerModal');
  const player = document.getElementById('fullVideoPlayer');
  player.pause();
  player.src = '';
  modal.classList.remove('open');
}

// Password Modal
function openPasswordModal() {
  document.getElementById('passwordAlert').style.display = 'none';
  document.getElementById('passwordModal').classList.add('open');
}

function closePasswordModal() {
  document.getElementById('passwordModal').classList.remove('open');
}

async function handleChangePassword(e) {
  e.preventDefault();
  const alertBox = document.getElementById('passwordAlert');
  alertBox.style.display = 'none';

  const currentPassword = document.getElementById('currentPassInput').value;
  const newPassword = document.getElementById('newPassInput').value;

  try {
    const res = await fetch('/api/auth.php?action=change_password', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ current_password: currentPassword, new_password: newPassword })
    });
    const data = await res.json();
    if (res.ok && data.success) {
      alert('Password updated successfully!');
      closePasswordModal();
    } else {
      alertBox.innerText = data.error || 'Failed to update password';
      alertBox.style.display = 'block';
    }
  } catch (e) {
    alertBox.innerText = 'Network error.';
    alertBox.style.display = 'block';
  }
}

function escapeHtml(str) {
  if (!str) return '';
  return String(str).replace(/[&<>"']/g, function(m) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
  });
}
<?php endif; ?>
</script>

</body>
</html>
