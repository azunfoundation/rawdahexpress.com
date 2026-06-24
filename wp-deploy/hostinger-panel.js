const puppeteer = require('puppeteer');
const fs = require('fs');
const path = require('path');

const THEME_DIR = path.join(__dirname, '..', 'rawdah-express-theme');

const MISSING_FILES = [
    'inc/custom-post-types.php',
    'inc/booking-system.php',
    'inc/admin-dashboard.php',
    'inc/seo.php',
    'inc/auto-deploy.php',
    'css/components.css',
    'css/responsive.css',
    'css/design-system.css',
    'css/animations.css',
    'css/premium-home.css',
];

(async () => {
    console.log('Launching Puppeteer to access Hostinger hPanel...');
    
    const browser = await puppeteer.launch({
        headless: true,
        args: ['--no-sandbox', '--disable-setuid-sandbox', '--disable-dev-shm-usage']
    });
    
    const page = await browser.newPage();
    await page.setViewport({ width: 1280, height: 800 });
    await page.setUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
    
    try {
        // Go to Hostinger login
        console.log('Navigating to Hostinger login...');
        await page.goto('https://hpanel.hostinger.com/login', { waitUntil: 'networkidle2', timeout: 30000 });
        
        const title = await page.title();
        console.log('Page title:', title);
        
        // Take screenshot to see what's there
        await page.screenshot({ path: path.join(__dirname, 'hpanel-login.png') });
        console.log('Screenshot saved: hpanel-login.png');
        
        // Try to find email/password fields
        const emailField = await page.$('input[type="email"], input[name="email"], input[id*="email"]');
        const passField = await page.$('input[type="password"]');
        
        if (emailField && passField) {
            console.log('Found login form, entering credentials...');
            await emailField.type('antigravity', { delay: 50 });
            await passField.type('Strongantigravity@123', { delay: 50 });
            
            const submitBtn = await page.$('button[type="submit"], input[type="submit"]');
            if (submitBtn) {
                await submitBtn.click();
                await page.waitForNavigation({ waitUntil: 'networkidle2', timeout: 15000 });
                console.log('After login URL:', page.url());
                await page.screenshot({ path: path.join(__dirname, 'hpanel-after-login.png') });
            }
        } else {
            console.log('Login form fields not found. Trying alternate selectors...');
            const html = await page.content();
            fs.writeFileSync(path.join(__dirname, 'hpanel-login-page.html'), html.substring(0, 5000));
            console.log('Saved page HTML for inspection');
        }
        
    } catch(e) {
        console.log('Error:', e.message);
    }
    
    await browser.close();
    console.log('Done.');
})();
