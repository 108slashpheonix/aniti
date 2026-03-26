<script setup>
import { Head, Link } from '@inertiajs/vue3'

const props = defineProps({
    applications: Array
})

const getStatusClass = (status) => {
    switch (status) {
        case 'pending': return 'bg-amber-100 text-amber-700'
        case 'approved': return 'bg-emerald-100 text-emerald-700'
        case 'rejected': return 'bg-rose-100 text-rose-700'
        default: return 'bg-slate-100 text-slate-700'
    }
}
</script>

<template>
    <Head title="Admission Applications" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-7xl mx-auto">
            <!-- Breadcrumbs -->
            <nav class="flex mb-8 text-sm font-bold text-slate-400 uppercase tracking-widest">
                <Link href="/dashboard" class="hover:text-indigo-600 transition-colors">Dashboard</Link>
                <span class="mx-3">/</span>
                <span class="text-slate-800">SIS Admissions</span>
            </nav>

            <div class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="text-4xl font-black text-slate-900 tracking-tight">Active Applications</h1>
                    <p class="text-slate-500 mt-1">Manage new student enrollments for the current cycle.</p>
                </div>
                <Link :href="route('sis.admissions.create')" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-indigo-100 hover:scale-105 transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                    </svg>
                    New Admission
                </Link>
            </div>

            <!-- Table Container -->
            <div class="bg-white rounded-[2rem] shadow-2xl shadow-indigo-50/50 overflow-hidden border border-slate-100">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50/50 border-b border-slate-100">
                        <tr>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">ID / Applicant</th>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Grade & Year</th>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Parent Name</th>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Status</th>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Submission Date</th>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-for="app in applications" :key="app.id" class="group hover:bg-slate-50/80 transition-all">
                            <td class="p-6">
                                <div class="font-black text-slate-800 text-lg">{{ app.applicant_name }}</div>
                                <div class="text-slate-400 font-bold text-xs">#{{ app.application_number }}</div>
                            </td>
                            <td class="p-6">
                                <div class="bg-slate-100 inline-block px-3 py-1 rounded-lg font-black text-slate-600 text-xs uppercase mb-1">{{ app.grade?.name }}</div>
                                <div class="text-slate-400 text-xs font-bold">{{ app.academic_year?.name }}</div>
                            </td>
                            <td class="p-6">
                                <div class="font-bold text-slate-700">{{ app.parent_name }}</div>
                                <div class="text-slate-400 text-xs">{{ app.parent_phone }}</div>
                            </td>
                            <td class="p-6">
                                <span :class="[getStatusClass(app.status), 'px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest ring-4 ring-white shadow-sm inline-block']">
                                    {{ app.status }}
                                </span>
                            </td>
                            <td class="p-6 text-slate-500 font-bold text-sm">
                                {{ new Date(app.created_at).toLocaleDateString() }}
                            </td>
                            <td class="p-6 text-right">
                                <Link :href="route('sis.admissions.show', app.id)" class="text-indigo-600 font-black hover:underline transition-all">Review Details &rarr;</Link>
                            </td>
                        </tr>
                        <tr v-if="applications.length === 0">
                            <td colspan="6" class="p-16 text-center">
                                <div class="bg-slate-50 rounded-3xl p-12 max-w-sm mx-auto">
                                    <div class="text-slate-300 text-6xl mb-4">📭</div>
                                    <h3 class="text-slate-800 font-black text-xl mb-2">No applications yet</h3>
                                    <p class="text-slate-400 text-sm mb-6 font-medium">Ready to start the session? Create your first admission record today.</p>
                                    <Link :href="route('sis.admissions.create')" class="text-indigo-600 font-black hover:underline">Get Started &rarr;</Link>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
