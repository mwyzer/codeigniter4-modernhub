/**
 * ModernHub — E2E Screenshot Capture
 *
 * Logs in as each role and captures full-page screenshots of all pages.
 * Saves to screenshots/ folder.
 *
 * Usage: node screenshots/capture.js
 */
const { chromium } = require('@playwright/test');
const path = require('path');
const fs = require('fs');

const BASE_URL = 'http://localhost:8080';
const SCREENSHOTS_DIR = path.join(__dirname, '..', 'screenshots');

fs.mkdirSync(SCREENSHOTS_DIR, { recursive: true });

const CREDENTIALS = {
    admin:   { email: 'admin@modernhub.dev',   password: 'admin123' },
    manager: { email: 'manager@modernhub.dev', password: 'manager123' },
    member:  { email: 'member@modernhub.dev',  password: 'member123' },
};

let counter = 0;

async function snap(page, name) {
    counter++;
    const fname = `${counter.toString().padStart(2, '0')}-${name}.png`;
    await page.screenshot({ path: path.join(SCREENSHOTS_DIR, fname), fullPage: true });
    console.log(`  ✔ ${fname}`);
    return fname;
}

async function goto(page, url, waitMs = 400) {
    await page.goto(url, { waitUntil: 'networkidle', timeout: 15000 }).catch(() => {});
    await page.waitForTimeout(waitMs);
}

async function login(page, role) {
    const creds = CREDENTIALS[role];

    // Always navigate to login — logout first to clear session redirect
    await goto(page, `${BASE_URL}/logout`);
    await goto(page, `${BASE_URL}/login`);
    await page.fill('input[name="email"]', creds.email);
    await page.fill('input[name="password"]', creds.password);
    await page.click('button[type="submit"]');
    await page.waitForURL('**/dashboard', { timeout: 10000 }).catch(() => {});
    await page.waitForTimeout(500);
}

async function ensureLoggedIn(page, role) {
    if (page.url().includes('/login')) {
        await login(page, role);
    }
}

async function seedIfEmpty(page) {
    // Create a demo project
    await goto(page, `${BASE_URL}/projects/create`);

    if (page.url().includes('/login')) {
        console.log('  (skipped — no permission to create)');
        return { projectId: null, taskId: null };
    }

    try {
        await page.fill('input#name', 'Website Redesign');
        await page.fill('textarea#description', 'Full redesign of the company website with modern UI/UX');
        await page.selectOption('select#status', 'active');
        await page.selectOption('select#priority', 'high');
        await page.fill('input#start_date', '2026-07-01');
        await page.fill('input#end_date', '2026-12-31');
        await page.click('button[type="submit"]');
        await page.waitForTimeout(1000);

        const match = page.url().match(/\/projects\/(\d+)/);
        const projectId = match ? parseInt(match[1]) : 1;
        console.log(`  ✔ Created project #${projectId}`);

        // Create task
        await goto(page, `${BASE_URL}/projects/${projectId}/tasks/create`);
        if (!page.url().includes('/login')) {
            await page.fill('input#title', 'Design homepage mockup');
            await page.fill('textarea#description', 'Create Figma mockup for the new homepage layout');
            await page.selectOption('select#priority', 'high');

            const assigned = page.locator('select#assigned_to');
            if (await assigned.isVisible() && (await assigned.locator('option').count()) > 1) {
                await assigned.selectOption({ index: 1 });
            }
            await page.fill('input#due_date', '2026-08-15');
            await page.click('button[type="submit"]');
            await page.waitForTimeout(1000);

            const tMatch = page.url().match(/\/tasks\/(\d+)/);
            const taskId = tMatch ? parseInt(tMatch[1]) : 1;
            console.log(`  ✔ Created task #${taskId}`);

            // Add a comment
            await goto(page, `${BASE_URL}/tasks/${taskId}`);
            if (!page.url().includes('/login')) {
                const commentArea = page.locator('textarea[name="content"]');
                if (await commentArea.isVisible()) {
                    await commentArea.fill('Looks great! Can we also add a slideshow banner?');
                    await page.locator('button[type="submit"]').first().click();
                    await page.waitForTimeout(500);
                    console.log('  ✔ Added comment');
                }
            }
            return { projectId, taskId };
        }
    } catch (err) {
        console.log(`  ⚠ Seed error: ${err.message}`);
    }

    return { projectId: 1, taskId: 1 };
}

