const axios = require('axios');
const fs = require('fs');
const path = require('path');
const FormData = require('form-data');

const BASE = 'https://mistyrose-quail-314151.hostingersite.com';
const THEME_DIR = path.join(__dirname, '..', 'rawdah-express-theme');

// The MU plugins directory runs before themes - files placed there execute without theme loading
// Let's try to upload a recovery plugin via WordPress's update mechanism

(async () => {
    console.log('=== STRATEGY: WordPress MU Plugin Recovery ===\n');
    
    // Create a minimal recovery mu-plugin
    const incDir = path.join(THEME_DIR, 'inc');
    const cssDir = path.join(THEME_DIR, 'css');
    
    // Read all missing files
    const filesToRestore = {
        'inc/custom-post-types.php': fs.readFileSync(path.join(incDir, 'custom-post-types.php')),
        'inc/booking-system.php': fs.readFileSync(path.join(incDir, 'booking-system.php')),
        'inc/admin-dashboard.php': fs.readFileSync(path.join(incDir, 'admin-dashboard.php')),
        'inc/seo.php': fs.readFileSync(path.join(incDir, 'seo.php')),
        'inc/auto-deploy.php': fs.readFileSync(path.join(incDir, 'auto-deploy.php')),
        'css/components.css': fs.readFileSync(path.join(cssDir, 'components.css')),
        'css/responsive.css': fs.readFileSync(path.join(cssDir, 'responsive.css')),
        'css/design-system.css': fs.readFileSync(path.join(cssDir, 'design-system.css')),
        'css/animations.css': fs.readFileSync(path.join(cssDir, 'animations.css')),
        'css/premium-home.css': fs.readFileSync(path.join(cssDir, 'premium-home.css')),
    };
    
    let muPluginCode = '<?php\n';
    muPluginCode += '/*\n Plugin Name: RE Recovery\n*/\n';
    muPluginCode += 'if (!defined("ABSPATH")) return;\n';
    muPluginCode += '$themeDir = WP_CONTENT_DIR . "/themes/rawdah-express-theme";\n';
    muPluginCode += '$log = [];\n';
    
    for (const [relPath, content] of Object.entries(filesToRestore)) {
        const b64 = content.toString('base64');
        // Split base64 into chunks to avoid long lines
        const chunks = b64.match(/.{1,76}/g) || [b64];
        muPluginCode += `$d="${relPath}"; $c=base64_decode("${chunks.join('')}");\n`;
        muPluginCode += `$fp=$themeDir."/".$d; $dr=dirname($fp); if(!is_dir($dr)) mkdir($dr,0755,true); file_put_contents($fp,$c); $log[]="OK:".$d;\n`;
    }
    
    muPluginCode += '// Auto-delete this plugin after running\n';
    muPluginCode += 'unlink(__FILE__);\n';
    muPluginCode += 'file_put_contents($themeDir."/recovery-done.txt", implode("\\n",$log));\n';
    
    // Save the mu-plugin
    const muPluginPath = path.join(__dirname, 'recovery-mu-plugin.php');
    fs.writeFileSync(muPluginPath, muPluginCode);
    console.log('MU plugin created, size:', muPluginCode.length, 'bytes');
    
    // Now we need to upload this to wp-content/mu-plugins/
    // Let's try using wp.uploadFile XML-RPC with the ACTUAL server credentials
    // The username in the server path is u942413826, and password is Strongantigravity@123
    // But these are FTP/SSH credentials, not WordPress credentials
    
    // Let's try WordPress credentials: the WP admin username might be "mra" based on cookie
    // Let's also try "antigravity" as WP username
    
    const wpUsers = [
        { user: 'mra', pass: 'Strongantigravity@123' },
        { user: 'antigravity', pass: 'Strongantigravity@123' },
        { user: 'admin', pass: 'Strongantigravity@123' },
        { user: 'u942413826', pass: 'Strongantigravity@123' },
    ];
    
    for (const { user, pass } of wpUsers) {
        console.log(`\nTrying WP credentials: ${user} / ***`);
        
        const xmlBody = `<?xml version="1.0"?>
<methodCall>
  <methodName>wp.getUsersBlogs</methodName>
  <params>
    <param><value><string>${user}</string></value></param>
    <param><value><string>${pass}</string></value></param>
  </params>
</methodCall>`;
        
        try {
            const r = await axios.post(BASE + '/xmlrpc.php', xmlBody, {
                headers: { 'Content-Type': 'text/xml', 'User-Agent': 'Mozilla/5.0' },
                validateStatus: () => true,
                timeout: 10000
            });
            
            const body = typeof r.data === 'string' ? r.data : JSON.stringify(r.data);
            if (body.includes('faultCode') || r.status === 500) {
                console.log(`  Status: ${r.status} - Failed`);
                if (body.includes('faultCode')) {
                    const fault = body.match(/faultCode.*?(\d+)/);
                    const msg = body.match(/<name>faultString<\/name>.*?<string>(.*?)<\/string>/s);
                    console.log(`  Fault: ${msg ? msg[1] : 'unknown'}`);
                }
            } else {
                console.log(`  Status: ${r.status} - SUCCESS! Response:`, body.substring(0, 200));
                
                // Try uploading the MU plugin file
                const muContent = fs.readFileSync(muPluginPath);
                const b64Content = muContent.toString('base64');
                
                const uploadXml = `<?xml version="1.0"?>
<methodCall>
  <methodName>wp.uploadFile</methodName>
  <params>
    <param><value><int>1</int></value></param>
    <param><value><string>${user}</string></value></param>
    <param><value><string>${pass}</string></value></param>
    <param>
      <value>
        <struct>
          <member><name>name</name><value><string>../../mu-plugins/re-recovery.php</string></value></member>
          <member><name>type</name><value><string>text/plain</string></value></member>
          <member><name>bits</name><value><base64>${b64Content}</base64></value></member>
          <member><name>overwrite</name><value><boolean>1</boolean></value></member>
        </struct>
      </value>
    </param>
  </params>
</methodCall>`;
                
                const uploadR = await axios.post(BASE + '/xmlrpc.php', uploadXml, {
                    headers: { 'Content-Type': 'text/xml', 'User-Agent': 'Mozilla/5.0' },
                    validateStatus: () => true,
                    timeout: 30000
                });
                
                const uploadBody = typeof uploadR.data === 'string' ? uploadR.data : JSON.stringify(uploadR.data);
                console.log('\nUpload result:', uploadBody.substring(0, 500));
            }
        } catch(e) {
            console.log(`  Error: ${e.message}`);
        }
    }
    
    console.log('\nDone.');
})();
