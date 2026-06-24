const axios = require('axios');

const BASE = 'https://mistyrose-quail-314151.hostingersite.com';

(async () => {
    // Try xmlrpc.php which loads WP differently and might bypass theme fatal error
    try {
        const xmlrpc = await axios.post(BASE + '/xmlrpc.php', 
            '<?xml version="1.0"?><methodCall><methodName>system.listMethods</methodName><params></params></methodCall>',
            { 
                headers: { 'Content-Type': 'text/xml', 'User-Agent': 'Mozilla/5.0' }, 
                validateStatus: () => true,
                timeout: 10000
            });
        console.log('XMLRPC status:', xmlrpc.status);
        const body = typeof xmlrpc.data === 'string' ? xmlrpc.data : JSON.stringify(xmlrpc.data);
        console.log('XMLRPC response:', body.substring(0, 300));
    } catch(e) {
        console.log('XMLRPC error:', e.message);
    }
    
    // Try wp-cron.php which is a separate entry point
    try {
        const cron = await axios.get(BASE + '/wp-cron.php?doing_wp_cron=1', {
            validateStatus: () => true, timeout: 10000
        });
        console.log('WP Cron status:', cron.status, '-', String(cron.data).substring(0, 100));
    } catch(e) {
        console.log('WP Cron error:', e.message);
    }
    
    // Check if wp-signup.php works (different WP entry)
    try {
        const signup = await axios.get(BASE + '/wp-signup.php', {
            validateStatus: () => true, timeout: 10000
        });
        console.log('wp-signup status:', signup.status);
    } catch(e) {}
    
    // Try wp-activate.php
    try {
        const activate = await axios.get(BASE + '/wp-activate.php', {
            validateStatus: () => true, timeout: 10000
        });
        console.log('wp-activate status:', activate.status);
    } catch(e) {}
})();
