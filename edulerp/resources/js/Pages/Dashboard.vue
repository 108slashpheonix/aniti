<script setup>
import { Head, Link } from '@inertiajs/vue3'

const stats = [
    { name: 'Students', value: '0', icon: '🎓', color: 'bg-indigo-500' },
    { name: 'Teachers', value: '0', icon: '👨‍🏫', color: 'bg-rose-500' },
    { name: 'Attendance', value: '0%', icon: '📅', color: 'bg-emerald-500' },
    { name: 'Fees Collected', value: '$0', icon: '💰', color: 'bg-amber-500' },
]

const modules = [
    { name: 'Student Information', description: 'Manage admissions, student records, and parents.', icon: '🏢', href: route('sis.admissions.index'), color: 'text-indigo-600', bg: 'bg-indigo-50' },
    { name: 'Academic Setup', description: 'Years, Grades, Subjects, and Sections.', icon: '📚', href: route('academic.years.index'), color: 'text-purple-600', bg: 'bg-purple-50' },
    { name: 'Staff & HR', description: 'Employee records and role management.', icon: '👥', href: route('hr.staff.index'), color: 'text-rose-600', bg: 'bg-rose-50' },
    { name: 'Fee Management', description: 'Create fee structures and track collections.', icon: '💳', href: route('finance.fees.index'), color: 'text-amber-600', bg: 'bg-amber-50' },
    { name: 'Communication Hub', description: 'Phase 7: Broadcast circulars and alerts.', icon: '📡', href: route('communication.index'), color: 'text-blue-600', bg: 'bg-blue-50' },
]
</script>

<template>
    <Head title="School Dashboard" />

    <div class="min-h-screen bg-slate-50">
        <!-- Modern Layout -->
        <div class="flex h-screen">
            <!-- Sidebar (Simplified) -->
            <div class="w-72 bg-slate-900 flex flex-col p-6 text-white overflow-y-auto">
                <div class="flex items-center gap-4 mb-12">
                     <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center font-black text-xl italic shadow-lg">E</div>
                     <span class="text-xl font-black tracking-tight tracking-widest uppercase italic">Edu<span class="text-indigo-400">ERP</span></span>
                </div>
                
                <nav class="space-y-4">
                    <Link :href="route('dashboard')" class="flex items-center gap-3 p-4 bg-white/10 rounded-2xl font-bold text-sm"><span>🏠</span> Dashboard</Link>
                    <div class="pt-6 pb-2 text-[10px] font-black uppercase tracking-widest text-slate-500">Academic Operations</div>
                    <Link :href="route('academic.years.index')" class="flex items-center gap-3 p-4 hover:bg-white/5 rounded-2xl font-bold text-sm text-slate-400 hover:text-white transition-all"><span>📚</span> Academic Setup</Link>
                    <Link :href="route('sis.admissions.index')" class="flex items-center gap-3 p-4 hover:bg-white/5 rounded-2xl font-bold text-sm text-slate-400 hover:text-white transition-all"><span>🎓</span> Student Info</Link>
                    <Link :href="route('hr.staff.index')" class="flex items-center gap-3 p-4 hover:bg-white/5 rounded-2xl font-bold text-sm text-slate-400 hover:text-white transition-all"><span>👥</span> HR / Staff</Link>
                    <Link :href="route('finance.fees.index')" class="flex items-center gap-3 p-4 hover:bg-white/5 rounded-2xl font-bold text-sm text-slate-400 hover:text-white transition-all"><span>💰</span> Finance</Link>
                    <Link :href="route('communication.index')" class="flex items-center gap-3 p-4 bg-indigo-600 rounded-2xl font-bold text-sm mt-4 shadow-xl shadow-indigo-500/20"><span>📡</span> Communication</Link>
                </nav>
                
                <div class="mt-auto pt-10">
                    <Link href="/logout" method="post" as="button" class="w-full flex items-center gap-3 p-4 bg-rose-500/10 hover:bg-rose-500 text-rose-500 hover:text-white rounded-2xl font-bold text-sm transition-all">🚪 Exit System</Link>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-grow p-10 overflow-y-auto">
                
                <div class="flex justify-between items-center mb-10">
                    <div>
                        <h1 class="text-3xl font-black text-slate-900 tracking-tight">System Overview</h1>
                        <p class="text-slate-500 font-medium">Welcome to the central command of your school ecosystem.</p>
                    </div>
                    <div class="flex gap-4">
                        <button class="w-14 h-14 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-xl shadow-sm">🔔</button>
                        <div class="w-14 h-14 bg-indigo-100 border border-indigo-200 rounded-2xl flex items-center justify-center font-black text-indigo-600 shadow-sm">AD</div>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                     <div v-for="stat in stats" :key="stat.name" class="bg-white p-8 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col justify-between border-b-8" :style="'border-bottom-color: '+ (stat.color === 'bg-indigo-500' ? '#6366f1' : stat.color === 'bg-rose-500' ? '#f43f5e' : stat.color === 'bg-emerald-500' ? '#10b981' : '#f59e0b')">
                        <div class="flex justify-between items-start">
                             <span class="text-xs font-black text-slate-400 uppercase tracking-widest">{{ stat.name }}</span>
                             <span class="text-2xl">{{ stat.icon }}</span>
                        </div>
                        <div class="text-4xl font-black text-slate-900 mt-6">{{ stat.value }}</div>
                     </div>
                </div>

                <!-- Apps / Modules Grid -->
                <h2 class="text-xl font-black mb-8 text-slate-800 uppercase tracking-widest">Global Operations</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <Link v-for="mod in modules" :key="mod.name" :href="mod.href" class="group bg-white p-10 rounded-[2.5rem] shadow-xl hover:shadow-2xl hover:scale-[1.02] border border-slate-100 transition-all">
                        <div :class="mod.bg" class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:rotate-6 transition-transform">
                             {{ mod.icon }}
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 mb-4">{{ mod.name }}</h3>
                        <p class="text-slate-500 font-medium text-sm leading-relaxed mb-8">{{ mod.description }}</p>
                        <div class="flex items-center gap-2 font-black text-xs uppercase tracking-widest" :class="mod.color">
                            Access Module <span>&rarr;</span>
                        </div>
                    </Link>
                </div>

            </div>
        </div>
    </div>
</template>
