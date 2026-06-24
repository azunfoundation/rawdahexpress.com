const axios = require('axios');
const fs = require('fs');
const path = require('path');

const BASE_URL = 'https://mistyrose-quail-314151.hostingersite.com';
const COOKIES_FILE = path.join(__dirname, '../cookies.txt');

function parseCookies(filePath) {
    const content = fs.readFileSync(filePath, 'utf8');
    const lines = content.split('\n');
    const parsed = [];
    lines.forEach(line => {
        if (!line.trim() || line.startsWith('# ') || line.trim() === '#') return;
        let processedLine = line;
        if (line.startsWith('#HttpOnly_')) {
            processedLine = line.substring('#HttpOnly_'.length);
        }
        const parts = processedLine.split('\t');
        if (parts.length >= 7) {
            parsed.push(`${parts[5].trim()}=${parts[6].trim()}`);
        }
    });
    return parsed.join('; ');
}

(async () => {
    try {
        const cookieString = parseCookies(COOKIES_FILE);
        console.log('Fetching themes.php...');
        const themesPage = await axios.get(`${BASE_URL}/wp-admin/themes.php`, {
            headers: { 'Cookie': cookieString, 'User-Agent': 'Mozilla/5.0' },
            validateStatus: () => true
        });
        console.log('themes.php status:', themesPage.status);
        fs.writeFileSync(path.join(__dirname, 'themes_check.html'), typeof themesPage.data === 'string' ? themesPage.data : JSON.stringify(themesPage.data, null, 2));
        
        console.log('Fetching wp-admin...');
        const adminPage = await axios.get(`${BASE_URL}/wp-admin/`, {
            headers: { 'Cookie': cookieString, 'User-Agent': 'Mozilla/5.0' },
            validateStatus: () => true
        });
        console.log('wp-admin status:', adminPage.status);
        fs.writeFileSync(path.join(__dirname, 'admin_check.html'), typeof adminPage.data === 'string' ? adminPage.data : JSON.stringify(adminPage.data, null, 2));

        console.log('Fetching home page...');
        const homePage = await axios.get(`${BASE_URL}/`, {
            headers: { 'User-Agent': 'Mozilla/5.0' },
            validateStatus: () => true
        });
        console.log('home page status:', homePage.status);
        fs.writeFileSync(path.join(__dirname, 'home_check.html'), typeof homePage.data === 'string' ? homePage.data : JSON.stringify(homePage.data, null, 2));

    } catch (e) {
        console.error('Error checking:', e.message);
    }
})();
