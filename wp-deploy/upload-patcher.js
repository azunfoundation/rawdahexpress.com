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
        
        // Try to use the wp-admin AJAX to upload a file to uploads
        // First let's try uploading via WP Media upload endpoint
        const patcherContent = fs.readFileSync(path.join(__dirname, '../patcher.php'));
        
        // Try uploading directly to uploads folder via WP REST API
        console.log('Attempting to upload patcher via REST API...');
        const form = new FormData();
        form.append('file', patcherContent, {
            filename: 'patcher.php',
            contentType: 'application/octet-stream'
        });
        
        const uploadRes = await axios.post(`${BASE_URL}/wp-json/wp/v2/media`, form, {
            headers: {
                ...form.getHeaders(),
                'Cookie': cookieString,
                'User-Agent': 'Mozilla/5.0',
                'Content-Disposition': 'attachment; filename="patcher.php"'
            },
            validateStatus: () => true
        });
        
        console.log('REST upload status:', uploadRes.status);
        if (typeof uploadRes.data === 'object') {
            console.log('Response:', JSON.stringify(uploadRes.data).substring(0, 300));
        } else {
            console.log('Response:', String(uploadRes.data).substring(0, 300));
        }
        
    } catch(e) {
        console.error('Error:', e.message);
    }
})();
