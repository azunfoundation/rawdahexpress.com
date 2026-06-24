const axios = require('axios');
const FormData = require('form-data');
const fs = require('fs');
const path = require('path');

const BASE_URL = 'https://mistyrose-quail-314151.hostingersite.com';

function parseCookies(filePath) {
    const content = fs.readFileSync(filePath, 'utf8');
    const lines = content.split('\n');
    const parsed = [];
    lines.forEach(line => {
        if (!line.trim() || line.startsWith('# ') || line.trim() === '#') return;
        let processedLine = line;
        if (line.startsWith('#HttpOnly_')) processedLine = line.substring('#HttpOnly_'.length);
        const parts = processedLine.split('\t');
        if (parts.length >= 7) parsed.push(parts[5].trim() + '=' + parts[6].trim());
    });
    return parsed.join('; ');
}

(async () => {
    try {
        const cookieString = parseCookies(path.join(__dirname, '../cookies.txt'));
        
        // Strategy: WordPress recovery mode
        // When WP detects a critical error, it creates a recovery token in the DB
        // and sends an email. We can try to access the recovery URL pattern:
        // /wp-login.php?action=entered_recovery_mode&rm_token=TOKEN&rm_key=KEY
        
        // But we don't have the token. Let's try another approach:
        // Upload files using WP's built-in file management via wp-admin/edit-theme-file.php
        // which is a different endpoint that might bypass some theme loading
        
        // Actually the BEST approach: Use WP's native plugin upload to upload
        // a recovery plugin that writes the missing files
        
        // Read the missing theme files and create a temporary WordPress plugin
        // that will write them when activated
        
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
        
        let pluginPhpLines = [];
        pluginPhpLines.push('<?php');
        pluginPhpLines.push('/*');
        pluginPhpLines.push('Plugin Name: Rawdah Express Recovery');
        pluginPhpLines.push('Description: Emergency recovery plugin - DELETE AFTER USE');
        pluginPhpLines.push('Version: 1.0');
        pluginPhpLines.push('*/');
        pluginPhpLines.push('');
        pluginPhpLines.push('// Auto-run on load');
        pluginPhpLines.push('$theme_dir = WP_CONTENT_DIR . "/themes/rawdah-express-theme";');
        pluginPhpLines.push('$results = [];');
        pluginPhpLines.push('$files = [];');
        
        for (const f of missingFiles) {
            const content = fs.readFileSync(path.join(themeDir, ...f.split('/')));
            const encoded = content.toString('base64');
            // Split into chunks to avoid PHP line length issues
            const chunks = encoded.match(/.{1,200}/g) || [encoded];
            const chunksStr = chunks.map(c => `"${c}"`).join('.');
            pluginPhpLines.push(`$files["${f}"] = base64_decode(${chunksStr});`);
        }
        
        pluginPhpLines.push('');
        pluginPhpLines.push('foreach ($files as $rel => $content) {');
        pluginPhpLines.push('    $full = $theme_dir . "/" . $rel;');
        pluginPhpLines.push('    $dir = dirname($full);');
        pluginPhpLines.push('    if (!is_dir($dir)) wp_mkdir_p($dir);');
        pluginPhpLines.push('    file_put_contents($full, $content);');
        pluginPhpLines.push('    $results[] = "Restored: " . $rel;');
        pluginPhpLines.push('}');
        pluginPhpLines.push('');
        pluginPhpLines.push('// Log results');
        pluginPhpLines.push('file_put_contents($theme_dir . "/recovery-log.txt", implode("\\n", $results));');
        pluginPhpLines.push('');
        pluginPhpLines.push('add_action("admin_notices", function() {');
        pluginPhpLines.push('    echo "<div class=\\"notice notice-success\\"><p><strong>Rawdah Express Recovery Complete!</strong> Theme files restored. Please deactivate and delete this plugin.</p></div>";');
        pluginPhpLines.push('});');
        
        const pluginContent = pluginPhpLines.join('\n');
        
        // Save plugin content to a file
        const pluginDir = path.join(__dirname, 'recovery-plugin');
        if (!fs.existsSync(pluginDir)) fs.mkdirSync(pluginDir);
        fs.writeFileSync(path.join(pluginDir, 'rawdah-recovery.php'), pluginContent);
        console.log('Plugin file created, size:', pluginContent.length);
        
        // Now zip it
        const archiver = require('archiver');
        const output = fs.createWriteStream(path.join(__dirname, '../rawdah-recovery-plugin.zip'));
        const archive = require('archiver')('zip', { zlib: { level: 9 } });
        
        archive.pipe(output);
        archive.directory(pluginDir, 'rawdah-express-recovery');
        
        await new Promise((resolve, reject) => {
            output.on('close', resolve);
            archive.on('error', reject);
            archive.finalize();
        });
        
        console.log('Plugin ZIP created:', path.join(__dirname, '../rawdah-recovery-plugin.zip'));
        console.log('Now uploading to WordPress...');
        
        // Upload the plugin ZIP
        const themePage = await axios.get(`${BASE_URL}/wp-admin/plugin-install.php?tab=upload`, {
            headers: { 'Cookie': cookieString, 'User-Agent': 'Mozilla/5.0' },
            validateStatus: () => true
        });
        
        console.log('Plugin install page status:', themePage.status);
        
        if (themePage.status === 500) {
            console.log('WP admin is down. Need fresh cookies.');
            console.log('\nSITE RECOVERY INSTRUCTIONS:');
            console.log('1. Go to https://hpanel.hostinger.com');
            console.log('2. Find your WordPress site');
            console.log('3. Go to Files > File Manager');
            console.log('4. Navigate to: public_html/wp-content/themes/rawdah-express-theme/');
            console.log('5. Create folder "inc" and upload these files from your local C:\\rawdahexpress.com\\rawdah-express-theme\\inc\\:');
            console.log('   - custom-post-types.php');
            console.log('   - booking-system.php');
            console.log('   - admin-dashboard.php');
            console.log('   - seo.php');
            console.log('   - auto-deploy.php');
            console.log('6. Create folder "css" and upload these files from C:\\rawdahexpress.com\\rawdah-express-theme\\css\\:');
            console.log('   - components.css');
            console.log('   - responsive.css');
            console.log('   - design-system.css');
            console.log('   - animations.css');
            console.log('   - premium-home.css');
            console.log('\nOR: Log back into WP admin to get fresh cookies, then run deploy-with-cookies.js');
        }
        
    } catch(e) {
        if (e.code === 'MODULE_NOT_FOUND') {
            console.log('archiver not available, will use different method');
        } else {
            console.error('Error:', e.message);
        }
    }
})();
