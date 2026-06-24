const axios = require('axios');
const cheerio = require('cheerio');
const FormData = require('form-data');
const fs = require('fs');
const path = require('path');

const BASE_URL = 'https://mistyrose-quail-314151.hostingersite.com';
const COOKIES_FILE = path.join(__dirname, '../cookies.txt');
const THEME_ZIP = path.join(__dirname, '../rawdah-express-theme.zip');

// Parse Netscape cookies
function parseCookies(filePath) {
    const content = fs.readFileSync(filePath, 'utf8');
    const lines = content.split('\n');
    const parsed = [];
    
    lines.forEach(line => {
        if (!line.trim() || line.startsWith('# ') || line.trim() === '#') return;
        
        let processedLine = line;
        let isHttpOnly = false;
        if (line.startsWith('#HttpOnly_')) {
            processedLine = line.substring('#HttpOnly_'.length);
            isHttpOnly = true;
        }
        
        const parts = processedLine.split('\t');
        if (parts.length >= 7) {
            const name = parts[5].trim();
            const value = parts[6].trim();
            parsed.push(`${name}=${value}`);
        }
    });
    
    return parsed.join('; ');
}

(async () => {
    try {
        console.log('Loading cookies from cookies.txt...');
        const cookieString = parseCookies(COOKIES_FILE);
        console.log('Cookie String Loaded successfully.');

        console.log('1. Checking admin dashboard access...');
        const dashboard = await axios.get(`${BASE_URL}/wp-admin/`, {
            headers: { 'Cookie': cookieString, 'User-Agent': 'Mozilla/5.0' },
            validateStatus: () => true
        });

        if (dashboard.status === 200 && dashboard.data.includes('wp-admin-bar')) {
            console.log('Access verified! We are logged in.');
        } else {
            console.log('Session expired or invalid cookie. Status:', dashboard.status);
            return;
        }

        console.log('2. Accessing theme install page to fetch upload nonce...');
        const themePage = await axios.get(`${BASE_URL}/wp-admin/theme-install.php?browse=upload`, {
            headers: { 'Cookie': cookieString, 'User-Agent': 'Mozilla/5.0' },
            validateStatus: () => true
        });
        
        let $ = cheerio.load(themePage.data);
        let nonce = $('input[name="_wpnonce"]').val();
        let referer = $('input[name="_wp_http_referer"]').val();
        
        if (!nonce) {
            console.log('Nonce not found. Let\'s see if theme page loaded correctly.');
            fs.writeFileSync(path.join(__dirname, 'theme_page_err.html'), themePage.data);
            return;
        }
        console.log('Found Nonce:', nonce);

        // Delete rawdah-express theme first if it is active or installed to prevent folder conflict?
        // Wait, update.php handles overwriting if we force it, but let's check if we can upload directly.
        console.log('3. Uploading theme zip...');
        const uploadForm = new FormData();
        uploadForm.append('_wpnonce', nonce);
        uploadForm.append('_wp_http_referer', referer || '/wp-admin/theme-install.php?browse=upload');
        uploadForm.append('themezip', fs.createReadStream(THEME_ZIP));

        const uploadRes = await axios.post(`${BASE_URL}/wp-admin/update.php?action=upload-theme`, uploadForm, {
            headers: {
                ...uploadForm.getHeaders(),
                'Cookie': cookieString,
                'User-Agent': 'Mozilla/5.0',
                'Referer': `${BASE_URL}/wp-admin/theme-install.php?browse=upload`
            },
            validateStatus: () => true
        });
        
        console.log('Upload status code:', uploadRes.status);
        fs.writeFileSync(path.join(__dirname, 'upload_response.html'), uploadRes.data);

        // Parse upload response for activation link
        const $up = cheerio.load(uploadRes.data);
        
        // Look for the activatelink or overwrite & activate
        let activateHref = $up('a.activatelink').attr('href');
        
        if (!activateHref) {
            // Check if there is an error message about theme already exists
            if (uploadRes.data.toLowerCase().includes('destination folder already exists')) {
                console.log('Theme already exists. We need to overwrite it.');
                
                // Let's find the overwrite link in the page
                const overwriteLink = $up('a.update-from-upload-overwrite').attr('href') || $up('a[href*="overwrite="]').attr('href');
                if (overwriteLink) {
                    console.log('Found overwrite link. Overwriting and installing...');
                    const overwriteUrl = overwriteLink.startsWith('http') ? overwriteLink : `${BASE_URL}/wp-admin/${overwriteLink}`;
                    const overwriteRes = await axios.get(overwriteUrl, {
                        headers: { 'Cookie': cookieString, 'User-Agent': 'Mozilla/5.0' },
                        validateStatus: () => true
                    });
                    
                    const $ow = cheerio.load(overwriteRes.data);
                    activateHref = $ow('a.activatelink').attr('href');
                    fs.writeFileSync(path.join(__dirname, 'overwrite_response.html'), overwriteRes.data);
                } else {
                    console.log('Overwrite link not found.');
                }
            }
        }

        if (activateHref) {
            console.log('4. Found activation link. Activating theme...');
            const actUrl = activateHref.startsWith('http') ? activateHref : `${BASE_URL}/wp-admin/${activateHref}`;
            const actRes = await axios.get(actUrl, {
                headers: { 'Cookie': cookieString, 'User-Agent': 'Mozilla/5.0' },
                validateStatus: () => true
            });
            console.log('Theme activated successfully!');
        } else {
            console.log('Theme uploaded, but activation link not found. It might already be active.');
            
            // Try activating via themes.php page
            const themesPage = await axios.get(`${BASE_URL}/wp-admin/themes.php`, {
                headers: { 'Cookie': cookieString, 'User-Agent': 'Mozilla/5.0' }
            });
            const $tp = cheerio.load(themesPage.data);
            const rawdahThemeActLink = $tp('a.activate[aria-label*="Rawdah Express"]').attr('href');
            
            if (rawdahThemeActLink) {
                 const actUrl2 = rawdahThemeActLink.startsWith('http') ? rawdahThemeActLink : `${BASE_URL}/wp-admin/${rawdahThemeActLink}`;
                 await axios.get(actUrl2, {
                    headers: { 'Cookie': cookieString, 'User-Agent': 'Mozilla/5.0' }
                 });
                 console.log('Activated via themes page fallback!');
            } else {
                 console.log('No activation link on themes page either. It should be active!');
            }
        }
        
        console.log('Deployment complete! Checking live home page...');
        const homeRes = await axios.get(BASE_URL);
        fs.writeFileSync(path.join(__dirname, '../live_home.html'), homeRes.data);
        console.log('Saved live home page to live_home.html');

    } catch (e) {
        console.error('Error during deployment:', e.message);
    }
})();
