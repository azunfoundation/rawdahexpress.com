const puppeteer = require('puppeteer');
const fs = require('fs');

(async () => {
  const browser = await puppeteer.launch({ headless: 'new', args: ['--no-sandbox'] });
  const page = await browser.newPage();
  
  try {
    console.log("Navigating to login...");
    await page.goto('https://mistyrose-quail-314151.hostingersite.com/wp-login.php', { waitUntil: 'networkidle2' });
    
    console.log("Logging in...");
    await page.type('#user_login', 'mra');
    await page.type('#user_pass', 'mramra');
    await Promise.all([
      page.waitForNavigation({ waitUntil: 'networkidle2' }),
      page.click('#wp-submit'),
    ]);

    console.log("Navigating to theme upload...");
    await page.goto('https://mistyrose-quail-314151.hostingersite.com/wp-admin/theme-install.php?browse=upload', { waitUntil: 'networkidle2' });
    
    const fileInput = await page.$('input[type="file"]');
    if (!fileInput) {
      console.log("File input not found. Saving screenshot...");
      await page.screenshot({ path: 'error_upload.png' });
      process.exit(1);
    }
    
    console.log("Uploading theme zip...");
    await fileInput.uploadFile('c:/rawdahexpress.com/rawdah-express-theme.zip');
    await Promise.all([
      page.waitForNavigation({ waitUntil: 'networkidle2' }),
      page.click('#install-theme-submit'),
    ]);

    console.log("Theme uploaded. Activating...");
    await page.goto('https://mistyrose-quail-314151.hostingersite.com/wp-admin/themes.php', { waitUntil: 'networkidle2' });
    
    const activateUrl = await page.evaluate(() => {
        const themeCard = document.querySelector('.theme[data-slug="rawdah-express-theme"]');
        if (themeCard) {
            const activateBtn = themeCard.querySelector('.activate');
            return activateBtn ? activateBtn.href : null;
        }
        return null;
    });
    
    if (activateUrl) {
        console.log("Found activation URL, activating...");
        await page.goto(activateUrl, { waitUntil: 'networkidle2' });
        console.log("Theme activated!");
    } else {
        console.log("Theme activation button not found. Maybe already active?");
    }

    console.log("Navigating to profile...");
    await page.goto('https://mistyrose-quail-314151.hostingersite.com/wp-admin/profile.php', { waitUntil: 'networkidle2' });
    
    const appPassInput = await page.$('#new_application_password_name');
    if (appPassInput) {
        console.log("Creating Application Password...");
        await appPassInput.type('AI_Agent_Deploy_' + Date.now());
        await Promise.all([
          page.waitForNavigation({ waitUntil: 'networkidle2' }),
          page.click('#do_new_application_password'),
        ]);
        
        const pwdElement = await page.$('.application-passwords-display-password');
        if (pwdElement) {
            const pwd = await page.evaluate(el => el.innerText, pwdElement);
            console.log("APP_PASSWORD=" + pwd.trim());
            fs.writeFileSync('app_pass.txt', pwd.trim());
        } else {
            console.log("Could not find generated application password.");
            await page.screenshot({ path: 'error_pwd.png' });
        }
    } else {
        console.log("Application Passwords not enabled or found.");
    }
    
  } catch (err) {
    console.error("Error:", err);
    await page.screenshot({ path: 'error_catch.png' });
  } finally {
    await browser.close();
  }
})();
