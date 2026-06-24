const fs = require('fs');
const path = require('path');

const themeDir = path.join(__dirname, '..', 'rawdah-express-theme');
const missingFiles = [
    'inc/custom-post-types.php',
    'inc/booking-system.php',
    'inc/admin-dashboard.php',
    'inc/seo.php',
    'inc/auto-deploy.php',
    'css/components.css',
    'css/responsive.css',
    'css/design-system.css',
    'css/animations.css',
    'css/premium-home.css'
];

let phpLines = [];
phpLines.push('<?php');
phpLines.push('// Emergency file patcher for Rawdah Express theme');
phpLines.push('if (!isset($_GET["key"]) || $_GET["key"] !== "rawdah2026fix") { http_response_code(403); die("Forbidden"); }');
phpLines.push('$themeDir = "/home/u942413826/domains/mistyrose-quail-314151.hostingersite.com/public_html/wp-content/themes/rawdah-express-theme";');
phpLines.push('$files = [];');

for (const f of missingFiles) {
    const filePath = path.join(themeDir, ...f.split('/'));
    const content = fs.readFileSync(filePath, 'utf8');
    const encoded = Buffer.from(content).toString('base64');
    phpLines.push(`$files["${f}"] = base64_decode("${encoded}");`);
}

phpLines.push('$results = [];');
phpLines.push('foreach ($files as $rel => $content) {');
phpLines.push('    $full = $themeDir . "/" . $rel;');
phpLines.push('    $dir = dirname($full);');
phpLines.push('    if (!is_dir($dir)) mkdir($dir, 0755, true);');
phpLines.push('    $ok = file_put_contents($full, $content);');
phpLines.push('    $results[] = ($ok !== false ? "OK: " : "FAIL: ") . $rel;');
phpLines.push('}');
phpLines.push('echo implode("\\n", $results);');
phpLines.push('echo "\\n\\nDONE! Site should be restored. Delete this file now.";');
phpLines.push('?>');

const phpScript = phpLines.join('\n');
const outPath = path.join(__dirname, '..', 'patcher.php');
fs.writeFileSync(outPath, phpScript, 'utf8');
console.log('Patcher created at:', outPath);
console.log('Size:', phpScript.length, 'bytes');
