<script setup>
import { Head, Link } from '@inertiajs/vue3'

const props = defineProps({
    staffs: Array
})
</script>

<template>
    <Head title="Human Resources - Staff" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-7xl mx-auto">
            
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h1 class="text-5xl font-black text-slate-900 tracking-tighter uppercase italic">HR Management</h1>
                    <p class="text-slate-500 mt-2 font-bold uppercase tracking-widest text-xs">The backbone of our academic excellence.</p>
                </div>
                <Link :href="route('hr.staff.create')" class="bg-slate-900 text-white px-10 py-5 rounded-3xl font-black shadow-2xl hover:scale-105 transition-all text-sm uppercase tracking-widest italic">
                    Onboard New Staff
                </Link>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <div v-for="staff in staffs" :key="staff.id" class="group bg-white rounded-[3rem] shadow-2xl p-10 border border-slate-100 relative overflow-hidden transition-all hover:shadow-indigo-100">
                    
                    <!-- Decorative Corner -->
                    <div class="absolute top-0 right-0 w-24 h-24 bg-slate-50 rounded-bl-full -mr-10 -mt-10 group-hover:bg-indigo-50 transition-colors"></div>

                    <div class="relative z-10">
                        <div class="flex items-center gap-6 mb-10">
                            <div class="w-20 h-20 bg-slate-100 rounded-[2rem] flex items-center justify-center text-3xl font-black italic text-slate-400 group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-inner">
                                {{ staff.first_name[0] }}
                            </div>
                            <div>
                                <h2 class="text-2xl font-black text-slate-800 leading-tight">{{ staff.first_name }} {{ staff.last_name }}</h2>
                                <p class="text-indigo-600 font-black text-xs uppercase tracking-[0.2em] mt-1">{{ staff.employee_id }}</p>
                            </div>
                        </div>

                        <div class="space-y-6 mb-10">
                            <div>
                                <div class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-1">Designation</div>
                                <div class="font-black text-slate-700 text-lg italic uppercase">{{ staff.designation }}</div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <div class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-1">Department</div>
                                    <div class="font-bold text-slate-500 uppercase text-xs">{{ staff.department || 'General' }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-1">Status</div>
                                    <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-lg text-[9px] font-black uppercase">{{ staff.status }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <Link :href="route('hr.staff.show', staff.id)" class="flex-1 bg-slate-50 text-slate-900 py-4 rounded-2xl text-center font-black text-xs uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all">
                                View File
                            </Link>
                            <button class="px-6 bg-slate-50 rounded-2xl hover:bg-rose-50 hover:text-rose-600 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div v-if="staffs.length === 0" class="md:col-span-3 py-32 text-center bg-white rounded-[3rem] border-4 border-dashed border-slate-100">
                    <span class="text-8xl block mb-6 filter grayscale opacity-20">👋</span>
                    <h2 class="text-3xl font-black text-slate-300 uppercase italic tracking-tighter">Your staff will appear here</h2>
                    <Link :href="route('hr.staff.create')" class="text-indigo-600 font-black hover:underline mt-4 block">Onboard First Member &rarr;</Link>
                </div>
            </div>
        </div>
    </div>
</template>
