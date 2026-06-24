const SftpClient = require('ssh2-sftp-client');
const fs = require('fs');
const path = require('path');

const sftp = new SftpClient();

const LOCAL_THEME = path.join(__dirname, '..', 'rawdah-express-theme');
const REMOTE_THEME = '/home/u942413826/domains/mistyrose-quail-314151.hostingersite.com/public_html/wp-content/themes/rawdah-express-theme';

const MISSING_FILES = [
    'inc/custom-post-types.php',
    'inc/booking-system.php',
    'inc/admin-dashboard.php',
    'inc/seo.php',
    'inc/auto-deploy.php',
    'inc/elementor-header.php',
    'css/components.css',
    'css/responsive.css',
    'css/design-system.css',
    'css/animations.css',
    'css/premium-home.css',
    'style.css',
    'header.php',
    'functions.php',
];

const configs = [
    { host: 'ftp.mistyrose-quail-314151.hostingersite.com', port: 22,    username: 'antigravity', password: 'ALnex@786' },
    { host: 'ftp.mistyrose-quail-314151.hostingersite.com', port: 65002, username: 'antigravity', password: 'ALnex@786' },
    { host: 'ftp.mistyrose-quail-314151.hostingersite.com', port: 21,    username: 'antigravity', password: 'ALnex@786' },
    { host: 'mistyrose-quail-314151.hostingersite.com',     port: 22,    username: 'antigravity', password: 'ALnex@786' },
];

async function uploadFiles(client) {
    console.log('\n✅ CONNECTED! Starting file restoration...\n');

    // Ensure subdirs exist
    for (const dir of ['inc', 'css']) {
        try { await client.mkdir(REMOTE_THEME + '/' + dir, true); } catch(_) {}
    }

    let ok = 0, fail = 0;
    for (const rel of MISSING_FILES) {
        const local  = path.join(LOCAL_THEME, ...rel.split('/'));
        const remote = REMOTE_THEME + '/' + rel;
        try {
            if (!fs.existsSync(local)) { console.log(`  ⚠  SKIP (local missing): ${rel}`); continue; }
            await client.put(local, remote);
            console.log(`  ✅ ${rel}`);
            ok++;
        } catch(e) {
            console.log(`  ❌ ${rel} — ${e.message}`);
            fail++;
        }
    }
    console.log(`\n=============================`);
    console.log(`Done: ${ok} uploaded, ${fail} failed`);
    return ok > 0;
}

(async () => {
    for (const cfg of configs) {
        console.log(`Trying ${cfg.host}:${cfg.port} ...`);
        const client = new SftpClient();
        try {
            await client.connect({ ...cfg, readyTimeout: 20000 });
            const success = await uploadFiles(client);
            await client.end();

            if (success) {
                // Verify site is back up
                const axios = require('axios');
                console.log('\nWaiting 3s then checking site...');
                await new Promise(r => setTimeout(r, 3000));
                const r = await axios.get('https://mistyrose-quail-314151.hostingersite.com/', {
                    validateStatus: () => true, timeout: 15000
                });
                if (r.status === 200) {
                    console.log('🎉🎉🎉 SITE IS LIVE! Status 200 — all good!');
                } else {
                    const body = typeof r.data === 'string' ? r.data : JSON.stringify(r.data);
                    const errMsg = body.match(/"message":"(.*?)"'?/s);
                    console.log(`⚠  Site status ${r.status}. Error hint:`, body.substring(200, 450));
                }
            }
            break; // stop after first successful connection
        } catch(e) {
            console.log(`  ❌ Failed: ${e.message}`);
            try { await client.end(); } catch(_) {}
        }
    }
})();