async function captureAll() {
    console.log('\n📸 ModernHub — E2E Screenshot Capture\n');
    console.log('━'.repeat(50));

    const browser = await chromium.launch({ headless: true });
    const context = await browser.newContext({
        viewport: { width: 1440, height: 900 },
    });
    const page = await context.newPage();

    try {
        // ━━━━━━ PUBLIC ━━━━━━
        console.log('\n🌐 Public Pages');
        await goto(page, `${BASE_URL}/login`);
        await snap(page, 'login');
        await goto(page, `${BASE_URL}/register`);
        await snap(page, 'register');

        // ━━━━━━ ADMIN ━━━━━━
        console.log('\n🔑 Admin Login');
        await login(page, 'admin');

        console.log('\n🌱 Seeding demo data...');
        const { projectId, taskId } = await seedIfEmpty(page);
        if (!projectId) await login(page, 'admin');
        const pid = projectId || 1;
        const tid = taskId || 1;

        console.log('\n📊 Dashboard');
        await goto(page, `${BASE_URL}/dashboard`); await snap(page, 'dashboard-admin');
        await ensureLoggedIn(page, 'admin');

        console.log('\n📁 Projects');
        await goto(page, `${BASE_URL}/projects`); await snap(page, 'projects-list');
        await ensureLoggedIn(page, 'admin');
        await goto(page, `${BASE_URL}/projects/create`); await snap(page, 'project-create');
        await ensureLoggedIn(page, 'admin');
        await goto(page, `${BASE_URL}/projects/${pid}`); await snap(page, 'project-detail');
        await ensureLoggedIn(page, 'admin');
        await goto(page, `${BASE_URL}/projects/${pid}/edit`); await snap(page, 'project-edit');
        await ensureLoggedIn(page, 'admin');
        await goto(page, `${BASE_URL}/projects/${pid}/members`); await snap(page, 'project-members');
        await ensureLoggedIn(page, 'admin');
        await goto(page, `${BASE_URL}/projects/${pid}/tasks`); await snap(page, 'project-tasks');
        await ensureLoggedIn(page, 'admin');
        await goto(page, `${BASE_URL}/projects/${pid}/tasks/create`); await snap(page, 'task-create');
        await ensureLoggedIn(page, 'admin');

        console.log('\n✅ Tasks');
        await goto(page, `${BASE_URL}/tasks/${tid}`); await snap(page, 'task-detail');
        await ensureLoggedIn(page, 'admin');
        await goto(page, `${BASE_URL}/tasks/${tid}/edit`); await snap(page, 'task-edit');
        await ensureLoggedIn(page, 'admin');

        console.log('\n👥 Users');
        await goto(page, `${BASE_URL}/users`); await snap(page, 'users-list');
        await ensureLoggedIn(page, 'admin');
        await goto(page, `${BASE_URL}/users/create`); await snap(page, 'user-create');
        await ensureLoggedIn(page, 'admin');
        await goto(page, `${BASE_URL}/users/2/edit`); await snap(page, 'user-edit');
        await ensureLoggedIn(page, 'admin');

        console.log('\n📜 Activity Logs');
        await goto(page, `${BASE_URL}/activity-logs`); await snap(page, 'activity-logs');

        // ━━━━━━ MANAGER ━━━━━━
        console.log('\n🔑 Manager Login');
        await login(page, 'manager');
        await goto(page, `${BASE_URL}/dashboard`); await snap(page, 'dashboard-manager');

        // ━━━━━━ MEMBER ━━━━━━
        console.log('\n🔑 Member Login');
        await login(page, 'member');
        await goto(page, `${BASE_URL}/dashboard`); await snap(page, 'dashboard-member');

        // ━━━━━━ DONE ━━━━━━
        const files = fs.readdirSync(SCREENSHOTS_DIR).filter(f => f.endsWith('.png') && !f.startsWith('ERROR'));
        console.log('\n' + '━'.repeat(50));
        console.log(`✅ ${files.length} screenshots saved to screenshots/`);
        console.log('━'.repeat(50) + '\n');

    } catch (err) {
        console.error(`\n❌ Fatal: ${err.message}`);
        await page.screenshot({
            path: path.join(SCREENSHOTS_DIR, 'ERROR-debug.png'),
            fullPage: true,
        });
        process.exitCode = 1;
    } finally {
        await browser.close();
    }
}

captureAll();
