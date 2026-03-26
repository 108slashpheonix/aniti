<script setup>
import { Head, Link } from '@inertiajs/vue3'

const props = defineProps({
    school: { type: String, default: 'School Portal' },
    stats: { type: Object, default: () => ({ students: 0, applications: 0, fees: 0, staff: 0 }) }
})

const modules = [
    { name: 'SIS & Admissions', desc: 'Student records, parents, and applications.', icon: '🏢', href: '/sis/admissions' },
    { name: 'Academic Setup', desc: 'Sections, Grades, and Subjects.', icon: '📚', href: '/academic/grades' },
    { name: 'Staff & HR', desc: 'Manage employees and attendance.', icon: '👥', href: '/hr/staff' },
    { name: 'Financial Hub', desc: 'Fees setup and collection tracking.', icon: '💳', href: '/finance/fees' },
    { name: 'Communication', desc: 'Broadcast circulars and alerts.', icon: '📡', href: '/communication' },
]
</script>

<template>
    <Head title="School Admin — EduERP" />

    <div style="display:flex; min-height:100vh; background:#f8fafc; font-family:sans-serif;">
        <!-- Sidebar -->
        <aside style="width:260px; background:#0f172a; color:#fff; display:flex; flex-direction:column; padding:24px;">
            <div style="font-size:20px; font-weight:900; letter-spacing:2px; margin-bottom:32px;">Edu<span style="color:#818cf8;">ERP</span></div>

            <nav style="display:flex; flex-direction:column; gap:8px;">
                <Link href="/dashboard" style="display:block; padding:12px 16px; background:rgba(255,255,255,0.1); border-radius:12px; color:#fff; text-decoration:none; font-weight:700; font-size:14px;">🏠 Dashboard</Link>
                <div style="padding:16px 12px 4px; font-size:10px; color:#475569; font-weight:900; letter-spacing:3px;">MODULES</div>
                <Link v-for="mod in modules" :key="mod.name" :href="mod.href" style="display:block; padding:12px 16px; border-radius:12px; color:#94a3b8; text-decoration:none; font-weight:700; font-size:14px;">{{ mod.icon }} {{ mod.name }}</Link>
                <div style="margin-top:auto; padding-top:32px;">
                    <Link href="/logout" method="post" as="button" style="width:100%; padding:12px 16px; border-radius:12px; color:#f87171; background:transparent; border:none; text-align:left; font-weight:700; font-size:14px; cursor:pointer;">🚪 Logout</Link>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main style="flex:1; padding:48px;">
            <h1 style="font-size:32px; font-weight:900; color:#0f172a; margin:0 0 4px;">School Commander</h1>
            <p style="color:#64748b; margin:0 0 40px;">Currently managing: <strong style="color:#6366f1;">{{ school }}</strong></p>

            <!-- Stats -->
            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:24px; margin-bottom:48px;">
                <div style="background:#eff6ff; padding:28px; border-radius:20px; border-bottom:4px solid #6366f1;">
                    <div style="font-size:11px; font-weight:900; letter-spacing:2px; color:#64748b;">TOTAL STUDENTS</div>
                    <div style="font-size:40px; font-weight:900; color:#1e1b4b; margin-top:8px;">{{ stats.students }}</div>
                </div>
                <div style="background:#f0fdf4; padding:28px; border-radius:20px; border-bottom:4px solid #10b981;">
                    <div style="font-size:11px; font-weight:900; letter-spacing:2px; color:#64748b;">ADMISSIONS</div>
                    <div style="font-size:40px; font-weight:900; color:#064e3b; margin-top:8px;">{{ stats.applications }}</div>
                </div>
                <div style="background:#fffbeb; padding:28px; border-radius:20px; border-bottom:4px solid #f59e0b;">
                    <div style="font-size:11px; font-weight:900; letter-spacing:2px; color:#64748b;">FEES (MONTH)</div>
                    <div style="font-size:40px; font-weight:900; color:#78350f; margin-top:8px;">₹{{ stats.fees }}</div>
                </div>
            </div>

            <!-- Module Cards -->
            <div style="font-size:11px; font-weight:900; letter-spacing:3px; color:#94a3b8; margin-bottom:20px;">TACTICAL HUB</div>
            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px;">
                <Link v-for="mod in modules" :key="mod.name" :href="mod.href" style="display:block; background:#fff; padding:32px; border-radius:20px; box-shadow:0 4px 20px rgba(0,0,0,0.06); text-decoration:none; border:1px solid #f1f5f9;">
                    <div style="font-size:36px; margin-bottom:16px;">{{ mod.icon }}</div>
                    <div style="font-size:16px; font-weight:900; color:#0f172a; margin-bottom:8px;">{{ mod.name }}</div>
                    <div style="font-size:13px; color:#64748b;">{{ mod.desc }}</div>
                </Link>
            </div>
        </main>
    </div>
</template>
