/**
 * Automated cPanel Build & Packaging Script for Ohjay Media Portfolio
 */
const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');

const rootDir = path.resolve(__dirname, '..');
const distDir = path.join(rootDir, 'dist');
const buildDir = path.join(rootDir, 'cpanel_build');
const zipFile = path.join(rootDir, 'ohjay_media_cpanel.zip');

console.log('🚀 Step 1: Building production frontend with Vite...');
execSync('npm run build', { cwd: rootDir, stdio: 'inherit' });

console.log('\n🧹 Step 2: Preparing clean cpanel_build directory...');
if (fs.existsSync(buildDir)) {
  fs.rmSync(buildDir, { recursive: true, force: true });
}
fs.mkdirSync(buildDir, { recursive: true });

function copyRecursive(src, dest) {
  const stats = fs.statSync(src);
  if (stats.isDirectory()) {
    fs.mkdirSync(dest, { recursive: true });
    for (const item of fs.readdirSync(src)) {
      copyRecursive(path.join(src, item), path.join(dest, item));
    }
  } else {
    fs.copyFileSync(src, dest);
  }
}

console.log('📦 Step 3: Copying frontend build (dist/)...');
copyRecursive(distDir, buildDir);

console.log('⚙️ Step 4: Copying PHP backend (api, admin, data, storage, .htaccess)...');
['api', 'admin', 'data', 'storage'].forEach((folder) => {
  const src = path.join(rootDir, folder);
  const dest = path.join(buildDir, folder);
  if (fs.existsSync(src)) {
    copyRecursive(src, dest);
  }
});

// Copy root .htaccess
const htaccessSrc = path.join(rootDir, '.htaccess');
if (fs.existsSync(htaccessSrc)) {
  fs.copyFileSync(htaccessSrc, path.join(buildDir, '.htaccess'));
}

// Ensure storage subfolders exist
['videos', 'posters'].forEach((sub) => {
  const p = path.join(buildDir, 'storage', sub);
  if (!fs.existsSync(p)) {
    fs.mkdirSync(p, { recursive: true });
  }
});

console.log('\n🗜️ Step 5: Creating single-click cPanel upload archive: ohjay_media_cpanel.zip...');
if (fs.existsSync(zipFile)) {
  fs.unlinkSync(zipFile);
}

try {
  // Use PowerShell Compress-Archive on Windows
  execSync(`powershell -Command "Compress-Archive -Path '${buildDir}\\*' -DestinationPath '${zipFile}' -Force"`, {
    cwd: rootDir,
    stdio: 'inherit'
  });
  const zipStats = fs.statSync(zipFile);
  console.log(`\n✅ Successfully generated: ohjay_media_cpanel.zip (${(zipStats.size / (1024 * 1024)).toFixed(2)} MB)`);
} catch (e) {
  console.log('Zip creation note:', e.message);
}

console.log('\n======================================================');
console.log('🎉 cPanel Deployment Package Ready!');
console.log('======================================================');
console.log('Option 1 (Fastest): Upload ohjay_media_cpanel.zip to cPanel public_html/ and Extract.');
console.log('Option 2: Upload all files inside cpanel_build/ directly to public_html/.');
console.log('======================================================\n');
