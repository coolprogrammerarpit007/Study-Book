const puppeteer = require('puppeteer');
const fs = require('fs');
const path = require('path');

(async () => {
    try {
        const htmlFile = process.argv[2];
        const imageFile = process.argv[3];

        if (!htmlFile || !imageFile) {
            console.error('Usage: node render.js <input.html> <output.jpg>');
            process.exit(1);
        }

        const htmlPath = path.resolve(htmlFile);
        const imagePath = path.resolve(imageFile);

        const html = fs.readFileSync(htmlPath, 'utf8');

        const browser = await puppeteer.launch({
            headless: 'new',
            executablePath: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
            args: [
                '--disable-gpu',
                '--no-sandbox',
                '--disable-dev-shm-usage'
            ]
        });

        const page = await browser.newPage();
        await page.setContent(html, { waitUntil: 'networkidle0' });

        await page.setViewport({
            width: 1190,
            height: 1684
        });

        await page.screenshot({
            path: imagePath,
            type: 'jpeg',
            quality: 68,
            optimizeForSpeed:true
        });

        await browser.close();
        process.exit(0);

    } catch (err) {
        console.error('Puppeteer failed:', err);
        process.exit(1);
    }
})();
