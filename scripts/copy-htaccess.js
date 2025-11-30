const fs = require('fs');
const path = require('path');

const htaccessSource = path.join(__dirname, '../public/.htaccess');
const htaccessDest = path.join(__dirname, '../out/.htaccess');

if (fs.existsSync(htaccessSource)) {
    fs.copyFileSync(htaccessSource, htaccessDest);
    console.log('✓ .htaccess copied to out/');
} else {
    console.warn('⚠ .htaccess not found in public/');
}

