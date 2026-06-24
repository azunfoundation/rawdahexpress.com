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
        
        // Strategy: Try different WP admin endpoints that might still work
        // Even when theme has error, wp-admin with recovery URL sometimes works
        
        // Check if recovery mode URL was provided
        // Try accessing admin with recovery email token
        console.log('Strategy 1: Try WP admin AJAX for file operations...');
        
        // Try using admin-ajax.php which may work even when theme errors out in some WP versions
        const ajaxTest = await axios.post(`${BASE_URL}/wp-admin/admin-ajax.php`, 
            'action=heartbeat&_nonce=test', {
            headers: {
                'Cookie': cookieString,
                'User-Agent': 'Mozilla/5.0',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            validateStatus: () => true
        });
        console.log('admin-ajax status:', ajaxTest.status, '-', String(ajaxTest.data).substring(0, 100));
        
        // Try theme editor via admin POST
        console.log('\nStrategy 2: Try theme editor to create missing files...');
        
        // The theme editor allows editing PHP files via wp-admin
        // Even with theme errors, sometimes the theme-editor works
        // Let's try to POST to theme-editor.php to write a file
        const themeEditorCheck = await axios.get(`${BASE_URL}/wp-admin/theme-editor.php`, {
            headers: { 'Cookie': cookieString, 'User-Agent': 'Mozilla/5.0' },
            validateStatus: () => true
        });
        console.log('Theme editor status:', themeEditorCheck.status);
        
        if (themeEditorCheck.status === 200) {
            console.log('Theme editor accessible! Extracting nonce...');
            const body = typeof themeEditorCheck.data === 'string' ? themeEditorCheck.data : '';
            const nonceMatch = body.match(/nonce['":\s]+['"]([a-f0-9]+)['"]/i);
            if (nonceMatch) {
                console.log('Found nonce:', nonceMatch[1]);
            }
            fs.writeFileSync(path.join(__dirname, 'theme_editor_response.html'), body.substring(0, 10000));
        }
        
    } catch(e) {
        console.error('Error:', e.message);
    }
})();
