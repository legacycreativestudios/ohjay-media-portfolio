/**
 * Safe cPanel Update Packager for Ohjay Media Portfolio
 * Packages frontend & code updates WITHOUT touching existing storage/ or data/ on the server.
 */
const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');

const rootDir = path.resolve(__dirname, '..');
const distDir = path.join(rootDir, 'dist');
const updateBuildDir = path.join(rootDir, 'cpanel_update_build');
const updateZipFile = path.join(rootDir, 'ohjay_media_update.zip');

console.log('🚀 Step 1: Building production frontend with Vite...');
execSync('npm run build', { cwd: rootDir, stdio: 'inherit' });

console.log('\n🧹 Step 2: Preparing clean cpanel_update_build directory...');
if (fs.existsSync(updateBuildDir)) {
  fs.rmSync(updateBuildDir, { recursive: true, force: true });
}
fs.mkdirSync(updateBuildDir, { recursive: true });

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
copyRecursive(distDir, updateBuildDir);

console.log('⚙️ Step 4: Copying PHP code (api, admin, .htaccess) [EXCLUDING storage/ and data/]...');
['api', 'admin'].forEach((folder) => {
  const src = path.join(rootDir, folder);
  const dest = path.join(updateBuildDir, folder);
  if (fs.existsSync(src)) {
    copyRecursive(src, dest);
  }
});

// Copy root .htaccess
const htaccessSrc = path.join(rootDir, '.htaccess');
if (fs.existsSync(htaccessSrc)) {
  fs.copyFileSync(htaccessSrc, path.join(updateBuildDir, '.htaccess'));
}

console.log('\n🗜️ Step 5: Creating safe update archive: ohjay_media_update.zip...');
if (fs.existsSync(updateZipFile)) {
  fs.unlinkSync(updateZipFile);
}

try {
  execSync(`powershell -Command "Compress-Archive -Path '${updateBuildDir}\\*' -DestinationPath '${updateZipFile}' -Force"`, {
    cwd: rootDir,
    stdio: 'inherit'
  });
  const zipStats = fs.statSync(updateZipFile);
  console.log(`\n✅ Generated Safe Update Package: ohjay_media_update.zip (${(zipStats.size / (1024 * 1024)).toFixed(2)} MB)`);
  console.log('🛡️ This zip contains ONLY code. Extracting it on cPanel will NEVER overwrite your uploaded videos, posters, or database!');
} catch (e) {
  console.log('Zip creation note:', e.message);
}
