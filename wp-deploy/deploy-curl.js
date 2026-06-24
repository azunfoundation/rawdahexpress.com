const axios = require('axios');
const cheerio = require('cheerio');
const FormData = require('form-data');
const fs = require('fs');

const BASE_URL = 'https://mistyrose-quail-314151.hostingersite.com';
const USERNAME = 'mra';
const PASSWORD = 'mramra';
let cookies = [];

function extractCookies(headers) {
    if (headers['set-cookie']) {
        headers['set-cookie'].forEach(c => {
            cookies.push(c.split(';')[0]);
        });
    }
}

function getCookieString() {
    return cookies.join('; ');
}

(async () => {
    try {
        console.log('1. Fetching login page to get test cookie...');
        const loginRes = await axios.get(`${BASE_URL}/wp-login.php`, {
            validateStatus: () => true
        });
        extractCookies(loginRes.headers);
        
        console.log('2. Submitting login form...');
        const formData = new URLSearchParams();
        formData.append('log', USERNAME);
        formData.append('pwd', PASSWORD);
        formData.append('wp-submit', 'Log In');
        formData.append('redirect_to', `${BASE_URL}/wp-admin/`);
        formData.append('testcookie', '1');

        const authRes = await axios.post(`${BASE_URL}/wp-login.php`, formData.toString(), {
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'Cookie': getCookieString(),
                'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'
            },
            maxRedirects: 0,
            validateStatus: () => true
        });
        
        extractCookies(authRes.headers);
        
        if (authRes.status === 302 && authRes.headers.location && authRes.headers.location.includes('wp-admin')) {
            console.log('Login successful!');
        } else {
            console.log('Login failed.', authRes.status, authRes.headers.location);
            return;
        }

        console.log('3. Accessing theme install page to get upload nonce...');
        const themePage = await axios.get(`${BASE_URL}/wp-admin/theme-install.php?browse=upload`, {
            headers: { 'Cookie': getCookieString(), 'User-Agent': 'Mozilla/5.0' },
            validateStatus: () => true
        });
        
        const $ = cheerio.load(themePage.data);
        const nonce = $('input[name="_wpnonce"]').val();
        const referer = $('input[name="_wp_http_referer"]').val();
        
        if (!nonce) {
            console.log('Could not find upload nonce. HTML dumped to log.html');
            fs.writeFileSync('log.html', themePage.data);
            return;
        }
        console.log('Found nonce:', nonce);

        console.log('4. Uploading theme zip...');
        const uploadForm = new FormData();
        uploadForm.append('_wpnonce', nonce);
        uploadForm.append('_wp_http_referer', referer || '/wp-admin/theme-install.php?browse=upload');
        uploadForm.append('themezip', fs.createReadStream('c:/rawdahexpress.com/rawdah-express-theme.zip'));

        const uploadRes = await axios.post(`${BASE_URL}/wp-admin/update.php?action=upload-theme`, uploadForm, {
            headers: {
                ...uploadForm.getHeaders(),
                'Cookie': getCookieString(),
                'User-Agent': 'Mozilla/5.0',
                'Referer': `${BASE_URL}/wp-admin/theme-install.php?browse=upload`
            },
            maxRedirects: 0,
            validateStatus: () => true
        });
        
        extractCookies(uploadRes.headers);
        
        // After upload, WordPress displays the success page with an activation link.
        const $up = cheerio.load(uploadRes.data);
        const activateHref = $up('a.activatelink').attr('href');
        
        if (activateHref) {
            console.log('5. Found activation link. Activating theme...');
            const actUrl = activateHref.startsWith('http') ? activateHref : `${BASE_URL}/wp-admin/${activateHref}`;
            const actRes = await axios.get(actUrl, {
                headers: { 'Cookie': getCookieString(), 'User-Agent': 'Mozilla/5.0' },
                maxRedirects: 0,
                validateStatus: () => true
            });
            console.log('Theme activated successfully! Setup hooks will now execute.');
        } else {
            console.log('Activation link not found. It might be already installed or upload failed. Saving output to upload_res.html');
            fs.writeFileSync('upload_res.html', uploadRes.data);
            
            // Try navigating to themes.php to activate by slug
            const themesPage = await axios.get(`${BASE_URL}/wp-admin/themes.php`, {
                headers: { 'Cookie': getCookieString(), 'User-Agent': 'Mozilla/5.0' }
            });
            const $tp = cheerio.load(themesPage.data);
            const rawdahThemeActLink = $tp('a.activate[aria-label*="Rawdah Express"]').attr('href');
            
            if (rawdahThemeActLink) {
                 const actUrl2 = rawdahThemeActLink.startsWith('http') ? rawdahThemeActLink : `${BASE_URL}/wp-admin/${rawdahThemeActLink}`;
                 await axios.get(actUrl2, {
                    headers: { 'Cookie': getCookieString(), 'User-Agent': 'Mozilla/5.0' }
                 });
                 console.log('Activated via themes page fallback!');
            }
        }
        console.log('Deployment complete! Review the site at: ' + BASE_URL);

    } catch (e) {
        console.error("Error during deployment:", e.message);
    }
})();
