const ftp = require("basic-ftp");
const fs = require('fs');
const path = require('path');

const LOCAL_THEME = path.join(__dirname, '..', 'rawdah-express-theme');
const REMOTE_THEME = '/public_html/wp-content/themes/rawdah-express-theme';

const MISSING_FILES = [
    'functions.php',
    'header.php',
    'inc/elementor-header.php',
    'inc/booking-system.php',
    'inc/custom-post-types.php',
    'inc/admin-dashboard.php',
    'inc/seo.php',
    'inc/auto-deploy.php',
    'css/components.css',
    'css/responsive.css',
    'css/design-system.css',
    'css/animations.css',
    'style.css'
];

async function deploy() {
    const client = new ftp.Client();
    client.ftp.verbose = true;
    try {
        await client.access({
            host: "ftp.mistyrose-quail-314151.hostingersite.com",
            user: "antigravity",
            password: "ALnex@786",
            secure: false
        });
        console.log("Connected via FTP!");
        
        await client.ensureDir(REMOTE_THEME);
        await client.ensureDir(REMOTE_THEME + '/inc');
        await client.ensureDir(REMOTE_THEME + '/css');

        for (const rel of MISSING_FILES) {
            const local = path.join(LOCAL_THEME, ...rel.split('/'));
            const remote = REMOTE_THEME + '/' + rel;
            if (fs.existsSync(local)) {
                await client.uploadFrom(local, remote);
                console.log('Uploaded: ' + rel);
            } else {
                console.log('Skipped (missing): ' + rel);
            }
        }
        console.log("FTP upload complete!");
    }
    catch(err) {
        console.error(err);
    }
    client.close();
}

deploy();
